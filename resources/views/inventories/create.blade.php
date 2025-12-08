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
            <div class="row mb-3">
                <div class="col-md-4">
                    <label>Project</label>
                    <select name="project_id" id="project_id" class="form-select" required>
                        <option value="">Select Project</option>
                        @foreach($projects as $project)
                            <option value="{{ $project->id }}">{{ $project->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label>Floor</label>
                    <select name="floor_id" id="floor_id" class="form-select" required>
                        <option value="">Select Floor</option>
                    </select>
                </div>

                <div class="col-md-4">
                    <label>Inventory Name</label>
                    <input type="text" name="inventory_name" class="form-control" required>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-4">
                    <label>Rate per Sqft</label>
                    <input type="number" step="0.01" name="rate_per_sqft" id="rate_per_sqft" class="form-control" required>
                </div>

                <div class="col-md-4">
                    <label>Total Sqft</label>
                    <input type="number" step="0.01" name="total_sqft" id="total_sqft" class="form-control" required>
                </div>

                <div class="col-md-4">
                    <label>Total Amount</label>
                    <input type="text" name="total_amount" id="total_amount" class="form-control" readonly>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-12">
                    <label>Products</label>
                    <select name="product_ids[]" class="form-select" multiple>
                        @foreach($products as $product)
                            <option value="{{ $product->id }}">{{ $product->product_name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="d-grid">
                <button class="btn btn-primary btn-lg">Add Inventory</button>
            </div>
        </form>
    </div>
</div>

<script>
    // AJAX fetch floors
    $('#project_id').on('change', function() {
        let projectId = $(this).val();
        $('#floor_id').html('<option>Loading...</option>');

        $.get('/inventory/ajax/floors/' + projectId, function(data) {
            let options = '<option value="">Select Floor</option>';
            data.forEach(f => options += `<option value="${f.id}">${f.name}</option>`);
            $('#floor_id').html(options);
        });
    });

    // Auto calculate total_amount
    $('#rate_per_sqft, #total_sqft').on('input', function() {
        let rate = parseFloat($('#rate_per_sqft').val()) || 0;
        let sqft = parseFloat($('#total_sqft').val()) || 0;
        $('#total_amount').val((rate * sqft).toFixed(2));
    });
</script>
@endsection
