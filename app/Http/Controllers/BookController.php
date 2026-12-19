<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use Illuminate\Support\Facades\Validator;
use App\Http\Requests\StoreBookRequest;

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
    // Define validation rules
    $validator = Validator::make($request->all(), [
        'title' => 'required|string|max:255',
        'author' => 'required|string|max:255',
        'description' => 'nullable|string',
        'year_published' => 'required|integer|between:1900,2025',
    ]);

    // Check if validation fails
    if ($validator->fails()) {
        return response()->json([
            'message' => 'Validation failed',
            'errors' => $validator->errors(),
        ], 422);
    }

    // Create a new book with validated data
    $book = Book::create([
        'title' => $request->title,
        'author' => $request->author,
        'description' => $request->description,
        'year_published' => $request->year_published,
    ]);

    // Return a success response
    return response()->json([
        'message' => 'Book created successfully!',
        'book' => $book,
    ], 201);
}
public function update(StoreBookRequest $request, $id)
{
    // Find the book by its ID
    $book = Book::find($id);

    // Check if the book exists
    if (!$book) {
        return response()->json([
            'message' => 'Book not found',
        ], 404);
    }

    // Get validated data
    $data = $request->validated();

    // Update the book properties
    $book->title = $data['title'];
    $book->author = $data['author'];
    $book->description = $data['description'];
    $book->year_published = $data['year_published'];

    // Save the updated book
    $book->save();

    // Return a success response
    return response()->json([
        'message' => 'Book updated successfully!',
        'book' => $book,
    ], 200);
}

}