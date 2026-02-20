@extends('layouts.app')

@section('title', 'Edit Inventory')

@section('content')
<div class="container-fluid mt-2">
    <div class="card p-4 shadow-sm">
        <form method="POST" action="{{ route('inventories.update', $inventory->id) }}">
            @csrf

            {{-- PROJECT / FLOOR / INVENTORY NAME --}}
            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label">Project</label>
                    <select name="project_id" id="project_id" class="form-select" required>
                        <option value="">Select Project</option>
                        @foreach($projects as $project)
                            <option value="{{ $project->id }}" {{ $inventory->project_id == $project->id ? 'selected' : '' }}>
                                {{ $project->name }}
                            </option>
                        @endforeach
                    </select>
                </div> 

                <div class="col-md-4">
                    <label class="form-label">Floor</label>
                    <select name="floor_id" id="floor_id" class="form-select" required>
                        <option value="">Select Floor</option>
                        @foreach($floors as $floor)
                            <option value="{{ $floor->id }}" {{ $inventory->floor_id == $floor->id ? 'selected' : '' }}>
                                {{ $floor->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Inventory Name</label>
                    <input type="text" name="inventory_name" class="form-control" value="{{ $inventory->inventory_name }}" required>
                </div>
            </div>

            {{-- RATE / SQFT / TOTAL --}}
            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label">Rate per Sqft</label>
                    <input type="number" step="0.01" name="rate_per_sqft" id="rate_per_sqft" class="form-control" value="{{ $inventory->rate_per_sqft }}" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Total Sqft</label>
                    <input type="number" step="0.01" name="total_sqft" id="total_sqft" class="form-control" value="{{ $inventory->total_sqft }}" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Total Amount</label>
                    <input type="text" name="total_amount" id="total_amount" class="form-control" value="{{ $inventory->total_amount }}" readonly>
                </div>
            </div>

            {{-- PRODUCT MULTI SELECT --}}
            <div class="row mb-3">
                <div class="col-md-12">
                    <label class="form-label">Products</label>
                    <select name="product_ids[]" id="product_select" class="form-select" multiple>
                        @foreach($products as $product)
                            <option value="{{ $product->id }}" {{ in_array($product->id, $inventory->product_ids ?? []) ? 'selected' : '' }}>
                                {{ $product->name }}
                            </option>
                        @endforeach
                    </select>
                    <small class="text-muted">Start typing to search products. Hold CTRL to select multiple.</small>
                </div>
            </div>

            {{-- PRODUCT DETAILS CARD --}}
            <div class="row mb-3" id="product-details-container" style="display:none;">
                <div class="col-md-12">
                    <div class="card p-3 shadow-sm" id="product-details-card">
                        <h5 id="product-name"></h5>
                        <p><strong>Type:</strong> <span id="product-type"></span></p>
                        <p><strong>Installments:</strong> <span id="product-installments"></span></p>
                        <p><strong>DP %:</strong> <span id="product-dp"></span></p>
                        <p><strong>Possession %:</strong> <span id="product-possession"></span></p>
                        <p><strong>Rental Range:</strong> <span id="product-rental"></span></p>
                        <p><strong>Status:</strong> <span id="product-status"></span></p>
                    </div>
                </div>
            </div>

            {{-- STATUS --}}
            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label">Status</label>
                    <select name="is_active" class="form-select" required>
                        <option value="1" {{ $inventory->is_active ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ !$inventory->is_active ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
            </div>

            {{-- SUBMIT --}}
            <div class="d-grid">
                <button class="btn btn-primary btn-lg">Update Inventory</button>
            </div>
        </form>
    </div>
</div>

<script>
    // FETCH FLOORS ON PROJECT CHANGE
    $('#project_id').on('change', function() {
        let projectId = $(this).val();
        $('#floor_id').html('<option>Loading...</option>');

        $.get('/inventory/ajax/floors/' + projectId, function(data) {
            let options = '<option value="">Select Floor</option>';
            data.forEach(f => options += `<option value="${f.id}">${f.name}</option>`);
            $('#floor_id').html(options);
        });
    });

    // AUTO CALCULATE TOTAL AMOUNT
    $('#rate_per_sqft, #total_sqft').on('input', function() {
        let rate = parseFloat($('#rate_per_sqft').val()) || 0;
        let sqft = parseFloat($('#total_sqft').val()) || 0;
        $('#total_amount').val((rate * sqft).toFixed(2));
    });

    // PRODUCT DETAILS AJAX
    $('#product_select').on('change', function() {
        let selectedId = $(this).val();
        if(selectedId.length === 0) {
            $('#product-details-container').hide();
            return;
        }

        // Take first selected product for details card
        let productId = selectedId[0];

        $.get('/product/ajax/' + productId, function(product) {
            $('#product-name').text(product.name);
            $('#product-type').text(product.type);
            $('#product-installments').text(product.no_of_installments || 'N/A');
            $('#product-dp').text(product.dp_percentage || 'N/A');
            $('#product-possession').text(product.possession_percentage || 'N/A');
            $('#product-rental').text(`${product.min_rental_percentage || 'N/A'} - ${product.max_rental_percentage || 'N/A'}`);
            $('#product-status').text(product.is_active ? 'Active' : 'Inactive');

            $('#product-details-container').show();
        });
    });
</script>
@endsection
