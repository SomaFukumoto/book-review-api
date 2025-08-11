<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Review;

class ReviewController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if($request->has('book_id')){
            return Review::with('user')->where('book_id', $request->book_id)->get();
        }

        return Review::with('user', 'book')->get();
    }

    /**
     * Store a newly created resource in storage.
     */

    public function store(Request $request)
    {
        $request->validate([
            'book_id' => 'required|exists:books,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        //既にレビューしている場合はエラーが発生
        $exists = Review::where('user_id', auth()->id())
                        ->where('book_id', $request->book_id)
                        ->exists();

        if ($exists){
            return response()->json([
                'message' => '既にこの本をレビュー済みです。'
            ], 409);
        }

        $review = Review::create([
            'user_id' => auth()->id(),
            'book_id' => $request->book_id,
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        return response()->json($review, 201);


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
    public function update(Request $request, $id)
    {
        $review = Review::where('id', $id)
        ->where('user_id', auth()->id()) // 自分のレビューだけ編集可
        ->firstOrFail();

    $request->validate([
        'rating' => 'required|integer|min:1|max:5',
        'comment' => 'nullable|string|max:1000',
    ]);

    $review->update([
        'rating' => $request->rating,
        'comment' => $request->comment,
    ]);

    return response()->json([
        'message' => 'レビューを更新しました。',
        'review' => $review
    ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //自分のレビューのみ削除
        $review = \App\Models\Review::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $review->delete();
    }
}
