<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Review;

class ReviewSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Review::query()->delete();


        Review::create(['user_id'=>1,'book_id'=>1,'rating'=>5,'comment'=>'名作！']);
        Review::create(['user_id'=>1,'book_id'=>2,'rating'=>4,'comment'=>'ワクワクした']);
        Review::create(['user_id'=>2,'book_id'=>1,'rating'=>3,'comment'=>'悪くない']);
    }
}
