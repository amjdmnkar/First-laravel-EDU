<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::all();

        return response()->json($books);
    }
    public function show($id)
{
    $book = Book::find($id);

    if (!$book) {
        return response()->json([
            'message' => 'Book not found'
        ], 404);
    }

    return response()->json($book);
}
public function create(Request $request)
{
    $book = Book::create([
        'title' => $request->title,
        'author' => $request->author,
        'description' => $request->description,
        'year_published' => $request->year_published
    ]);

    return response()->json($book, 201);
}
public function update(Request $request, $id)
{
    $book = Book::find($id);

    if (!$book) {
        return response()->json([
            'message' => 'Book not found'
        ], 404);
    }

    $book->update([
        'title' => $request->title,
        'author' => $request->author,
        'description' => $request->description,
        'year_published' => $request->year_published
    ]);

    return response()->json($book, 200);
}
public function delete($id)
{
    $book = Book::find($id);

    if (!$book) {
        return response()->json([
            'message' => 'Book not found'
        ], 404);
    }

    $book->delete();

    return response()->json([
        'message' => 'Book deleted successfully'
    ], 200);
}
}