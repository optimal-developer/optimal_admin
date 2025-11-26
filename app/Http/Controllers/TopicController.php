<?php

namespace App\Http\Controllers;

use App\Models\IsbnTopic;
use Illuminate\Http\Request;

class TopicController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $id = $request->input('id');
        if ($id) {
            $data = IsbnTopic::where('id', $id)->get();
        } else {
            $data = IsbnTopic::all();
        }
        return response()->json($data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $data = IsbnTopic::find($id);

        return response()->json($data, 200);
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

    public function getTopicByBookId(string $id)
    {
        $data = IsbnTopic::where('isbn_book_id', $id)->get();
        return response()->json($data);
    }
}
