<?php

namespace App\Http\Controllers;
use App\Models\product;

use Illuminate\Http\Request;

class productcontroller extends Controller
{
    public function index()
    {
        return view("index", ['products' => product::all()]);
    }

    public function create()
    {
        return view("create");
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            "name" => "required|string|max:255"
        ]);
        $newproduct = product::create($data);
        return redirect(route("products.index"))->with("success","Product is store successfully");
    }

    public function edit(product $product)
    {
        return view("edit", ["product" => $product]);
    }

    public function update(product $product, Request $request)
    {
        $data = $request->validate([
            "name" => "required|string|max:255"
        ]);
        $product->update($data);
        return redirect(route("products.index"))->with("success", "Product is updated successfully");
    }

    public function delete(product $product){
        $product->delete();
        return redirect(route("products.index"))->with("success","Product is deleted successfully");
    }
}
