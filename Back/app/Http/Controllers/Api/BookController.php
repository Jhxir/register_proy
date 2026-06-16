<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $q = Book::query();

        if ($request->search) {
            $q->where(function ($query) use ($request) {
                $query->where('title',    'like', "%{$request->search}%")
                      ->orWhere('author',   'like', "%{$request->search}%")
                      ->orWhere('category', 'like', "%{$request->search}%");
            });
        }

        if ($request->category) {
            $q->where('category', $request->category);
        }

        if ($request->availability === 'available') {
            $q->where('available', '>', 0);
        } elseif ($request->availability === 'borrowed') {
            $q->where('available', 0);
        }

        return response()->json($q->orderBy('title')->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'    => 'required|string|max:255',
            'author'   => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'isbn'     => 'nullable|string|unique:books,isbn',
            'copies'   => 'integer|min:1',
            'available'=> 'integer|min:0',
            'color'    => 'nullable|string',
            'status'   => 'in:active,inactive',
        ]);

        $book = Book::create($data);
        return response()->json($book, 201);
    }

    public function update(Request $request, Book $book)
    {
        $data = $request->validate([
            'title'    => 'sometimes|required|string|max:255',
            'author'   => 'sometimes|required|string|max:255',
            'category' => 'sometimes|required|string|max:100',
            'isbn'     => 'nullable|string|unique:books,isbn,' . $book->id,
            'copies'   => 'integer|min:1',
            'available'=> 'integer|min:0',
            'color'    => 'nullable|string',
            'status'   => 'in:active,inactive',
        ]);

        $book->update($data);
        return response()->json($book);
    }

    public function destroy(Book $book)
    {
        $book->delete();
        return response()->json(null, 204);
    }

    public function categories()
    {
        return response()->json(
            Book::distinct()->pluck('category')->sort()->values()
        );
    }
}
