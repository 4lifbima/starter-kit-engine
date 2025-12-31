<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Transaction;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        $admin = User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'status' => 'active',
        ]);

        $users = User::factory(10)->create([
            'role' => 'user',
            'status' => 'active',
        ]);

        User::factory(5)->create([
            'role' => 'editor',
            'status' => 'inactive',
        ]);

        $categories = ['Sales', 'Services', 'Subscriptions', 'Marketing', 'Utilities', 'Maintenance'];
        $statuses = ['completed', 'pending', 'failed'];
        $types = ['income', 'expense'];

        for ($i = 0; $i < 30; $i++) {
            Transaction::create([
                'user_id' => $admin->id,
                'invoice' => 'INV-' . strtoupper(uniqid()),
                'type' => $types[array_rand($types)],
                'category' => $categories[array_rand($categories)],
                'amount' => rand(100, 50000),
                'status' => $statuses[array_rand($statuses)],
                'description' => 'Sample transaction #' . ($i + 1),
                'created_at' => now()->subDays(rand(0, 180)),
            ]);
        }

        foreach ($users->take(5) as $user) {
            for ($i = 0; $i < 5; $i++) {
                Transaction::create([
                    'user_id' => $user->id,
                    'invoice' => 'INV-' . strtoupper(uniqid()),
                    'type' => $types[array_rand($types)],
                    'category' => $categories[array_rand($categories)],
                    'amount' => rand(50, 10000),
                    'status' => 'completed',
                    'description' => 'User transaction',
                    'created_at' => now()->subDays(rand(0, 90)),
                ]);
            }
        }
    }
}
