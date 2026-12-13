<?php

namespace App\Http\Controllers;

class BlogController extends Controller
{
    public function index()
    {
        return view('Pages.blogspage');
    }

    public function create()
    {
        return view('Pages.createpage');
    }
}
