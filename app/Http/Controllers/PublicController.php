<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Project;
use App\Models\ManagementMember;
use App\Models\BoardMember;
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

    public function news()
    {
        $posts = Post::with('category:id,name')
            ->where('is_published', true)
            ->orderBy('published_at', 'desc')
            ->paginate(12)
            ->withQueryString();

        $posts->getCollection()->transform(fn ($post) => $this->transformPost($post));

        return Inertia::render('News/Index', [
            'posts' => $posts,
        ]);
    }

    public function about()
    {
        return Inertia::render('About');
    }

    public function projects()
    {
        $projects = Project::where('is_published', true)
            ->orderBy('published_at', 'desc')
            ->paginate(12)
            ->withQueryString();

        $projects->getCollection()->transform(fn ($project) => $this->transformProject($project));

        return Inertia::render('Projects/Index', [
            'projects' => $projects,
        ]);
    }

    public function project($slug)
    {
        // Pass the slug to the view, let the frontend handle the data lookup from sample-projects.ts
        return Inertia::render('Projects/Show', [
            'slug' => $slug,
            'project' => null, // Optional: pass null or try to find it if you want hybrid approach
        ]);
    }

    public function downloads()
    {
        return Inertia::render('Downloads', [
            'baseUrl' => url('/')
        ]);
    }

    public function contact()
    {
        return Inertia::render('Contact');
    }

    public function gallery()
    {
        return Inertia::render('Gallery/Index');
    }

    public function galleryAlbum($slug)
    {
        return Inertia::render('Gallery/Show', [
            'slug' => $slug
        ]);
    }

    public function servicedPlots()
    {
        return Inertia::render('ServicedPlots');
    }

    public function residentialCommercial()
    {
        return Inertia::render('ResidentialCommercial');
    }

    public function plotOptions()
    {
        return Inertia::render('PlotOptions');
    }

    public function whyChoose()
    {
        return Inertia::render('WhyChoose');
    }

    public function jobOpenings()
    {
        return Inertia::render('JobOpenings');
    }

    public function consultancy()
    {
        return Inertia::render('Consultancy');
    }

    public function post(Post $post)
    {
        if (!$post->is_published) {
            abort(404);
        }
        
        $post->load('category');

        $relatedNews = Post::with('category:id,name')
            ->where('is_published', true)
            ->where('id', '!=', $post->id)
            ->orderBy('published_at', 'desc')
            ->take(4)
            ->get()
            ->map(fn ($p) => $this->transformPost($p));

        return Inertia::render('News/Show', [
            'post' => $this->transformPost($post),
            'relatedNews' => $relatedNews,
        ]);
    }

    public function management()
    {
        $members = ManagementMember::where('is_active', true)
            ->get()
            ->map(fn ($member) => $this->transformMember($member));

        return Inertia::render('Management', [
            'members' => $members,
        ]);
    }

    public function boardMembers()
    {
        $members = BoardMember::where('is_active', true)
            ->get()
            ->map(fn ($member) => $this->transformMember($member));

        return Inertia::render('BoardMembers', [
            'members' => $members,
        ]);
    }

    private function transformPost(Post $post)
    {
        $data = $post->toArray();
        $data['featured_image'] = $post->featured_image_path ? Storage::url($post->featured_image_path) : null;
        
        // Fix relative image paths in content
        if (isset($data['content'])) {
            $storageUrl = Storage::url('');
            // Ensure trailing slash
            if (!str_ends_with($storageUrl, '/')) {
                $storageUrl .= '/';
            }
            
            // Handle root-relative paths that might be incorrect in subdirectory
            // $data['content'] = str_replace('src="/storage/', 'src="' . $storageUrl, $data['content']);
            // Handle relative paths (if any)
            // $data['content'] = str_replace('src="storage/', 'src="' . $storageUrl, $data['content']);

            // Use Regex to replace any path ending in /storage/ with the correct storage URL
            // This catches src="/storage/", src="storage/", src="../posts/2/storage/", etc.
            $data['content'] = preg_replace('/src=".*?\/storage\//', 'src="' . $storageUrl, $data['content']);

            // Replace old /news/ paths with /images/news/
            $data['content'] = str_replace('src="/news/', 'src="/images/news/', $data['content']);
            $data['content'] = str_replace('src="news/', 'src="images/news/', $data['content']);
        }
        
        return $data;
    }

    private function transformProject(Project $project)
    {
        $data = $project->toArray();
        $data['title'] = $project->name;
        $data['featured_image'] = $project->cover_image_path ? Storage::url($project->cover_image_path) : null;
        return $data;
    }

    private function transformMember($member)
    {
        $data = $member->toArray();
        
        if ($member->image_path && str_starts_with($member->image_path, 'management/')) {
            $data['image'] = '/images/' . $member->image_path;
        } else {
            $data['image'] = $member->image_path ? Storage::url($member->image_path) : null;
        }

        return $data;
    }
}
