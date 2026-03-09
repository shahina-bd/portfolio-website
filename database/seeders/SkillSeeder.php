<?php

namespace Database\Seeders;

use App\Models\Skill;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SkillSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         Skill::create([
            'type' => 'Skill',
            'skill_name' => 'PHP',
            'short_description' => 'Backend programming language',
            'percentage' => 90,
            'is_active' => 1,
            'user_id' => 1
        ]);

        Skill::create([
            'type' => 'Skill',
            'skill_name' => 'Laravel',
            'short_description' => 'PHP framework',
            'percentage' => 85,
            'is_active' => 1,
            'user_id' => 1
        ]);

        Skill::create([
            'type' => 'Skill',
            'skill_name' => 'Vue.js',
            'short_description' => 'Frontend JS framework',
            'percentage' => 80,
            'is_active' => 1,
            'user_id' => 1
        ]);
    }
}
