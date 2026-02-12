<?php

namespace App\Http\Controllers;

use App\Models\ProductModel;
use Illuminate\Http\Request;

class ProductController extends Controller
{

    public function index()
    {
        $products = ProductModel::all();
        return view('product.product', compact('products'));
    }

    public function create()
    {
        return view('product.create');
    }

    public function store(Request $request)
    {
        $validate = $request->validate(
            [
                'product_name' => 'required|max:255',
                'price' => 'required|numeric|min:0',
                'stock' => 'required|integer|min:1'
            ]
        );

        ProductModel::create($validate);

        return redirect()->route('product.index')->with('success', 'Product successfully added');
    }


    public function show(ProductModel $product)
    {
        return view('product.show', compact('product'));
    }

    public function edit(ProductModel $product)
    {
        return view('product.edit', compact('product'));
    }

    public function update(Request $request, ProductModel $product)
    {
        $validate = $request->validate(
            [
                'product_name' => 'required|max:255',
                'price' => 'required|numeric|min:0',
                'stock' => 'required|integer|min:1'
            ]
        );

        $product->update($validate);

        return redirect()->route('product.index')->with('success', 'Product updated successfully!');
    }

    public function destroy(ProductModel $product)
    {
        $product->delete();

        return redirect()->route('product.index')->with('success', 'Product Delete Successfuly');
    }
}
