@extends('layouts.master')
@section('title', 'Create New User')

@section('content')
<div class="col-12">
    <div class="QA_section">
        <div class="white_box_tittle list_header">
            <h4>New Product Form</h4>
        </div>
        <form method="POST" action="{{ url('products/update/'. $product->id) }}" class="mb-5">
            @csrf
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="name">Name</label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" id="name" placeholder="Enter user name" value="{{ old('name', $product->name) }}">
                    @error('name')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="type">Type</label>
                    <input type="text" class="form-control @error('type') is-invalid @enderror" name="type" id="type" placeholder="Enter product type" value="{{ old('type', $product->type) }}">
                    @error('type')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="unit_cost">Unit cost</label>
                    <input type="number" class="form-control @error('unit_cost') is-invalid @enderror" name="unit_cost" id="unit_cost" placeholder="Enter unit cost" value="{{ old('unit_cost', $product->unit_cost) }}">
                    @error('unit_cost')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="price">Unit Price</label>
                    <input type="number" class="form-control @error('price') is-invalid @enderror" name="price" id="price" placeholder="Enter unit price" value="{{ old('price', $product->price) }}">
                    @error('price')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="notes">Notes</label>
                    <input type="text" class="form-control @error('notes') is-invalid @enderror" name="notes" id="notes" placeholder="Enter notes" value="{{ old('notes', $product->notes) }}">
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