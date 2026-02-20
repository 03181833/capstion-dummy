@extends('layouts.app')

@section('title', 'Inventory Report (QB)')

@section('content')
<div class="container-fluid mt-2">
    <div class="card shadow-sm p-4">
        <h4 class="mb-4">Inventory Report (QB)</h4>

        <div class="table-responsive">
            <table class="table table-bordered 
            mble-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Total Sqft</th>
                        <th>Rate</th>
                        <th>Total Amount</th>
                        <th>Status</th>

                        <th>Products</th>
                        <th>Product Types</th>

                        <th>Floor</th>
                        <th>Floor Status</th>
                        <th>Floor Gross</th>
                        <th>Floor Net</th>
                        <th>Floor Type</th>

                        <th>Project</th>
                        <th>Project Gross</th>
                        <th>Project Net</th>
                        <th>Lat</th>
                        <th>Lng</th>
                        <th>Project Type</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($inventories as $inv)
                        <tr>
                            <td>{{ $inv->id }}</td>
                            <td>{{ $inv->total_sqft }}</td>
                            <td>{{ $inv->rate_per_sqft }}</td>
                            <td>{{ $inv->total_amount }}</td>
                            <td>
                                <span class="badge {{ $inv->is_active ? 'bg-success' : 'bg-danger' }}">
                                    {{ $inv->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td> 

                            <td>{{ $inv->products ?: '-' }}</td>
                            <td>{{ $inv->product_types ?: '-' }}</td>

                            <td>{{ $inv->floor_name ?: '-' }}</td>
                            <td>{{ $inv->floor_status ?: '-' }}</td>
                            <td>{{ $inv->floor_gross ?: '-' }}</td>
                            <td>{{ $inv->floor_net ?: '-' }}</td>
                            <td>{{ $inv->floor_type ?: '-' }}</td>

                            <td>{{ $inv->project_name ?: '-' }}</td>
                            <td>{{ $inv->project_gross ?: '-' }}</td>
                            <td>{{ $inv->project_net ?: '-' }}</td>
                            <td>{{ $inv->lat ?: '-' }}</td>
                            <td>{{ $inv->lng ?: '-' }}</td>
                            <td>{{ $inv->project_type ?: '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
