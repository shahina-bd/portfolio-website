<?php

namespace Database\Seeders;

use App\Models\Contact;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ContactSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = \App\Models\User::first();

        if ($user) {
            Contact::firstOrCreate(
                ['email' => 'john@example.com'],
                [
                    'name' => 'John Doe',
                    'message' => 'Hi, I am interested in your services.',
                    'user_id' => $user->id
                ]
            );

            Contact::firstOrCreate(
                ['email' => 'jane@example.com'],
                [
                    'name' => 'Jane Smith',
                    'message' => 'Can we collaborate on a project?',
                    'user_id' => $user->id
                ]
            );
        }
    }
}
