<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BookCategories;
use App\Models\BookWritter;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function data(Request $request)
    {
        $limit = $request->input('limit', 10);
        $program_category = $request->input('program_category');
        $category = $request->input('category');
        $search = $request->input('search');
        $author = $request->input('author');

        $query = Book::with('categories', 'library', 'publisher', 'book_authors.book_writter');
        if ($program_category) {
            $query->where('program_category', $program_category);
        }

        if ($category) {
            $query->where(function ($q) use ($category) {
                $q->where('category', $category)
                    ->orWhereHas('categories', function ($q2) use ($category) {
                        $q2->where('book_category_id', $category);
                    });
            });
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                    ->orWhereHas('book_authors.book_writter', function ($q2) use ($search) {
                        $q2->where('name', 'like', '%' . $search . '%');
                    });
            });
        }

        if ($author) {
            $query->whereHas('book_authors.book_writter', function ($q) use ($author) {
                $q->where('name', 'like', '%' . $author . '%');
            });
        }

        $data = $query->paginate($limit)->toArray();

        return response()->json($data, 200);
    }

    public function show(Request $request, $id)
    {
        $data = Book::where('slug', $id)->with('categories', 'library', 'publisher', 'book_authors.book_writter', 'media', 'type', 'reading', 'created_by_user', 'updated_by_user')->first();

        return response()->json(['data' => $data, 'status' => 'success', 'code' => 200], 200);
    }

    public function categories(Request $request)
    {
        $program_category = $request->input('program_category');
        $query = BookCategories::where('is_active', 1);
        if ($program_category) {
            $query->where('program_category', $program_category);
        }
        $data = $query->get();
        return response()->json(['data' => $data, 'status' => 'success', 'code' => 200], 200);
    }

    public function authors(Request $request)
    {
        $program_category = $request->input('program_category');
        $query = BookWritter::where('is_active', 1);
        if ($program_category) {
            $query->where('program_category', $program_category);
        }

        $data = $query->get();


        return response()->json(['data' => $data, 'status' => 'success', 'code' => 200], 200);
    }
}
