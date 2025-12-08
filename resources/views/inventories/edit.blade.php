@extends('layouts.app')

@section('title', 'Edit Inventory')

@section('content')
<div class="container-fluid mt-2">
    <div class="card p-4 shadow-sm">
        <form method="POST" action="{{ route('inventories.update', $inventory->id) }}">
            @csrf

            <div class="row mb-3">
                <div class="col-md-4">
                    <label>Project</label>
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
                    <label>Floor</label>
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
                    <label>Inventory Name</label>
                    <input type="text" name="inventory_name" class="form-control" value="{{ $inventory->inventory_name }}" required>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-4">
                    <label>Rate per Sqft</label>
                    <input type="number" step="0.01" name="rate_per_sqft" id="rate_per_sqft" class="form-control" value="{{ $inventory->rate_per_sqft }}" required>
                </div>

                <div class="col-md-4">
                    <label>Total Sqft</label>
                    <input type="number" step="0.01" name="total_sqft" id="total_sqft" class="form-control" value="{{ $inventory->total_sqft }}" required>
                </div>

                <div class="col-md-4">
                    <label>Total Amount</label>
                    <input type="text" name="total_amount" id="total_amount" class="form-control" value="{{ $inventory->total_amount }}" readonly>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-12">
                    <label>Products</label>
                    <select name="product_ids[]" class="form-select" multiple>
                        @foreach($products as $product)
                            <option value="{{ $product->id }}" {{ in_array($product->id, $inventory->product_ids ?? []) ? 'selected' : '' }}>
                                {{ $product->product_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-check mb-3">
                <input type="checkbox" name="is_active" class="form-check-input" value="1" {{ $inventory->is_active ? 'checked' : '' }}>
                <label class="form-check-label">Active</label>
            </div>

            <div class="d-grid">
                <button class="btn btn-primary btn-lg">Update Inventory</button>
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
