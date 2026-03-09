<?php

namespace Database\Seeders;

use App\Models\Portfolio;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PortfolioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = \App\Models\User::first();

        if ($user) {
            Portfolio::updateOrCreate(
                ['project_link' => 'https://example.com'],
                [
                    'project_name' => 'Portfolio Website',
                    'description' => 'My personal portfolio website built with Laravel & Vue.js',
                    'stack' => 'PHP, Laravel, Vue.js, Bootstrap',
                    'image' => 'https://picsum.photos/seed/portfolio1/600/400',
                    'is_active' => 1,
                    'user_id' => $user->id
                ]
            );

            Portfolio::updateOrCreate(
                ['project_link' => 'https://example-blog.com'],
                [
                    'project_name' => 'Blog Platform',
                    'description' => 'Blog platform with admin panel and CRUD operations',
                    'stack' => 'PHP, Laravel, Tailwind CSS',
                    'image' => 'https://picsum.photos/seed/portfolio2/600/400',
                    'is_active' => 1,
                    'user_id' => $user->id
                ]
            );
        }
    }
}
