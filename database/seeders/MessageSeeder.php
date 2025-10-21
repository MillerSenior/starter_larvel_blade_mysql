<?php

namespace Database\Seeders;

use App\Models\Message;
use App\Models\User;
use Illuminate\Database\Seeder;

class MessageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Skip if messages already exist
        if (Message::count() > 0) {
            $this->command->info('Messages already seeded, skipping...');
            return;
        }

        $admin = User::where('email', 'admin@example.com')->first();
        $users = User::where('role', 'regular')->get();

        // Create messages between admin and regular users
        foreach ($users as $user) {
            // User sends message to admin
            Message::create([
                'sender_id' => $user->id,
                'receiver_id' => $admin->id,
                'content' => 'Hello admin! I have a question about the system.',
                'is_read' => fake()->boolean(70),
                'created_at' => now()->subDays(rand(1, 7)),
            ]);

            // Admin replies
            Message::create([
                'sender_id' => $admin->id,
                'receiver_id' => $user->id,
                'content' => 'Hi! Of course, I\'m here to help. What would you like to know?',
                'is_read' => fake()->boolean(80),
                'created_at' => now()->subDays(rand(1, 6)),
            ]);

            // User sends follow-up
            if (rand(0, 1)) {
                Message::create([
                    'sender_id' => $user->id,
                    'receiver_id' => $admin->id,
                    'content' => fake()->sentence(15),
                    'is_read' => fake()->boolean(50),
                    'created_at' => now()->subDays(rand(0, 5)),
                ]);
            }
        }

        // Create some messages between regular users
        $userCount = $users->count();
        if ($userCount > 1) {
            for ($i = 0; $i < 5; $i++) {
                $sender = $users->random();
                $receiver = $users->where('id', '!=', $sender->id)->random();

                Message::create([
                    'sender_id' => $sender->id,
                    'receiver_id' => $receiver->id,
                    'content' => fake()->sentence(12),
                    'is_read' => fake()->boolean(60),
                    'created_at' => now()->subDays(rand(0, 10)),
                ]);
            }
        }
    }
}
