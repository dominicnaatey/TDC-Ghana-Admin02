<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Validator;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

class ContactController extends Controller
{
    public function submit(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'nullable|string|max:20',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string',
            'recaptcha_v3_token' => 'required|string',
            'recaptcha_v2_token' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()->first()], 422);
        }

        // 1. Verify reCAPTCHA v3
        $v3Response = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
            'secret' => config('services.recaptcha.v3.secret_key'),
            'response' => $request->recaptcha_v3_token,
            'remoteip' => $request->ip(),
        ]);

        if (!$v3Response->json('success')) {
            Log::warning('reCAPTCHA v3 validation failed', [
                'ip' => $request->ip(),
                'errors' => $v3Response->json('error-codes')
            ]);
            return response()->json(['error' => 'reCAPTCHA verification failed.'], 422);
        }

        $score = $v3Response->json('score');
        
        // 2. Handle low score with v2 fallback
        if ($score !== null && $score < 0.5) {
            // Check if v2 token was provided
            if (!$request->recaptcha_v2_token) {
                return response()->json([
                    'status' => 'v2_fallback_required',
                    'message' => 'Additional verification required.'
                ], 403);
            }

            // Verify v2 token
            $v2Response = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
                'secret' => config('services.recaptcha.v2.secret_key'),
                'response' => $request->recaptcha_v2_token,
                'remoteip' => $request->ip(),
            ]);

            if (!$v2Response->json('success')) {
                Log::warning('reCAPTCHA v2 fallback failed', [
                    'ip' => $request->ip(),
                    'errors' => $v2Response->json('error-codes')
                ]);
                return response()->json(['error' => 'reCAPTCHA v2 verification failed.'], 422);
            }
            
            Log::info('reCAPTCHA v2 fallback successful', ['ip' => $request->ip()]);
        }

        try {
            $receiverEmail = Config::get('mail.contact_receiver_email');

            if (!$receiverEmail) {
                Log::error('Contact receiver email not configured');
                return response()->json(['error' => 'Contact receiver email not configured.'], 500);
            }

            $data = $validator->validated();

            Mail::send([], [], function ($message) use ($data, $receiverEmail) {
                $message->to($receiverEmail)
                    ->replyTo($data['email'], $data['name'])
                    ->subject($data['subject'] ?? 'New Contact Form Submission')
                    ->html($this->buildEmailContent($data));
            });

            return response()->json(['message' => 'Message sent successfully.']);
        } catch (\Exception $e) {
            Log::error('Contact form sending failed', ['error' => $e->getMessage()]);
            return response()->json(['error' => 'Failed to send message: ' . $e->getMessage()], 500);
        }
    }

    private function buildEmailContent(array $data): string
    {
        $name = htmlspecialchars($data['name']);
        $email = htmlspecialchars($data['email']);
        $phone = htmlspecialchars($data['phone'] ?? 'N/A');
        $subject = htmlspecialchars($data['subject'] ?? 'N/A');
        $message = nl2br(htmlspecialchars($data['message']));

        return "
            <h2>New Contact Form Submission</h2>
            <p><strong>Name:</strong> {$name}</p>
            <p><strong>Email:</strong> {$email}</p>
            <p><strong>Phone:</strong> {$phone}</p>
            <p><strong>Subject:</strong> {$subject}</p>
            <br>
            <p><strong>Message:</strong></p>
            <p>{$message}</p>
        ";
    }
}
