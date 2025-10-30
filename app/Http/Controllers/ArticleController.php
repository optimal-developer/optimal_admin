<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;

class ArticleController extends Controller
{
    public function index()
    {
        try{
            $data = Article::with('article_category')->get();
            return response()->json(array('data' => $data, 'success' => true), 200);
        }catch (\Exception $e){
            return response()->json(array('data' => null, 'success' => false, 'message' => $e->getMessage()), 200);
        }
    }

    public function show(Request $request, String $id)
    {
        if (!$id) {
            return response()->json(array('data' => null, 'success' => false), 200);
        }
        try {

            $data = Article::where('slug', $id)->with('article_category')->first();
            return response()->json(array('data' => $data, 'success' => true), 200);
        } catch (\Exception $e) {
            return response()->json(array('data' => null, 'success' => false, 'message' => $e->getMessage()), 200);
        }
    }
}
