<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        return view('home.index');
    }

    // Additional methods can be added here as needed
    public function login()
    {
        return view('home.login');
    }

    public function register()
    {
        return view('home.register');
    }
    public function profile()
    {
        return view('home.profile');
    }

    public function blogSingle()
    {
        return view('blog.single');
    }






}
