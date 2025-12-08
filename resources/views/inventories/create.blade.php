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

            {{-- PRODUCT MULTI SELECT --}}
            <div class="row mb-3">
                <div class="col-md-12">
                    <label class="form-label">Products</label>
                    <select name="product_ids[]" multiple class="form-select">
                        @foreach($products as $product)
                            <option value="{{ $product->id }}">{{ $product->name }}</option>
                        @endforeach
                    </select>
                    <small class="text-muted">Hold CTRL to select multiple</small>
                </div>
            </div>

            {{-- STATUS --}}
            <div class="row mb-3">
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

<script>
    // FETCH FLOORS ON PROJECT CHANGE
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

    // AUTO CALCULATE TOTAL AMOUNT
    $('#rate_per_sqft, #total_sqft').on('input', function() {
        let rate = parseFloat($('#rate_per_sqft').val()) || 0;
        let sqft = parseFloat($('#total_sqft').val()) || 0;
        $('#total_amount').val((rate * sqft).toFixed(2));
    });
</script>
@endsection
