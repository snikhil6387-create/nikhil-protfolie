<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Project;
use App\Models\Skill;
use App\Models\Experience;
use App\Models\Education;
use App\Models\Setting;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
        ]);

        // Create default settings
        Setting::create([
            'key' => 'name',
            'value' => 'John Doe',
        ]);

        Setting::create([
            'key' => 'bio',
            'value' => 'A passionate developer creating amazing web experiences.',
        ]);

        Setting::create([
            'key' => 'about_me',
            'value' => 'I am a full-stack developer with a passion for creating beautiful and functional web applications. I enjoy working with modern technologies and solving complex problems.',
        ]);

        Setting::create([
            'key' => 'email',
            'value' => 'contact@example.com',
        ]);

        Setting::create([
            'key' => 'location',
            'value' => 'New York, USA',
        ]);

        Setting::create([
            'key' => 'social_links',
            'value' => json_encode([
                'github' => 'https://github.com',
                'linkedin' => 'https://linkedin.com',
                'twitter' => 'https://twitter.com',
            ]),
        ]);

        // Create sample skills
        $skills = [
            ['name' => 'PHP', 'category' => 'Backend', 'proficiency' => 90, 'order' => 1],
            ['name' => 'Laravel', 'category' => 'Backend', 'proficiency' => 85, 'order' => 2],
            ['name' => 'JavaScript', 'category' => 'Frontend', 'proficiency' => 88, 'order' => 1],
            ['name' => 'React', 'category' => 'Frontend', 'proficiency' => 80, 'order' => 2],
            ['name' => 'MySQL', 'category' => 'Database', 'proficiency' => 85, 'order' => 1],
            ['name' => 'Git', 'category' => 'Tools', 'proficiency' => 90, 'order' => 1],
        ];

        foreach ($skills as $skill) {
            Skill::create($skill);
        }

        // Create sample projects
        Project::create([
            'title' => 'E-Commerce Platform',
            'slug' => 'ecommerce-platform',
            'short_description' => 'A full-featured e-commerce platform built with Laravel and Vue.js',
            'description' => 'This is a comprehensive e-commerce platform with features including product management, shopping cart, payment integration, order management, and admin dashboard.',
            'technologies' => ['Laravel', 'Vue.js', 'MySQL', 'Stripe'],
            'status' => 'published',
            'featured' => true,
            'order' => 1,
        ]);

        Project::create([
            'title' => 'Task Management App',
            'slug' => 'task-management-app',
            'short_description' => 'A collaborative task management application',
            'description' => 'A modern task management application that allows teams to collaborate effectively with features like real-time updates, drag-and-drop, and team workspaces.',
            'technologies' => ['React', 'Node.js', 'MongoDB', 'Socket.io'],
            'status' => 'published',
            'featured' => true,
            'order' => 2,
        ]);

        // Create sample experience
        Experience::create([
            'title' => 'Senior Web Developer',
            'company' => 'Tech Company Inc.',
            'location' => 'New York, USA',
            'description' => 'Led development of multiple web applications and mentored junior developers.',
            'start_date' => now()->subYears(2),
            'current' => true,
            'order' => 1,
        ]);

        // Create sample education
        Education::create([
            'degree' => 'Bachelor of Science in Computer Science',
            'institution' => 'University of Technology',
            'location' => 'New York, USA',
            'field_of_study' => 'Computer Science',
            'description' => 'Graduated with honors. Focused on software engineering and web development.',
            'start_date' => now()->subYears(6),
            'end_date' => now()->subYears(2),
            'current' => false,
            'order' => 1,
        ]);
    }
}

