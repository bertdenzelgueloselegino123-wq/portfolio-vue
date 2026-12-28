<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Portfolio Owner',
            'email' => 'owner@example.com',
            'password' => bcrypt('password'),
        ])->forceFill(['is_owner' => true])->save();

        User::factory()->create([
            'name' => 'Visitor',
            'email' => 'visitor@example.com',
            'password' => bcrypt('password'),
        ]);
    }
}