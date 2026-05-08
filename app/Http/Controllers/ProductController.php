<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
{
    // Hapa baadaye tutavuta bidhaa kutoka kwenye Database
    // $products = Product::all();
    return view('dashboard');
}//
}
