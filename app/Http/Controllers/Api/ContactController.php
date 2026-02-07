<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Validator;

use Illuminate\Support\Facades\Log;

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
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()->first()], 422);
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
        return "
            <h2>New Contact Form Submission</h2>
            <p><strong>Name:</strong> {$data['name']}</p>
            <p><strong>Email:</strong> {$data['email']}</p>
            <p><strong>Phone:</strong> " . ($data['phone'] ?? 'N/A') . "</p>
            <p><strong>Subject:</strong> " . ($data['subject'] ?? 'N/A') . "</p>
            <br>
            <p><strong>Message:</strong></p>
            <p>" . nl2br(htmlspecialchars($data['message'])) . "</p>
        ";
    }
}
