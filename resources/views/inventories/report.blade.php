@extends('layouts.app')

@section('title', 'Inventory Report')

@section('content')
<div class="container-fluid mt-2">

    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm p-4">

                <h4 class="mb-4">Inventory Report</h4>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>Inventory ID</th>
                                <th>Total Sqft</th>
                                <th>Rate / Sqft</th>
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
                                <th>Latitude</th>
                                <th>Longitude</th>
                                <th>Project Type</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($inventories as $inventory)
                                <tr>
                                    {{-- Inventory --}}
                                    <td>{{ $inventory->id }}</td>
                                    <td>{{ $inventory->total_sqft }}</td>
                                    <td>{{ $inventory->rate_per_sqft }}</td>
                                    <td>{{ $inventory->total_amount }}</td>
                                    <td>
                                        <span class="badge {{ $inventory->is_active ? 'bg-success' : 'bg-danger' }}">
                                            {{ $inventory->is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>

                                    {{-- Products (Pivot) --}}
                                    <td>
                                        {{ $inventory->products->pluck('name')->implode(', ') ?: '-' }}
                                    </td>
                                    <td>
                                        {{ $inventory->products->pluck('type')->implode(', ') ?: '-' }}
                                    </td>

                                    {{-- Floor --}}
                                    <td>{{ $inventory-> floor->name ?? '-' }}</td>
                                    <td>{{ $inventory->floor->status ?? '-' }}</td>
                                    <td>{{ $inventory->floor->gross_area ?? '-' }}</td>
                                    <td>{{ $inventory->floor->net_area ?? '-' }}</td>
                                    <td>{{ $inventory->floor->type ?? '-' }}</td>

                                    {{-- Project --}}
                                    <td>{{ $inventory->project->name ?? '-' }}</td>
                                    <td>{{ $inventory->project->gross_area ?? '-' }}</td>
                                    <td>{{ $inventory->project->net_area ?? '-' }}</td>
                                    <td>{{ $inventory->project->lat ?? '-' }}</td>
                                    <td>{{ $inventory->project->lng ?? '-' }}</td>
                                    <td>{{ $inventory->project->type ?? '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
 
            </div>     
        </div>
    </div>
</div>
@endsection
 
 
 
 
 
 
 
 
 