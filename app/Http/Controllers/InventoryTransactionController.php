<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\InventoryTransaction;

class InventoryTransactionController extends Controller
{
    public function index(){
        $inventory_transactions   =   InventoryTransaction::get();
        return view('inventory_transactions.index', compact('inventory_transactions'));
    }

    public function view($id){
        $inventory_transaction    =   InventoryTransaction::find($id);
        return view('inventory_transactions.view', compact('inventory_transaction'));
    }

    public function create(){
        return view('inventory_transactions.create');
    }

    public function store(Request $request){
        $request->validate([
            'sample'   => 'required',
        ]);

        $inventory_transaction    =   new InventoryTransaction;
        $inventory_transaction->save();
        
        return redirect('/inventory_transactions')->withSuccess('Transaction created successfully');
    }

    public function edit($id){

        $inventory_transaction    =   InventoryTransaction::find($id);

        return view('inventory_transactions.view', compact('inventory_transaction'));
    }

    public function update(Request $request, $id){
        $inventory_transactions    =   InventoryTransaction::find($id);
        $inventory_transactions->save();

        return redirect('/inventory_transactions')->withSuccess('Transaction updated successfully');
    }

    public function stock_in_list(){
        $stocks     =   InventoryTransaction::where('type', 'in')->get();
        return view('stocks_in.index', compact('stocks'));
    }

    public function stock_out_list(){
        
    }
}
