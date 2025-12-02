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

        $transaction    =   InventoryTransaction::find($id);

        $products = Product::get();

        return view('stocks_in.edit', compact('transaction', 'products'));
    }

    public function update_stock_in(Request $request, $id)
    {
        $request->validate([
            'product'   => 'required',
            'quantity'   => 'required',
            'notes'   => 'required',
        ]);
        $transaction    =   InventoryTransaction::find($id);

        $transaction->product_id = $request->product;
        $transaction->quantity_change = $request->quantity;
        $transaction->notes = $request->notes;

        $transaction->save();

        return redirect('/stocks/stocks_in')->withSuccess('Transaction updated successfully');
    }

    public function stock_in_list()
    {
        $stocks     =   InventoryTransaction::where('type', 'in')->get();
        return view('stocks_in.index', compact('stocks'));
    }

    public function stock_out_list() {}
}
