<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Maker;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $keyword = $request->input('keyword');
        $maker_id = $request->input('maker_id');

        $query = Product::with('maker');

        if (!empty($keyword)) {
            $query->where('product_name', 'like', "%{$keyword}%");
        }

        if (!empty($maker_id)) {
            $query->where('company_id', $maker_id);
        }

        $products = $query->paginate(10);
        $makers = Maker::all();

        return view('home', compact('products', 'makers'));
    }

    public function show($id)
    {
        $product = Product::with('maker')->findOrFail($id);
        return view('show', compact('product'));
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $makers = Maker::all();
        return view('edit', compact('product', 'makers'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'product_name' => 'required|string|max:255',
            'maker_id' => 'required|exists:makers,id',
            'price' => 'required|integer',
            'stock' => 'required|integer',
            'comment' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $product = Product::findOrFail($id);

        $product->product_name = $request->product_name;
        $product->company_id = $request->maker_id;
        $product->price = $request->price;
        $product->stock = $request->stock;
        $product->comment = $request->comment;

        // ✅ 画像削除チェックボックスがオンなら画像削除
        if ($request->has('delete_image') && $product->image_path) {
            Storage::disk('public')->delete($product->image_path);
            $product->image_path = null;
        }

        // ✅ 新しい画像をアップロードした場合のみ上書き
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('images', 'public');
            $product->image_path = $path;
        }

        $product->save();

        return redirect()->route('product.show', $product->id);
    }

    public function create()
    {
        $makers = Maker::all();
        return view('product.create', compact('makers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_name' => 'required|string|max:255',
            'maker_id' => 'required|exists:makers,id',
            'price' => 'required|integer',
            'stock' => 'required|integer',
            'comment' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
        ]);

        $path = null;
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('images', 'public');
        }

        Product::create([
            'product_name' => $request->product_name,
            'maker_id' => $request->maker_id,
            'price' => $request->price,
            'stock' => $request->stock,
            'comment' => $request->comment,
            'image_path' => $path,
        ]);

        return redirect()->route('home');
    }
}

