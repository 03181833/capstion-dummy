@extends('layouts.app')

@section('title', 'Inventory Details')

@section('content')
<div class="container-fluid mt-2">

    <div class="card shadow-sm p-4">
        <div class="d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Inventory Details</h4>

            <!-- ✅ EDIT BUTTON -->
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

            <!-- Products -->
            <div class="col-md-8 mb-3">
                <div class="card shadow-sm p-3">
                    <h6 class="text-muted">Products</h6>
                    <h5>
                        @if($inventory->product_ids)
                            @foreach($inventory->product_ids as $pid)
                                <span class="badge bg-primary me-1">
                                    {{ \App\Models\Product::find($pid)->name ?? '' }}
                                </span>
                            @endforeach
                        @else
                            <span class="text-muted">N/A</span>
                        @endif
                    </h5>
                </div>
            </div>

        </div>

        <a href="{{ route('inventories.index') }}" class="btn btn-secondary mt-3">Back to List</a>

    </div>

</div>
@endsection
