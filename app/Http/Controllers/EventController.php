<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Dotenv\Util\Str;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index()
    {
        $data = Event::all();
        return response()->json(array('data' => $data, 'success' => true),200);
    }

    public function show(Request $request,String $id)
    {
        $data = Event::where('slug',$id)->first();
        return response()->json(array('data' => $data, 'success' => true),200);
    }
}
