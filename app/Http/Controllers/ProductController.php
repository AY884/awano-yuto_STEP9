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

        $img_path = null;
        if ($request->hasFile('image')) {
            $img_path = $request->file('image')->store('products', 'public');
        }

        Product::createListing([
            'user_id' => auth()->id(),
            'company_id' => auth()->user()->company_id,
            'product_name' => $request->input('product_name'),
            'price' => $request->input('price'),
            'description' => $request->input('description'),
            'stock' => $request->input('stock'),
            'img_path' => $img_path,
        ]);

        //登録完了後のリダイレクト
        return redirect()->route('mypage')->with('success', '商品を登録しました。');
    }

    public function detail($id)
    {
        $product = Product::findDetail((int) $id);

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
        $product = Product::findById((int) $id);
        if (!$product || $product->user_id !== auth()->id()) {
            abort(403);
        }
        return view('seller_product.show', compact('product'));
    }

    public function edit($id)
    {
        $product = Product::findById((int) $id);
        if (!$product || $product->user_id !== auth()->id()) {
            abort(403);
        }
        return view('seller_product.edit', compact('product'));
    }

    public function destroy($id)
    {
        $product = Product::findById((int) $id);

        if (!$product || $product->user_id !== auth()->id()) {
            abort(403);
        }

        $product->deleteWithLikes();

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

        $product_data = [
            'product_name' => $validated['product_name'],
            'price' => $validated['price'],
            'description' => $validated['description'],
            'stock' => $validated['stock'],
        ];

        if ($request->hasFile('image')) {
            $product_data['img_path'] = $request->file('image')->store('products', 'public');
        }

        $product->updateListing($product_data);

        return redirect()->route('products.show', $product->id)->with('success', '商品を編集しました。');
    }
}
