@extends('layouts.app')

@section('title', 'Add Inventory')

@section('content')
<div class="container-fluid mt-2">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card p-4 shadow-sm">
        <form id="inventory-form" method="POST" action="{{ route('inventories.store') }}">
            @csrf

            {{-- PROJECT / FLOOR / INVENTORY NAME --}}
            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label">Project</label>
                    <select name="project_id" id="project_id" class="form-select" required>
                        <option value="">Select Project</option>
                        @foreach($projects as $project)
                            <option value="{{ $project->id }}">{{ $project->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Floor</label>
                    <select name="floor_id" id="floor_id" class="form-select" required>
                        <option value="">Select Floor</option>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Inventory Name</label>
                    <input type="text" name="inventory_name" class="form-control" required>
                </div>
            </div>

            {{-- RATE / SQFT / TOTAL --}}
            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label">Rate per Sqft</label>
                    <input type="number" step="0.01" name="rate_per_sqft" id="rate_per_sqft" class="form-control" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Total Sqft</label>
                    <input type="number" step="0.01" name="total_sqft" id="total_sqft" class="form-control" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Total Amount</label>
                    <input type="text" name="total_amount" id="total_amount" class="form-control" readonly>
                </div>
            </div>

            {{-- PRODUCT MULTI SELECT WITH SELECT2 --}}
            <div class="row mb-3">
                <div class="col-md-12">
                    <label class="form-label">Products</label>
                    <select name="product_ids[]" id="product_ids" multiple class="form-select">
                        @foreach($products as $product)
                            <option value="{{ $product->id }}">{{ $product->name }}</option>
                        @endforeach
                    </select>
                    <small class="text-muted">Search products and select one or more</small>
                </div>
            </div>

            {{-- PRODUCT DETAILS CARDS (populated by JS) --}}
            <div class="row" id="product-details-container"></div>

            {{-- STATUS --}}
            <div class="row mb-3 mt-3">
                <div class="col-md-4">
                    <label class="form-label">Status</label>
                    <select name="is_active" class="form-select" required>
                        <option value="1">Active</option>
                        <option value="0">Inactive</option>
                    </select>
                </div>
            </div>

            {{-- SUBMIT --}}
            <div class="d-grid">
                <button class="btn btn-primary btn-lg">Add Inventory</button>
            </div>
        </form>
    </div>
</div>

{{-- Scripts: Select2 is loaded in layout. Initialize here --}}
<script>
    // ensure DOM ready
    document.addEventListener('DOMContentLoaded', function () {
        // initialize select2 (requires jQuery & select2 loaded in layout)
        if (window.$ && $.fn.select2) {
            $('#product_ids').select2({
                placeholder: 'Search products...',
                width: '100%'
            });
        }

        // fetch floors on project change (existing behaviour)
        $('#project_id').on('change', function() {
            let projectId = $(this).val();
            $('#floor_id').html('<option>Loading...</option>');

            $.get('/inventory/ajax/floors/' + projectId, function(data) {
                let options = '<option value="">Select Floor</option>';
                data.forEach(f => {
                    options += `<option value="${f.id}">${f.name}</option>`;
                });
                $('#floor_id').html(options);
            });
        });

        // auto calculate total amount
        $('#rate_per_sqft, #total_sqft').on('input', function() {
            let rate = parseFloat($('#rate_per_sqft').val()) || 0;
            let sqft = parseFloat($('#total_sqft').val()) || 0;
            $('#total_amount').val((rate * sqft).toFixed(2));
        });

        // When products selection changes -> render cards
        $('#product_ids').on('change', function () {
            const ids = $(this).val() || [];
            const container = $('#product-details-container');
            container.html(''); // clear existing

            if (ids.length === 0) return;

            // Option A: fetch in batch (recommended) - single request
            $.get('/inventory/ajax/products', { ids: ids })
                .done(function(products) {
                    // products is an array of product objects
                    products.forEach(product => {
                        container.append(buildProductCard(product));
                    });
                })
                .fail(function() {
                    // fallback: fetch per-id
                    ids.forEach(id => {
                        $.get('/inventory/ajax/product/' + id)
                            .done(function(product) {
                                container.append(buildProductCard(product));
                            })
                            .fail(function() {
                                container.append(`<div class="col-md-4 mb-3"><div class="alert alert-danger">Failed to load product ${id}</div></div>`);
                            });
                    });
                });
        });

        // helper: build a bootstrap card for a product object
        function buildProductCard(product) {
            const common = `
                <div class="col-md-4 mb-3" id="product-card-${product.id}">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div>
                                    <h5 class="card-title mb-1">${escapeHtml(product.name)}</h5>
                                    <small class="text-muted">Type: ${escapeHtml(product.type)}</small>
                                </div>
                                <div>
                                    <button type="button" class="btn btn-sm btn-outline-danger btn-remove-product" data-pid="${product.id}">Remove</button>
                                </div>
                            </div>

                            ${product.type === 'installment' ? `
                                <p class="mb-1"><strong>Down Payment:</strong> ${product.dp_percentage ?? 'N/A'}%</p>
                                <p class="mb-1"><strong>Possession:</strong> ${product.possession_percentage ?? 'N/A'}%</p>
                                <p class="mb-1"><strong>Installments:</strong> ${product.no_of_installments ?? 'N/A'}</p>
                                <p class="mb-1"><strong>Plan:</strong> ${escapeHtml(product.installment_plan ?? 'N/A')}</p>
                            ` : `
                                <p class="mb-1"><strong>Min Rental:</strong> ${product.min_rental_percentage ?? 'N/A'}%</p>
                                <p class="mb-1"><strong>Max Rental:</strong> ${product.max_rental_percentage ?? 'N/A'}%</p>
                            `}
                            <p class="text-muted mb-0"><strong>Expiry:</strong> ${product.expiry_date ?? 'N/A'}</p>
                        </div>
                    </div>
                </div>
            `;
            return common;
        }

        // remove product card and unselect from select2 when remove button clicked
        $(document).on('click', '.btn-remove-product', function () {
            const pid = $(this).data('pid').toString();
            const select = $('#product_ids');
            const selected = select.val() || [];

            // create new selection array without pid
            const newSelected = selected.filter(id => id !== pid);
            select.val(newSelected).trigger('change'); // updates cards via change handler
        });

        // small helper to escape HTML
        function escapeHtml(text) {
            if (text === null || text === undefined) return '';
            return $('<div/>').text(text).html();
        }
    });
</script>
@endsection
