<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Post;
use App\Models\Project;

class FixImagePaths extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'fix:image-paths';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Replace localhost image paths with relative paths';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Fixing Post content paths...');
        
        $posts = Post::all();
        $postCount = 0;

        foreach ($posts as $post) {
            $content = $post->content;
            // Pattern to match localhost URLs
            $pattern = '/http:\/\/localhost\/TDC-Ghana-Admin02\/public\/storage\//';
            
            if (preg_match($pattern, $content)) {
                $newContent = preg_replace($pattern, '/storage/', $content);
                $post->content = $newContent;
                $post->save();
                $postCount++;
            }
        }

        $this->info("Fixed {$postCount} posts.");

        $this->info('Fixing Project descriptions...');
        
        $projects = Project::all();
        $projectCount = 0;

        foreach ($projects as $project) {
            $description = $project->description;
            // Pattern to match localhost URLs
            $pattern = '/http:\/\/localhost\/TDC-Ghana-Admin02\/public\/storage\//';
            
            if (preg_match($pattern, $description)) {
                $newDescription = preg_replace($pattern, '/storage/', $description);
                $project->description = $newDescription;
                $project->save();
                $projectCount++;
            }
        }

        $this->info("Fixed {$projectCount} projects.");
    }
}
