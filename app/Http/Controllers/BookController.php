<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;


class BookController extends Controller
{
    public function data(Request $request)
    {
        $data = Book::with('status', 'category', 'library', 'publisher', 'created_by_user', 'updated_by_user')->get();

        return response()->json(['data' => $data, 'status' => 'success', 'code' => 200], 200);
    }

    public function show(Request $request, $id)
    {
        $data = Book::where('slug', $id)->with('status', 'category', 'library', 'publisher', 'created_by_user', 'updated_by_user', 'book_authors')->first();

        return response()->json(['data' => $data, 'status' => 'success', 'code' => 200], 200);
    }
}
