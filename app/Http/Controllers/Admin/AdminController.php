<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Menu;

class AdminController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        $products = Menu::all();
        
        return view('admin.index', compact('categories', 'products'));
    }
}
