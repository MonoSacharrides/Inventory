@extends('layouts.master')
@section('title', 'Create New User')

@section('content')
<div class="col-12">
    <div class="QA_section">
        <div class="white_box_tittle list_header">
            <h4>Edit Product Form</h4>
        </div>
        <form method="POST" action="{{ url('stocks/update/'. $inventory_transaction->id) }}" class="mb-5">
            @csrf
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="name">Product Name</label>
                    <select class="form-control @error('product') is-invalid @enderror" id="product" name="product">
                        <option value="">Select Product</option>
                        @foreach($products as $product)
                            <option value="{{ $product->id }}" {{ old('product', $inventory_transaction->product_id) == $product->id ? 'selected' : '' }}>{{ $product->name }}</option>
                        @endforeach
                    </select>
                    
                    @error('name')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="unit_cost">Quantity</label>
                    <input type="number" class="form-control @error('unit_quantity') is-invalid @enderror" name="unit_quantity" id="unit_quantity" placeholder="quantity" value="{{ old('unit_quantity',$inventory_transaction->quantity_change) }}">
                    @error('unit_quantity')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="notes">Notes</label>
                    <input type="text" class="form-control @error('notes') is-invalid @enderror" name="notes" id="notes" placeholder="Enter notes" value="{{ old('notes', $inventory_transaction->notes) }}">
                    @error('notes')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
            </div>

            <a href="{{ url('stocks') }}" class="btn btn-secondary mt-3">Cancel</a>
            <button type="submit" class="btn btn-primary mt-3">Save</button>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    
</script>
@endsection