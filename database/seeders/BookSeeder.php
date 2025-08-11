<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Book;

class BookSeeder extends Seeder
{


    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Book::query()->delete();


        Book::create(['title' => 'ノルウェイの森','author'=>'村上春樹','genre'=>'文学','description'=>'1987年の長編。']);
        Book::create(['title'=>'ハリー・ポッター','author'=>'J.K.ローリング','genre'=>'ファンタジー','description'=>'魔法学校の物語。']);
        Book::create(['title'=>'アルケミスト','author'=>'パウロ・コエーリョ','genre'=>'冒険','description'=>'少年の旅の物語。']);
    }
}
