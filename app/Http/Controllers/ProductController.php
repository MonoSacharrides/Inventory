<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    public function index(){
        $products   =   Product::get();
        return view('products.index', compact('products'));
    }

    public function view($id){
        $product    =   Product::find($id);
        return view('products.view', compact('product'));
    }

    public function create(){
        return view('products.create');
    }

    public function store(Request $request){
        $request->validate([
            'name'      => 'required',
            'type'      => 'required',
            'unit_cost' => 'required',
            'price'     => 'required',
            'notes'     => 'nullable',
        ]);

        $product            =   new Product;
        $product->name      =   $request->name;   
        $product->type      =   $request->type;   
        $product->unit_cost =   $request->unit_cost;    
        $product->price     =   $request->price;
        $product->notes     =   $request->notes;
        $product->save();   
        
        return redirect('/products')->withSuccess('Product created successfully');
    }

    public function edit($id){

        $product    =   Product::find($id);

        return view('products.edit', compact('product'));
    }

    public function update(Request $request, $id){

        $request->validate([
            'name'      => 'required',
            'type'      => 'required',
            'unit_cost' => 'required',
            'price'     => 'required',
            'notes'     => 'nullable',
        ]);
        
        $product            =   Product::find($id);
        $product->name      =   $request->name;   
        $product->type      =   $request->type;   
        $product->unit_cost =   $request->unit_cost;    
        $product->price     =   $request->price;
        $product->notes     =   $request->notes;
        $product->save();

        return redirect('/products')->withSuccess('Product updated successfully');
    }

    public function destroy($id){

        $product    =   Product::find($id);
        $product->delete();

        return redirect('/products')->withSuccess('Product deleted successfully');
    }
}
