<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ArticleController extends Controller
{
    public function index(Request $request)
    {
        $nb_items = $request->query('nb_items', 10);
        
        $articles = DB::table('articles')
            ->select('id', 'title', 'content', 'created_at')
            ->latest()
            ->limit($nb_items)
            ->get();
        
        return response()->json($articles);
    }
}

