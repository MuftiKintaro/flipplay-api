<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Kintaro Creator',
            'email' => 'creator@flipplay.test',
            'password' => 'password123',
            'role' => 'creator',
        ]);

        User::factory()->create([
            'name' => 'Rina User',
            'email' => 'user@flipplay.test',
            'password' => 'password123',
            'role' => 'user',
        ]);
    }
}
