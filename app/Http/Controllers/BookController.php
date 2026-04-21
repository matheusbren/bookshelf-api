<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Book::all());
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'genre_id' => 'required|exists:genres,id',
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'pages' => 'nullable|integer|min:1',
            'status' => 'sometimes|in:to_read,reading,finished',
            'rating' => 'nullable|integer|min:1|max:5',
        ]);

        $book = Book::create($validated);

        return response()->json($book, 201);
    }

    public function show(Book $book): JsonResponse
    {
        return response()->json($book);
    }

    public function update(Request $request, Book $book): JsonResponse
    {
        $validated = $request->validate([
            'genre_id' => 'sometimes|required|exists:genres,id',
            'title' => 'sometimes|required|string|max:255',
            'author' => 'sometimes|required|string|max:255',
            'pages' => 'nullable|integer|min:1',
            'status' => 'sometimes|in:to_read,reading,finished',
            'rating' => 'nullable|integer|min:1|max:5',
        ]);

        $book->update($validated);

        return response()->json($book);
    }

    public function destroy(Book $book): JsonResponse
    {
        $book->delete();

        return response()->json(null, 204);
    }
}
