<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Post;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        Post::create([
            'title' => 'First Post',
            'author' => 'John Doe',
            'content' => 'This is the content of the first post.',
        ]);

        Post::create([
            'title' => 'Second Post',
            'author' => 'Jane Smith',
            'content' => 'This is the content of the second post.',
        ]);

        Post::create([
            'title' => 'Third Post',
            'author' => 'Alice Johnson',
            'content' => 'This is the content of the third post.',
        ]);
    }
}
