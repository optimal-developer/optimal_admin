<?php

namespace App\Http\Controllers;

use App\Models\IsbnBook;
use Illuminate\Http\Request;

class ISBNBookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $id = $request->input('id');
        if ($id) {
            $data = IsbnBook::where('id', $id)->get();
        } else {
            $data = IsbnBook::all();
        }

        return response()->json($data, 200);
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
    public function show(Request $request)
    {
        $id = $request->id;
        $data = IsbnBook::find($id);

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

    public function getBookByMajorId(string $id)
    {
        $data = IsbnBook::where('major_id', $id)->get();
        return response()->json($data);
    }
}
