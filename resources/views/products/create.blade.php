@extends('layouts.app')

@section('title', 'Add Product')

@section('content')
<div class="container mt-3">
    <h3>Add Product</h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('products.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="name" class="form-label">Product Name</label>
            <input type="text" name="name" id="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="type" class="form-label">Type</label>
            <select name="type" id="type" class="form-select" required>
                <option value="">-- Select Type --</option>
                <option value="installment">Installment</option>
                <option value="rental">Rental</option>
            </select>
        </div>

        {{-- Installment fields --}}
        <div id="installment_fields" style="display: none;">
            <div class="mb-3">
                <label for="dp_percentage" class="form-label">DP Percentage</label>
                <input type="number" step="0.01" name="dp_percentage" class="form-control">
            </div>
            <div class="mb-3">
                <label for="possession_percentage" class="form-label">Possession Percentage</label>
                <input type="number" step="0.01" name="possession_percentage" class="form-control">
            </div>
            <div class="mb-3">
                <label for="no_of_installments" class="form-label">Number of Installments</label>
                <input type="number" name="no_of_installments" class="form-control">
            </div>
            <div class="mb-3">
                <label for="installment_plan" class="form-label">Installment Plan</label>
                <input type="text" name="installment_plan" class="form-control">
            </div>
        </div>

        {{-- Rental fields --}}
        <div id="rental_fields" style="display: none;">
            <div class="mb-3">
                <label for="max_rental_percentage" class="form-label">Max Rental Percentage</label>
                <input type="number" step="0.01" name="max_rental_percentage" class="form-control">
            </div>
            <div class="mb-3">
                <label for="min_rental_percentage" class="form-label">Min Rental Percentage</label>
                <input type="number" step="0.01" name="min_rental_percentage" class="form-control">
            </div>
        </div>

        <div class="mb-3">
            <label for="expiry_date" class="form-label">Expiry Date</label>
            <input type="date" name="expiry_date" class="form-control">
        </div>

        <div class="mb-3">
            <label for="is_active" class="form-label">Status</label>
            <select name="is_active" class="form-select">
                <option value="1">Active</option>
                <option value="0">Inactive</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Save Product</button>
    </form>
</div>

<script>
const typeSelect = document.getElementById('type');
const installmentFields = document.getElementById('installment_fields');
const rentalFields = document.getElementById('rental_fields');

typeSelect.addEventListener('change', function() {
    if(this.value === 'installment'){
        installmentFields.style.display = 'block';
        rentalFields.style.display = 'none';
    } else if(this.value === 'rental'){
        installmentFields.style.display = 'none';
        rentalFields.style.display = 'block';
    } else {
        installmentFields.style.display = 'none';
        rentalFields.style.display = 'none';
    }
});
</script>
@endsection
  