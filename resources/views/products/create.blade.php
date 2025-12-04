@extends('layouts.app')

@section('title', 'Add Product')

@section('content')
<div class="container-fluid mt-2">

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row justify-content-center">
        <div class="col-12">
            <div class="card shadow-sm p-4">

                <h4 class="mb-4">Add Product</h4>

                <form action="{{ route('products.store') }}" method="POST">
                    @csrf

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Product Name</label>
                            <input type="text" name="name" class="form-control" required>
                            @error('name')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Type</label>
                            <select name="type" id="type" class="form-select" required>
                                <option value="">-- Select Type --</option>
                                <option value="installment">Installment</option>
                                <option value="rental">Rental</option>
                            </select>
                            @error('type')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Installment Fields --}}
                    <div id="installment_fields" style="display:none;">
                        <div class="row mb-3">
                            <div class="col-md-3">
                                <label class="form-label">DP Percentage</label>
                                <input type="number" step="0.01" name="dp_percentage" class="form-control">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Possession Percentage</label>
                                <input type="number" step="0.01" name="possession_percentage" class="form-control">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">No. of Installments</label>
                                <input type="number" name="no_of_installments" class="form-control">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Installment Plan</label>
                                <input type="text" name="installment_plan" class="form-control">
                            </div>
                        </div>
                    </div>

                    {{-- Rental Fields --}}
                    <div id="rental_fields" style="display:none;">
                        <div class="row mb-3">

                            <div class="col-md-6">
                                <label class="form-label">Min Rental Percentage</label>
                                <input type="number" step="0.01" name="min_rental_percentage" class="form-control">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Max Rental Percentage</label>
                                <input type="number" step="0.01" name="max_rental_percentage" class="form-control">
                            </div>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Expiry Date</label>
                            <input type="date" name="expiry_date" class="form-control">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Status</label>
                            <select name="is_active" class="form-select">
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg">Save Product</button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</div>

<script>
const typeSelect = document.getElementById('type');
const installmentFields = document.getElementById('installment_fields');
const rentalFields = document.getElementById('rental_fields');

typeSelect.addEventListener('change', function() {
    if (this.value === 'installment') {
        installmentFields.style.display = 'block';
        rentalFields.style.display = 'none';
    } else if (this.value === 'rental') {
        installmentFields.style.display = 'none';
        rentalFields.style.display = 'block';
    } else {
        installmentFields.style.display = 'none';
        rentalFields.style.display = 'none';
    }
});
</script>

@endsection
