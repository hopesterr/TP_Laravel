<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TagSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
{
    \App\Models\Tag::factory(5)->create()->each(function ($tag) {
        $tag->articles()->attach(
            \App\Models\Article::inRandomOrder()->take(3)->pluck('id')
        );
    });
}
}
