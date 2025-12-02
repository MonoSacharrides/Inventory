@extends('layouts.master')
@section('title', 'Transaction Details')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3 border-bottom">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="mb-0 text-primary">Transaction Details</h4>
                        <a href="{{ url()->previous() }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                    </div>
                </div>
                
                <div class="card-body p-4">
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <div class="card h-100 border">
                                <div class="card-header bg-light py-3">
                                    <h5 class="mb-0">Product Information</h5>
                                </div>
                                <div class="card-body">
                                    <div class="text-center mb-4">
                                        <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                                            <i class="fas fa-box fa-2x text-primary"></i>
                                        </div>
                                        <h4 class="mt-3 mb-1">{{ $transaction->product->name }}</h4>
                                        <p class="text-muted">Product</p>
                                    </div>
                                    
                                    <div class="mt-4">
                                        <div class="d-flex align-items-center mb-3">
                                            
                                            <div>
                                                <small class="text-muted d-block">Quantity Change</small>
                                                <span class="h5 {{ $transaction->quantity_change > 0 ? 'text-success' : 'text-danger' }}">
                                                    {{ $transaction->quantity_change }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 mb-4">
                            <div class="card h-100 border">
                                <div class="card-header bg-light py-3">
                                    <h5 class="mb-0">Transaction Details</h5>
                                </div>
                                <div class="card-body">
                                    <div class="transaction-details">
                                        <div class="mb-4">
                                            <small class="text-muted d-block mb-1">Transaction Type</small>
                                            <span class="badge {{ $transaction->type == 'incoming' ? 'bg-success' : 'bg-warning' }} py-2 px-3 fs-6">
                                                <i class="fas {{ $transaction->type == 'incoming' ? 'fa-arrow-down' : 'fa-arrow-up' }} me-2"></i>
                                                {{ ucfirst($transaction->type) }}
                                            </span>
                                        </div>

                                        <div class="mb-4">
                                            <small class="text-muted d-block mb-1">Status</small>
                                            <span class="badge {{ $transaction->status == 'completed' ? 'bg-success' : ($transaction->status == 'pending' ? 'bg-warning' : 'bg-secondary') }} py-2 px-3 fs-6">
                                                {{ ucfirst($transaction->status) }}
                                            </span>
                                        </div>

                                        <div class="mb-4">
                                            <small class="text-muted d-block mb-2">Notes</small>
                                            <div class="border rounded p-3 bg-light">
                                                @if($transaction->notes)
                                                    <p class="mb-0">{{ $transaction->notes }}</p>
                                                @else
                                                    <p class="mb-0 text-muted fst-italic">No notes provided</p>
                                                @endif
                                            </div>
                                        </div>


                                        <div class="row">
                                            <div class="col-6">
                                                <small class="text-muted d-block">Transaction ID</small>
                                                <p class="fw-medium mb-0">#{{ $transaction->id }}</p>
                                            </div>
                                            <div class="col-6">
                                                <small class="text-muted d-block">Date</small>
                                                <p class="fw-medium mb-0">
                                                    {{ $transaction->created_at->format('M d, Y') }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
    .transaction-details div {
        padding-bottom: 1rem;
        border-bottom: 1px solid #eee;
    }
    .transaction-details div:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }
    .card {
        transition: transform 0.2s ease-in-out;
    }
    .card:hover {
        transform: translateY(-2px);
    }
    .badge {
        font-weight: 500;
    }
</style>
@endsection

@section('scripts')

@endsection