@extends('layouts.app')

@section('title', 'Inventory Details')

@section('content')
<div class="container-fluid mt-2">

    <div class="card shadow-sm p-4">
        <div class="d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Inventory Details</h4>
            <a href="{{ route('inventories.edit', $inventory->id) }}" class="btn btn-warning btn-sm">
                <i class="bi bi-pencil-square"></i> Edit
            </a>
        </div>

        <hr>

        <div class="row">
            <!-- Inventory Name -->
            <div class="col-md-4 mb-3">
                <div class="card shadow-sm p-3">
                    <h6 class="text-muted">Inventory Name</h6>
                    <h5>{{ $inventory->inventory_name }}</h5>
                </div>
            </div>

            <!-- Project -->
            <div class="col-md-4 mb-3">
                <div class="card shadow-sm p-3">
                    <h6 class="text-muted">Project</h6>
                    <h5>{{ $inventory->project_name }}</h5>
                </div>
            </div>

            <!-- Floor -->
            <div class="col-md-4 mb-3">
                <div class="card shadow-sm p-3">
                    <h6 class="text-muted">Floor</h6>
                    <h5>{{ $inventory->floor_name }}</h5>
                </div>
            </div>

            <!-- Rate Per Sqft -->
            <div class="col-md-4 mb-3">
                <div class="card shadow-sm p-3">
                    <h6 class="text-muted">Rate per Sqft</h6>
                    <h5>{{ $inventory->rate_per_sqft }}</h5>
                </div>
            </div>

            <!-- Total Sqft -->
            <div class="col-md-4 mb-3">
                <div class="card shadow-sm p-3">
                    <h6 class="text-muted">Total Sqft</h6>
                    <h5>{{ $inventory->total_sqft }}</h5>
                </div>
            </div>

            <!-- Total Amount -->
            <div class="col-md-4 mb-3">
                <div class="card shadow-sm p-3">
                    <h6 class="text-muted">Total Amount</h6>
                    <h5>{{ $inventory->total_amount }}</h5>
                </div>
            </div>

            <!-- Status -->
            <div class="col-md-4 mb-3">
                <div class="card shadow-sm p-3">
                    <h6 class="text-muted">Status</h6>
                    <h5>{{ $inventory->is_active ? 'Active' : 'Inactive' }}</h5>
                </div>
            </div>
        </div>

        <!-- PRODUCT SELECT -->
        <div class="row mt-4">
            <div class="col-md-12">
                <label class="form-label">Products</label>
                {{-- <select id="product_select" class="form-select" multiple>
                    @foreach($inventory->products as $product)
                        <option value="{{ $product->id }}" selected>{{ $product->name }}</option>
                    @endforeach
                </select> --}}
                {{-- <small class="text-muted">Search and select products to see details below</small> --}}
            </div>
        </div>

        <!-- PRODUCT DETAILS CARDS -->
        <div class="row mt-3" id="product-cards">
            @foreach($inventory->products as $product)
            <div class="col-md-6 mb-3 product-card" data-product-id="{{ $product->id }}">
                <div class="card shadow-sm p-3">
                    <h5>{{ $product->name }}</h5>
                    <p><strong>Type:</strong> {{ $product->type }}</p>
                    <p><strong>Installments:</strong> {{ $product->no_of_installments ?? 'N/A' }}</p>
                    <p><strong>DP %:</strong> {{ $product->dp_percentage ?? 'N/A' }}</p>
                    <p><strong>Possession %:</strong> {{ $product->possession_percentage ?? 'N/A' }}</p>
                    <p><strong>Rental Range:</strong> {{ $product->min_rental_percentage ?? 'N/A' }} - {{ $product->max_rental_percentage ?? 'N/A' }}</p>
                    <p><strong>Status:</strong> {{ $product->is_active ? 'Active' : 'Inactive' }}</p>
                </div>
            </div>
            @endforeach
        </div>

        <a href="{{ route('inventories.index') }}" class="btn btn-secondary mt-3">Back to List</a>
    </div>
</div>

<script>
    // Initialize Select2 for searchable multi-select
    $('#product_select').select2({
        placeholder: 'Select Products',
        allowClear: true
    });

    function loadProductCard(product) {
        return `
        <div class="col-md-6 mb-3 product-card" data-product-id="${product.id}">
            <div class="card shadow-sm p-3">
                <h5>${product.name}</h5>
                <p><strong>Type:</strong> ${product.type}</p>
                <p><strong>Installments:</strong> ${product.no_of_installments || 'N/A'}</p>
                <p><strong>DP %:</strong> ${product.dp_percentage || 'N/A'}</p>
                <p><strong>Possession %:</strong> ${product.possession_percentage || 'N/A'}</p>
                <p><strong>Rental Range:</strong> ${product.min_rental_percentage || 'N/A'} - ${product.max_rental_percentage || 'N/A'}</p>
                <p><strong>Status:</strong> ${product.is_active ? 'Active' : 'Inactive'}</p>
            </div>
        </div>`;
    }

    // On product select change
    $('#product_select').on('change', function() {
        let selected = $(this).val() || [];
        let container = $('#product-cards');
        container.html(''); // clear previous

        selected.forEach(id => {
            $.get('/product/ajax/' + id, function(product) {
                container.append(loadProductCard(product));
            });
        });
    });
</script>
@endsection
