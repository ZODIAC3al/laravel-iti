<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Post;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {

// 1. Create 100 random users first
        User::factory(100)->create();

        // 2. Create 100 random posts (they will assign themselves to random users)
        Post::factory(100)->create();
    }
}
