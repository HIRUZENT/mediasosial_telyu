<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Post;
use App\Models\Comment;
use App\Models\Reply;
use App\Models\Follow;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        /**
         * USERS
         */
        $users = User::factory(10)->create();

        User::create([
            'id' => (string) Str::uuid(),
            'name' => 'Fatihul Chaira',
            'username' => 'fihul123',
            'email' => 'fibul@gmail.com',
            'image' => 'default_profile.png',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);

        User::create([
            'id' => (string) Str::uuid(),
            'name' => 'Hikmal Al Akbar',
            'username' => 'hikmal123',
            'email' => 'hikmal@gmail.com',
            'password' => Hash::make('12345678'),
            'image' => 'default_profile.png',
            'role' => 'user',
        ]);

        User::create([
            'id' => (string) Str::uuid(),
            'name' => 'Fairuz',
            'username' => 'fairuz123',
            'email' => 'fairuz@gmail.com',
            'password' => Hash::make('12345678'),
            'image' => 'default_profile.png',
            'role' => 'user',
        ]);

        User::create([
            'id' => (string) Str::uuid(),
            'name' => 'fadil',
            'username' => 'fadil123',
            'email' => 'fadil@gmail.com',
            'password' => Hash::make('12345678'),
            'image' => 'default_profile.png',
            'role' => 'user',
        ]);
        User::create([
            'id' => \Ramsey\Uuid\Uuid::uuid4()->toString(),
            'name' => 'Admin',
            'username' => 'admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('admin123'),
            'image' => 'default_profile.png',
            'role' => 'admin',
        ]);

        /**
         * POSTS
         */
        // $posts = Post::factory(20)->create();

        // /**
        //  * COMMENTS
        //  */
        // $comments = Comment::factory(40)->create();

        // Comment::create([
        //     'id' => (string) Str::uuid(),
        //     'user_id' => User::inRandomOrder()->first()->id,
        //     'post_id' => Post::inRandomOrder()->first()->id,
        //     'comment' => 'Ini komen dummy',
        // ]);

        // /**
        //  * REPLIES
        //  */
        // Reply::factory(60)->create();

        // /**
        //  * FOLLOW SYSTEM
        //  */
        // Follow::factory(30)->create([
        //     'user_id' => function () {
        //         return User::inRandomOrder()->first()->id;
        //     },
        //     'following_id' => function (array $attributes) {
        //         do {
        //             $followingUser = User::inRandomOrder()->first();
        //         } while ($followingUser->id === $attributes['user_id']);

        //         return $followingUser->id;
        //     },
        // ]);
    }
}
