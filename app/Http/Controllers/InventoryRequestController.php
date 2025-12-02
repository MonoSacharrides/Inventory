<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\InventoryRequest;

class InventoryRequestController extends Controller
{
    public function index(){
        $inventory_requests   =   InventoryRequest::get();
        return view('inventory_requests.index', compact('inventory_requests'));
    }

    public function view($id){
        $inventory_request    =   InventoryRequest::find($id);
        return view('inventory_requests.view', compact('inventory_request'));
    }

    public function create(){
        return view('inventory_requests.create');
    }

    public function store(Request $request){
        $request->validate([
            'sample'   => 'required',
        ]);

        $inventory_request    =   new InventoryRequest;
        $inventory_request->save();
        
        return redirect('/inventory_requests')->withSuccess('Request created successfully');
    }

    public function edit($id){

        $inventory_request    =   InventoryRequest::find($id);

        return view('inventory_requests.view', compact('inventory_request'));
    }

    public function update(Request $request, $id){
        $inventory_request    =   InventoryRequest::find($id);
        $inventory_request->save();

        return redirect('/inventory_requests')->withSuccess('Request updated successfully');
    }
}
