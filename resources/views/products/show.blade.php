@extends('layouts.app')

@section('title', 'Product Details')

@section('content')
<div class="container mt-3">
    <h3>Product Details</h3>

    <a href="{{ route('products.index') }}" class="btn btn-secondary mb-3">Back to List</a>
    <a href="{{ route('products.edit', $product->id) }}" class="btn btn-primary mb-3">Edit Product</a>

    <div class="card">
        <div class="card-body">
            <h5 class="card-title">{{ $product->name }}</h5>
            <p><strong>Type:</strong> {{ ucfirst($product->type) }}</p>
            <p><strong>Expiry Date:</strong> {{ $product->expiry_date ?? '-' }}</p>
            <p><strong>Status:</strong> {{ $product->is_active ? 'Active' : 'Inactive' }}</p>

            @if($product->type === 'installment')
                <hr>
                <h6>Installment Details</h6>
                <p><strong>DP Percentage:</strong> {{ $product->dp_percentage }}%</p>
                <p><strong>Possession Percentage:</strong> {{ $product->possession_percentage }}%</p>
                <p><strong>No. of Installments:</strong> {{ $product->no_of_installments }}</p>
                <p><strong>Installment Plan:</strong> {{ $product->installment_plan }}</p>
            @elseif($product->type === 'rental')
                <hr>
                <h6>Rental Details</h6>
                <p><strong>Max Rental Percentage:</strong> {{ $product->max_rental_percentage }}%</p>
                <p><strong>Min Rental Percentage:</strong> {{ $product->min_rental_percentage }}%</p>
            @endif
        </div>
    </div>
</div>
@endsection
