<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::latest()->paginate(10);

        return view('products.index');
    }

    /**
     * Get product data for Tabulator.
     */
    public function apiData(Request $request)
    {
        $products = Product::query()
            ->latest()
            ->get();

        return response()->json($products);
    }
}
