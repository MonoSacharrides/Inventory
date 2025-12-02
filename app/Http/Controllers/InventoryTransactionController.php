<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\InventoryTransaction;
use App\Models\Product;

class InventoryTransactionController extends Controller
{
    public function index()
    {
        $inventory_transactions   =   InventoryTransaction::get();
        return view('inventory_transactions.index', compact('inventory_transactions'));
    }

    public function view_stock_in($id)
    {
        $transaction    =   InventoryTransaction::find($id);
        return view('stocks_in.view', compact('transaction'));
    }

    public function create_stock_in()
    {

        $products = Product::get();

        return view('stocks_in.create', compact('products'));
    }
    public function store_stock_in(Request $request)
    {
        $request->validate([
            'product'   => 'required',
            'quantity'   => 'required',
            'notes'   => 'required',
        ]);
        $transaction = new InventoryTransaction;
        $transaction->product_id = $request->product;
        $transaction->quantity_change = $request->quantity;
        $transaction->notes = $request->notes;
        $transaction->branch_id = env('DEFAULT_BRANCH');
        $transaction->type = 'in';
        $transaction->status = 'pending';

        $transaction->save();


        return redirect('/stocks/stocks_in')->withSuccess('Transaction created successfully');
    }

    public function edit_stock_in($id)
    {

        $inventory_transaction    =   InventoryTransaction::find($id);

        return view('inventory_transactions.view', compact('inventory_transaction'));
    }

    public function update(Request $request, $id){
          $request->validate([
            'product'   => 'required',
            'unit_quantity'   => 'required',
            'notes'=> 'required',
        ]);

        $inventory_transaction   =   InventoryTransaction::find($id);
        $inventory_transaction->product_id   =   $request->product;
        $inventory_transaction->quantity_change = $request->unit_quantity;
        $inventory_transaction->notes   =   $request->notes;
        $inventory_transaction->save();

        return redirect('/stocks')->withSuccess('Transaction updated successfully');
    }

    public function stock_in_list()
    {
        $stocks     =   InventoryTransaction::where('type', 'in')->get();
        return view('stocks_in.index', compact('stocks'));
    }

    public function stock_out_list(){
        $stocks = InventoryTransaction::where('type', 'out')->get();
        return view('stocks_out.index', compact('stocks'));

    }   

    public function create_stock_out(){
        $products   =   Product::all();
        return view('stocks_out.create', compact('products'));
    }
    public function store_stock_out(Request $request){
        $request->validate([
            'product'   => 'required',
            'unit_quantity'   => 'required',
            'notes'=> 'required',
        ]);

        $inventory_transaction    =   new InventoryTransaction;
        $inventory_transaction->product_id   =   $request->product;
       $inventory_transaction->quantity_change = $request->unit_quantity;
        $inventory_transaction->notes   =   $request->notes;
        $inventory_transaction->type   =   'out';
        $inventory_transaction->branch_id   = env('DEFAULT_BRANCH');  
        $inventory_transaction->status = 'pending';
        $inventory_transaction->save();
        
        return redirect('/stocks')->withSuccess('Stock out created successfully');
    }
    public function edit_stock_out($id){

        $inventory_transaction    =   InventoryTransaction::find($id);
        $products   =   Product::all();

        return view('stocks_out.edit', compact('inventory_transaction','products'));
    }
    public function view_stock_out($id){
        $inventory_transaction    =   InventoryTransaction::find($id);
        return view('stocks_out.view', compact('inventory_transaction'));
    }
    public function update_stock_out(Request $request, $id){
        $inventory_transactions    =   InventoryTransaction::find($id);
        $inventory_transactions->save();

        return redirect('/stocks')->withSuccess('Stock out updated successfully');
    }
}
