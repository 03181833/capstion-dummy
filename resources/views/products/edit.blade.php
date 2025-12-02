@extends('layouts.app')

@section('title', 'Edit Product')

@section('content')
<div class="container mt-3">
    <h3>Edit Product</h3>

    <form action="{{ route('products.update', $product->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Product Name</label>
            <input type="text" name="name" value="{{ $product->name }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Type</label>
            <select name="type" id="type" class="form-select" required>
                <option value="">-- Select Type --</option>
                <option value="installment" {{ $product->type == 'installment' ? 'selected' : '' }}>Installment</option>
                <option value="rental" {{ $product->type == 'rental' ? 'selected' : '' }}>Rental</option>
            </select>
        </div>

        {{-- Installment fields --}}
        <div id="installment_fields" style="display: none;">
            <div class="mb-3">
                <label class="form-label">DP Percentage</label>
                <input type="number" step="0.01" name="dp_percentage" value="{{ $product->dp_percentage }}" class="form-control">
            </div>
            <div class="mb-3">
                <label class="form-label">Possession Percentage</label>
                <input type="number" step="0.01" name="possession_percentage" value="{{ $product->possession_percentage }}" class="form-control">
            </div>
            <div class="mb-3">
                <label class="form-label">Number of Installments</label>
                <input type="number" name="no_of_installments" value="{{ $product->no_of_installments }}" class="form-control">
            </div>
            <div class="mb-3">
                <label class="form-label">Installment Plan</label>
                <input type="text" name="installment_plan" value="{{ $product->installment_plan }}" class="form-control">
            </div>
        </div>

        {{-- Rental fields --}}
        <div id="rental_fields" style="display: none;">
            <div class="mb-3">
                <label class="form-label">Max Rental Percentage</label>
                <input type="number" step="0.01" name="max_rental_percentage" value="{{ $product->max_rental_percentage }}" class="form-control">
            </div>
            <div class="mb-3">
                <label class="form-label">Min Rental Percentage</label>
                <input type="number" step="0.01" name="min_rental_percentage" value="{{ $product->min_rental_percentage }}" class="form-control">
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Expiry Date</label>
            <input type="date" name="expiry_date" value="{{ $product->expiry_date }}" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="is_active" class="form-select">
                <option value="1" {{ $product->is_active ? 'selected' : '' }}>Active</option>
                <option value="0" {{ !$product->is_active ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Update Product</button>
    </form>
</div>

<script>
const typeSelect = document.getElementById('type');
const installmentFields = document.getElementById('installment_fields');
const rentalFields = document.getElementById('rental_fields');

function toggleFields() {
    if(typeSelect.value === 'installment'){
        installmentFields.style.display = 'block';
        rentalFields.style.display = 'none';
    } else if(typeSelect.value === 'rental'){
        installmentFields.style.display = 'none';
        rentalFields.style.display = 'block';
    } else {
        installmentFields.style.display = 'none';
        rentalFields.style.display = 'none';
    }
}

typeSelect.addEventListener('change', toggleFields);

// Initialize fields on page load
window.addEventListener('DOMContentLoaded', toggleFields);
</script>
@endsection
