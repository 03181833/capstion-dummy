@extends('layouts.app')

@section('title', 'Inventory List')

@section('action')
    <a href="{{ route('inventories.create') }}" class="btn btn-primary">Add Inventory</a>
@endsection

@section('content')
<div class="container-fluid mt-2">

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Name</th>  
                        <th>Project</th>   
                        <th>Floor</th>
                        <th>Rate/Sqft</th>
                        <th>Total Sqft</th>
                        <th>Total Amount</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($inventories as $inv) 
                        <tr>
                            <td>{{ $inv->inventory_name }}</td>
                            <td>{{ $inv->project_name }}</td>
                            <td>{{ $inv->floor_name }}</td>
                            <td>{{ $inv->rate_per_sqft }}</td>
                            <td>{{ $inv->total_sqft }}</td>
                            <td>{{ $inv->total_amount }}</td>
                            <td>{{ $inv->is_active ? 'Active' : 'Inactive' }}</td>
                            <td>
                                <a href="{{ route('inventories.show', $inv->id) }}" class="btn btn-info btn-sm"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('inventories.edit', $inv->id) }}" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i></a>
                                <form action="{{ route('inventories.destroy', $inv->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm" onclick="return confirm('Delete this inventory?')"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted">No inventory found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-3">
            {{ $inventories->links() }}
        </div>
    </div>
</div>
@endsection
 