<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;
use App\Models\Category;
use App\Models\Writer;

class EduFunController extends Controller
{
    // Home Page
    public function index()
    {
        $articles = Article::latest()->take(2)->get();
        return view('home', compact('articles'));
    }

    // Category Page
    public function category($slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();
        $articles = $category->articles;
        return view('category', compact('category', 'articles'));
    }

    // Writer Page
    public function writers()
    {
        $writers = Writer::all();
        return view('writers', compact('writers'));
    }

    // Writer Detail
    public function writerDetail($slug)
    {
        $writer = Writer::where('slug', $slug)->firstOrFail();
        $articles = $writer->articles;
        return view('writers_detail', compact('writer', 'articles'));
    }

    // Detail Artikel
    public function articleDetail($slug)
    {
        $article = Article::where('slug', $slug)->firstOrFail();
        return view('detail', compact('article'));
    }

    // About Us
    public function about()
    {
        return view('about');
    }

    // Popular Page
    public function popular()
    {
        $articles = Article::where('is_popular', true)->paginate(3);
        return view('popular', compact('articles'));
    }
}
