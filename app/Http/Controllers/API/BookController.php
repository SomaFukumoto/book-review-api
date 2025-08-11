<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Review;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    //一覧取得
    public function index()
    {
        return Book::all();
    }

    /**
     * Store a newly created resource in storage.
     */
    //新規登録
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
        ]);

        $book = Book::create($request->all());
        return response()->json($book, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function averageRating($id)
    {
        $book = Book::findOrFail($id);

        $avarage = Review::where('book_id', $book->id)->avg('rating');

        return response()->json([
            'book_id' => $book->id,
            'avarage_rating' => round($avarage, 2),
        ]);
    }
}
