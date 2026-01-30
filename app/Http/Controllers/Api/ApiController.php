<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Category;
use App\Models\Project;
use App\Models\Gallery;
use App\Models\ManagementMember;
use App\Models\BoardMember;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ApiController extends Controller
{
    public function posts(Request $request): JsonResponse
    {
        $posts = Post::with('category:id,name')
            ->where('is_published', true)
            ->orderBy('published_at', 'desc')
            ->paginate(10);

        $posts->getCollection()->transform(fn ($post) => $this->transformPost($post));

        return response()->json($posts);
    }

    public function post(Post $post): JsonResponse
    {
        if (!$post->is_published) {
            return response()->json(['message' => 'Not found'], 404);
        }

        $post->loadMissing('category:id,name');

        return response()->json([
            'data' => $this->transformPost($post),
        ]);
    }

    public function categories(): JsonResponse
    {
        return response()->json(Category::all());
    }

    public function projects(): JsonResponse
    {
        $projects = Project::where('is_published', true)
            ->orderBy('published_at', 'desc')
            ->get()
            ->map(fn ($project) => $this->transformProject($project));

        return response()->json($projects);
    }

    public function gallery(): JsonResponse
    {
        $albums = Gallery::where('is_published', true)
            ->orderBy('sort_order')
            ->get()
            ->map(fn ($album) => $this->transformGallery($album));

        return response()->json($albums);
    }

    public function management(): JsonResponse
    {
        $members = ManagementMember::where('is_active', true)
            ->orderBy('sort_order') // kept in DB but removed from UI, default 0
            ->get()
            ->map(fn ($member) => $this->transformMember($member));

        return response()->json($members);
    }

    public function boardMembers(): JsonResponse
    {
        $members = BoardMember::where('is_active', true)
            ->orderBy('sort_order')
            ->get()
            ->map(fn ($member) => $this->transformMember($member));

        return response()->json($members);
    }

    private function transformPost(Post $post): array
    {
        $data = $post->toArray();
        $data['featured_image_url'] = $post->featured_image_path
            ? url(Storage::url($post->featured_image_path))
            : null;
        return $data;
    }

    private function transformProject(Project $project): array
    {
        $data = $project->toArray();
        $data['cover_image_url'] = $project->cover_image_path
            ? url(Storage::url($project->cover_image_path))
            : null;
        return $data;
    }

    private function transformGallery(Gallery $album): array
    {
        $data = $album->toArray();
        $data['images_urls'] = collect($album->images ?? [])
            ->map(fn($path) => url(Storage::url($path)))
            ->toArray();
        return $data;
    }

    private function transformMember($member): array
    {
        $data = $member->toArray();
        $data['image_url'] = $member->image_path
            ? url(Storage::url($member->image_path))
            : null;
        return $data;
    }
}
