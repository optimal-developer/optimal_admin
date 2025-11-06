<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Member;

class MemberController extends Controller
{
    public function index()
    {
        $data = Member::with('created_by_user', 'updated_by_user')->get();
        return response()->json(['data' => $data, 'status' => 'success', 'code' => 200], 200);
    }

    public function show(Request $request, $id)
    {
        $data = Member::select('slug', 'full_name',  'phone_number', 'avatar', 'institution_id', 'major_id', 'position')->where('slug', $id)->first();
        return response()->json(['data' => $data, 'status' => 'success', 'code' => 200], 200);
    }

    public function update(Request $request, $id)
    {
        $data = Member::where('slug', $id)->first();
        $data->update($request->all());
        return response()->json(['data' => $data, 'status' => 'success', 'code' => 200], 200);
    }
}
