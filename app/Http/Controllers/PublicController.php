<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Project;
use App\Models\BoardMember;
use App\Models\ManagementMember;
use App\Models\ProjectContactInfo;
use App\Models\Gallery;
use App\Models\CarouselItem;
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
            ->where('is_featured', true)
            ->orderBy('published_at', 'desc')
            ->take(3)
            ->get()
            ->map(fn ($project) => $this->transformProject($project));

        $carouselItems = CarouselItem::where('is_active', true)
            ->orderBy('sort_order', 'asc')
            ->get()
            ->map(fn ($item) => [
                'id' => $item->id,
                'src' => Storage::url($item->image_path),
                'caption' => [
                    'description' => $item->description,
                    'position' => $item->position,
                ]
            ]);

        return Inertia::render('Home', [
            'posts' => $posts,
            'projects' => $projects,
            'carouselItems' => $carouselItems,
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
        $project = Project::where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        $contactInfo = ProjectContactInfo::first();

        return Inertia::render('Projects/Show', [
            'slug' => $slug,
            'project' => $this->transformProject($project),
            'contactInfo' => $contactInfo,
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
        $galleries = Gallery::where('is_published', true)
            ->orderBy('published_at', 'desc')
            ->get()
            ->map(fn ($gallery) => $this->transformGallery($gallery));

        return Inertia::render('Gallery/Index', [
            'galleries' => $galleries,
        ]);
    }

    public function galleryAlbum($slug)
    {
        $gallery = Gallery::where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        return Inertia::render('Gallery/Show', [
            'gallery' => $this->transformGallery($gallery),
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
            ->orderBy('sort_order', 'asc')
            ->get()
            ->map(fn ($member) => $this->transformMember($member));

        return Inertia::render('Management', [
            'members' => $members,
        ]);
    }

    public function boardMembers()
    {
        $members = BoardMember::where('is_active', true)
            ->orderBy('sort_order', 'asc')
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

        // Map image_gallery to image_collection with full URLs
        if ($project->image_gallery) {
            $data['image_collection'] = array_map(function($path) {
                return Storage::url($path);
            }, $project->image_gallery);
        } else {
            $data['image_collection'] = [];
        }

        // Map announcements array to single announcement string
        if ($project->announcements && count($project->announcements) > 0) {
            $data['announcement'] = is_array($project->announcements) ? implode("\n", $project->announcements) : $project->announcements;
        }

        // Map other fields
        $data['completion_date'] = $project->end_date;
        $data['contact'] = $project->contact_info;
        $data['phase_info'] = $project->phasing;

        return $data;
    }

    private function transformMember($member)
    {
        $data = $member->toArray();
        
        // Remove direct mapping if images are now all in storage
        // But keep fallback if old paths exist (though we migrated them)
        if ($member->image_path && str_starts_with($member->image_path, 'management/')) {
            $data['image'] = '/images/' . $member->image_path;
        } else {
            $data['image'] = $member->image_path ? Storage::url($member->image_path) : null;
        }

        return $data;
    }

    private function transformGallery($gallery)
    {
        $data = $gallery->toArray();
        if (isset($data['images']) && is_array($data['images'])) {
            $data['images'] = array_map(fn ($image) => Storage::url($image), $data['images']);
        }
        return $data;
    }
}
