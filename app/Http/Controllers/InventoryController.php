<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Inventory;

class InventoryController extends Controller
{
    public function index(){
        $inventories   =   Inventory::get();
        return view('inventories.index', compact('inventories'));
    }

    public function view($id){
        $inventory    =   Inventory::find($id);
        return view('inventories.view', compact('inventory'));
    }

    public function create(){
        return view('inventories.create');
    }

    public function store(Request $request){
        $request->validate([
            'sample'   => 'required',
        ]);

        $inventory    =   new Inventory;
        $inventory->save();
        
        return redirect('/inventories')->withSuccess('Inventory created successfully');
    }

    public function edit($id){

        $inventory    =   Inventory::find($id);

        return view('inventories.view', compact('inventory'));
    }

    public function update(Request $request, $id){
        $inventory    =   Inventory::find($id);
        $inventory->save();

        return redirect('/inventories')->withSuccess('Inventory updated successfully');
    }
}
