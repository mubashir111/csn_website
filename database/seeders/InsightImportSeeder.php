<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use App\Models\Insight;
use Illuminate\Support\Str;
use Carbon\Carbon;

class InsightImportSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $baseUrl = env('WP_API_BASE', 'https://fki.jdm.mybluehost.me/website_847bdb74/wp-json/wp/v2');
        $endpoint = "{$baseUrl}/posts?per_page=100&_embed";

        $this->command->info("Fetching posts from: {$endpoint}");

        $response = Http::withoutVerifying()->get($endpoint);

        if ($response->failed()) {
            $this->command->error("Failed to fetch posts: " . $response->body());
            return;
        }

        $posts = $response->json();
        $this->command->info("Found " . count($posts) . " posts. Starting import...");

        foreach ($posts as $post) {
            $slug = $post['slug'];
            $title = $post['title']['rendered'];
            
            // Check if exists
            if (Insight::where('slug', $slug)->exists()) {
                $this->command->line("Skipping existing post: {$slug}");
                continue;
            }

            $imagePath = null;
            // Handle Featured Image
            if (!empty($post['_embedded']['wp:featuredmedia'])) {
                $media = $post['_embedded']['wp:featuredmedia'][0];
                if (isset($media['source_url'])) {
                    $imageUrl = $media['source_url'];
                    $contents = Http::withoutVerifying()->get($imageUrl)->body();
                    
                    if ($contents) {
                        $extension = pathinfo(parse_url($imageUrl, PHP_URL_PATH), PATHINFO_EXTENSION) ?? 'jpg';
                        $filename = "insights/{$slug}.{$extension}";
                        Storage::disk('public')->put($filename, $contents);
                        $imagePath = $filename;
                        $this->command->info("Downloaded image for: {$slug}");
                    }
                }
            }

            Insight::create([
                'title' => $title,
                'slug' => $slug,
                'content' => $post['content']['rendered'],
                'excerpt' => $post['excerpt']['rendered'],
                'image' => $imagePath,
                'published_at' => Carbon::parse($post['date']),
                'is_featured' => false, // Default to false, user can update later
            ]);

            $this->command->info("Imported: {$title}");
        }

        $this->command->info("Import complete!");
    }
}
