<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Comment;

class CommentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $created = 0;

        while ($created < 100) {
            try {
                Comment::factory()->create();
                $created++;
            } catch (\Exception $e) {
                $this->command->info("Intentar de nuevo: " . $e->getMessage());
            }
        }
    }
}
