<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Project;
use App\Models\GalleryImage;
use Inertia\Inertia;
use Illuminate\Support\Facades\Storage;

class PublicController extends Controller
{
    public function home()
    {
        $posts = Post::with('category:id,name')
            ->where('is_published', true)
            ->orderBy('published_at', 'desc')
            ->take(6)
            ->get()
            ->map(fn ($post) => $this->transformPost($post));

        $projects = Project::where('is_published', true)
            ->orderBy('published_at', 'desc')
            ->take(3)
            ->get()
            ->map(fn ($project) => $this->transformProject($project));

        return Inertia::render('Home', [
            'posts' => $posts,
            'projects' => $projects,
        ]);
    }

    public function posts()
    {
        $posts = Post::with('category:id,name')
            ->where('is_published', true)
            ->orderBy('published_at', 'desc')
            ->paginate(12)
            ->withQueryString();

        $posts->getCollection()->transform(fn ($post) => $this->transformPost($post));

        return Inertia::render('Posts/Index', [
            'posts' => $posts,
        ]);
    }

    public function post(Post $post)
    {
        if (!$post->is_published) {
            abort(404);
        }
        
        $post->load('category');

        return Inertia::render('Posts/Show', [
            'post' => $this->transformPost($post),
        ]);
    }

    private function transformPost(Post $post)
    {
        $data = $post->toArray();
        $data['featured_image_url'] = $post->featured_image_path ? Storage::url($post->featured_image_path) : null;
        return $data;
    }

    private function transformProject(Project $project)
    {
        $data = $project->toArray();
        $data['cover_image_url'] = $project->cover_image_path ? Storage::url($project->cover_image_path) : null;
        return $data;
    }
}
