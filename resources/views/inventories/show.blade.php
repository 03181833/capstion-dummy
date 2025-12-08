@extends('layouts.app')

@section('title', 'Inventory Details')

@section('content')
<div class="container-fluid mt-2">
    <div class="card shadow-sm p-4">
        <h4>Inventory Details</h4>
        <hr>

        <table class="table table-bordered">
            <tr>
                <th>Inventory Name</th>
                <td>{{ $inventory->inventory_name }}</td>
            </tr>
            <tr>
                <th>Project</th>
                <td>{{ $inventory->project_name }}</td>
            </tr>
            <tr>
                <th>Floor</th>
                <td>{{ $inventory->floor_name }}</td>
            </tr>
            <tr>
                <th>Rate per Sqft</th>
                <td>{{ $inventory->rate_per_sqft }}</td>
            </tr>
            <tr>
                <th>Total Sqft</th>
                <td>{{ $inventory->total_sqft }}</td>
            </tr>
            <tr>
                <th>Total Amount</th>
                <td>{{ $inventory->total_amount }}</td>
            </tr>
            <tr>
                <th>Status</th>
                <td>{{ $inventory->is_active ? 'Active' : 'Inactive' }}</td>
            </tr>
            <tr>
                <th>Products</th>
                <td>
                    @if($inventory->product_ids)
                        @foreach($inventory->product_ids as $pid)
                            {{ \App\Models\Product::find($pid)->product_name ?? '' }}@if(!$loop->last), @endif
                        @endforeach         
                    @else
                        N/A
                    @endif
                </td>
            </tr>
        </table>

        <a href="{{ route('inventories.index') }}" class="btn btn-secondary mt-2">Back to List</a>
    </div>
</div>
@endsection
   