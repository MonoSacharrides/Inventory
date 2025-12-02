@extends('layouts.master')
@section('title', 'Edit New User')

@section('content')
<div class="col-12">
    <div class="QA_section">
        <div class="white_box_tittle list_header">
            <h4>Stock In Form</h4>
        </div>
        <form method="POST" action="{{ url('stocks/stocks_in/update/'. $transaction->id ) }}" class="mb-5">
            @csrf
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="name">Product</label>
                   <select class="form-control @error('product') is-invalid @enderror" name="product" id="product">
                    <option value="" selected disabled>Select Products</option>
                    @foreach ($products as $product) 
                        <option value="{{$product->id}}" {{ old('product', $transaction->product_id) == $product->id ? 'selected' : '' }} >{{$product->name}}</option>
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
                    <label for="unit_cost">Quantity Change</label>
                    <input type="number" class="form-control @error('unit_cost') is-invalid @enderror" name="quantity" id="quantity" placeholder="Enter quantity" value="{{ old('quantity', $transaction->quantity_change) }}">
                    @error('unit_cost')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="notes">Notes</label>
                    <input type="text" class="form-control @error('notes') is-invalid @enderror" name="notes" id="notes" placeholder="Enter notes" value="{{ old('notes', $transaction->notes) }}">
                    @error('notes')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
            </div>

            <a href="{{ url('products') }}" class="btn btn-secondary mt-3">Cancel</a>
            <button type="submit" class="btn btn-primary mt-3">Save</button>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    
</script>
@endsection