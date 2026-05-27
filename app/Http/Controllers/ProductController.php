<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query()->with('category');

        $query->when($request->price, fn($q, $price) => $q->where('price', $price))
            ->when($request->title, function($q, $title) {
                $q->whereFullText('title', $title);
            })
            ->when($request->input('content'), function($q, $content) {
                $q->whereFullText('content', $content);
            });

        return Product::query()->with('category')->paginate(20);
    }
}
