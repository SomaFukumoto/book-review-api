<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;

class BookApiController extends Controller
{
    public function index()
    {
        // まずは超シンプルに
        return Book::select('id','title')->withAvg('reviews','rating')->latest()->take(20)->get()
            ->map(function($b){
                return [
                    'id' => $b->id,
                    'title' => $b->title,
                    'average_rating' => round($b->reviews_avg_rating ?? 0, 2),
                ];
            });
    }
}


