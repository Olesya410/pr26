<?php

namespace App\Http\Controllers\Admin;


use App\Http\Controllers\Controller; 
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        return view('admin.dashboard');
    }
    
    public function products()
    {
        return view('admin.products');
    }

    public function categories()
    {
        return view('admin.categories');
    }
    
    public function orders()
    {
        return view('admin.orders');
    }
}