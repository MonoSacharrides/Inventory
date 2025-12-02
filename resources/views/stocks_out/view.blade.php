@extends('layouts.master')
@section('title', 'User Details')

@section('content')
<div class="col-lg-4 mb-5 mx-auto">
    <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
        
        <!-- Header Section -->
        <div class="bg-primary text-white text-center py-4">
            <img src="{{ asset('img/client_img.png') }}" 
                 class="rounded-circle border border-3 border-white shadow"
                 width="120">

            <h4 class="mt-3 fw-bold">
                {{ $inventory_transaction->product->name }}
            </h4>

            <p class="mb-0 opacity-75">Stock Out Details</p>
        </div>

        <!-- Body -->
        <div class="card-body p-4">

            <!-- Email -->
            <div class="mb-3">
                <small class="text-uppercase text-muted fw-bold">Email</small>
                <p class="fs-6 mt-1">
                    <a href="mailto:{{ $inventory_transaction->email }}" class="text-dark text-decoration-none">
                        {{ $inventory_transaction->email }}
                    </a>
                </p>
            </div>

            <!-- Contact -->
            <div class="mb-3">
                <small class="text-uppercase text-muted fw-bold">Contact Number</small>
                <p class="fs-6 mt-1">{{ $inventory_transaction->mobile_number }}</p>
            </div>

            <!-- Registration Date -->
            <div class="mb-3">
                <small class="text-uppercase text-muted fw-bold">Registration Date</small>
                <p class="fs-6 mt-1">
                    {{ \Carbon\Carbon::parse($inventory_transaction->registration_date)->format('F d, Y') }}
                </p>
            </div>

            <!-- Added By -->
            <div class="mb-3">
                <small class="text-uppercase text-muted fw-bold">Added By</small>
                <p class="fs-6 mt-1">
                    {{ $inventory_transaction->adder ? $inventory_transaction->adder->name : '—' }}
                </p>
            </div>

            <!-- Address -->
            <div class="mb-3">
                <small class="text-uppercase text-muted fw-bold">Address</small>
                <p class="fs-6 mt-1">{{ $inventory_transaction->address }}</p>
            </div>

            <!-- Map -->
            <div class="rounded overflow-hidden shadow-sm">
                <iframe 
                    width="100%" 
                    height="200" 
                    frameborder="0" 
                    style="border:0" 
                    allowfullscreen 
                    src="https://maps.google.it/maps?q={{ $inventory_transaction->address }}&output=embed">
                </iframe>
            </div>

        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    
</script>
@endsection