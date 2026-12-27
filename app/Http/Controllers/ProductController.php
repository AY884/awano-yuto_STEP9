<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Like;
use App\Models\Product;

class ProductController extends Controller
{
    public function create()
    {
        return view('seller_product.create');
    }

    //create.blade.phpのフォームが送信されたとき$requestが作られて$requestに情報が格納される
    public function store(Request $request)
    {
        //バリデーション
        $request->validate([
            'product_name' => 'required|string|max:255',
            'price' => 'required|integer|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'required|string|max:255',
            'image' => 'required|image',
        ]);

        //DB保存
        $product = new Product();
        $product->user_id = auth()->id();
        $product->company_id = auth()->user()->company_id;
        $product->product_name = $request->input('product_name');
        $product->price = $request->input('price');
        $product->description = $request->input('description');
        $product->stock = $request->input('stock');

        //画像保存
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 'public');
            $product->img_path = $path;
        }

        $product->save();

        //登録完了後のリダイレクト
        return redirect()->route('mypage');
    }

    public function detail($id)
    {
        $product = Product::with(['company', 'user.company'])->find($id);

        if (!$product) {
            abort(404);
        }

        $is_liked = auth()->check() && Like::isLikedBy(auth()->id(), $product->id);

        return view('buyer_product.detail', compact('product', 'is_liked'));
    }

    public function index(Request $request)
    {
        $products = Product::searchForBuyer(
            $request->input('keyword'),
            $request->input('min_price'),
            $request->input('max_price'),
            auth()->id()
        );

        return view('buyer_product.index', compact('products'));
    }

    public function show($id)
    {
        $product = Product::find($id);
        if (!$product || $product->user_id !== auth()->id()) {
            abort(403);
        }
        return view('seller_product.show', compact('product'));
    }

    public function edit($id)
    {
        $product = Product::find($id);
        if (!$product || $product->user_id !== auth()->id()) {
            abort(403);
        }
        return view('seller_product.edit', compact('product'));
    }

    public function destroy($id)
    {
        $product = Product::find($id);

        if (!$product || $product->user_id !== auth()->id()) {
            abort(403);
        }

        $product->likes()->delete();
        $product->delete();

        return redirect()->route('mypage')->with('success', '商品を削除しました。');
    }

    public function update(Request $request, Product $product)
    {
        if ($product->user_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'product_name' => 'required|string|max:255',
            'price' => 'required|integer|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'required|string|max:255',
            'image' => 'nullable|image',
        ]);

        $product->product_name = $validated['product_name'];
        $product->price = $validated['price'];
        $product->description = $validated['description'];
        $product->stock = $validated['stock'];

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 'public');
            $product->img_path = $path;
        }

        $product->save();

        return redirect()->route('products.show', $product->id)->with('success', '商品を編集しました。');
    }
}
