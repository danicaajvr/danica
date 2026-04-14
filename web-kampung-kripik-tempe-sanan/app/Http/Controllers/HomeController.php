<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Brand;
use App\Models\Product; 

class HomeController extends Controller
{
    public function index()
    {
        $brands = Brand::all();
        return view('home', compact('brands'));
    }

    public function showBrandProducts($id)
    {
        $brand = Brand::findOrFail($id);
        $products = Product::where('brand_id', $id)->get();

        return view('products', compact('brand', 'products'));
    }
}   