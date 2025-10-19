<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function data(Request $request)
    {
        $limit = $request->input('limit', 10);
        $data = Book::with('category', 'library', 'publisher', 'book_authors.book_writter')->paginate($limit)->toArray();

        return response()->json($data, 200);
    }

    public function show(Request $request, $id)
    {
        $data = Book::where('slug', $id)->with('category', 'library', 'publisher', 'book_authors.book_writter', 'media', 'type', 'reading', 'created_by_user', 'updated_by_user')->first();

        return response()->json(['data' => $data, 'status' => 'success', 'code' => 200], 200);
    }
}
