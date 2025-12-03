<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Skill;
use App\Models\Badge;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create default badges
        $badges = [
            [
                'name' => 'First Exchange',
                'description' => 'Complete your first skill exchange',
                'icon' => 'fas fa-exchange-alt',
                'color' => '#3B82F6',
                'type' => 'exchange_count',
                'threshold' => 1
            ],
            [
                'name' => 'Skill Master',
                'description' => 'Offer 5 different skills',
                'icon' => 'fas fa-trophy',
                'color' => '#F59E0B',
                'type' => 'skill_count',
                'threshold' => 5
            ],
            [
                'name' => 'Top Rated',
                'description' => 'Achieve a 4.5+ average rating',
                'icon' => 'fas fa-star',
                'color' => '#10B981',
                'type' => 'rating',
                'threshold' => 4
            ],
            [
                'name' => 'Community Leader',
                'description' => 'Complete 10 exchanges',
                'icon' => 'fas fa-users',
                'color' => '#8B5CF6',
                'type' => 'exchange_count',
                'threshold' => 10
            ],
        ];

        foreach ($badges as $badge) {
            Badge::create($badge);
        }

        // Create default skills
        $skills = [
            ['name' => 'Web Development', 'category' => 'Technology', 'icon' => 'fas fa-code'],
            ['name' => 'Graphic Design', 'category' => 'Design', 'icon' => 'fas fa-paint-brush'],
            ['name' => 'Cooking', 'category' => 'Culinary', 'icon' => 'fas fa-utensils'],
            ['name' => 'Photography', 'category' => 'Art', 'icon' => 'fas fa-camera'],
            ['name' => 'Guitar Lessons', 'category' => 'Music', 'icon' => 'fas fa-guitar'],
            ['name' => 'Yoga Instruction', 'category' => 'Fitness', 'icon' => 'fas fa-spa'],
            ['name' => 'Language Tutoring', 'category' => 'Education', 'icon' => 'fas fa-language'],
            ['name' => 'Gardening', 'category' => 'Home', 'icon' => 'fas fa-seedling'],
            ['name' => 'Car Maintenance', 'category' => 'Automotive', 'icon' => 'fas fa-car'],
            ['name' => 'Financial Planning', 'category' => 'Finance', 'icon' => 'fas fa-chart-line'],
        ];

        foreach ($skills as $skill) {
            Skill::create([
                'name' => $skill['name'],
                'slug' => \Illuminate\Support\Str::slug($skill['name']),
                'category' => $skill['category'],
                'icon' => $skill['icon'],
                'is_active' => true
            ]);
        }

        // Create admin user
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@skillexchange.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'bio' => 'System Administrator',
            'location' => 'New York, NY',
            'is_verified' => true,
            'is_active' => true
        ]);

        // Create test users
        for ($i = 1; $i <= 10; $i++) {
            User::create([
                'name' => 'User ' . $i,
                'email' => 'user' . $i . '@skillexchange.com',
                'password' => Hash::make('password'),
                'role' => 'user',
                'bio' => 'Test user ' . $i . ' bio',
                'location' => 'City ' . $i,
                'is_active' => true
            ]);
        }
    }
}