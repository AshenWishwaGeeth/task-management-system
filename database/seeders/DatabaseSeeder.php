<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Task;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create test user
        $user = User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password123'),
        ]);

        // Create sample tasks
        Task::factory(20)->create([
            'user_id' => $user->id,
        ]);

        // Create some trashed tasks
        Task::factory(5)->create([
            'user_id' => $user->id,
            'deleted_at' => now(),
        ]);
    }
}