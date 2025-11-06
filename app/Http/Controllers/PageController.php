<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        return view('welcome');
    }

    public function about()
    {
        return view('about');
    }

    public function contact()
    {
        return view('contact');
    }

    public function artikel()
    {
        return view('artikel');
    }

    public function produk()
    {
        return view('produk');
    }

    public function index()
    {
        $produk = "Aqua 1lt";
        return view('index', compact('produk'));
    }

    public function show()
    {
        $produk = ["Aqua 1Lt", "Beer", "Ayam Geprek", "Buku Motivasi", "React"];
        return view('show', compact('produk'));
    }

    public function content()
    {
        $title = 'Harry Maguire';
        $content = 'Harry Potter and the Deathly Hallows: Part 2';

        return view('content', compact('title', 'content'));
    }
}
