<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        return view('home', [
            'title' => 'Kape Pantanga',
            'tagline' => 'Brewed with Love, Served with Passion',
            'message' => 'Welcome to Kape Pantanga Coffee Shop!'
        ]);
    }

    public function testimonials()
    {
        return view('testimonials', ['title' => 'Customer Testimonials']);
    }

    public function products()
    {
        return view('products', ['title' => 'Our Products']);
    }

    public function contact()
    {
        return view('contact', ['title' => 'Contact Us']);
    }
}
