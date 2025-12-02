@extends('layouts.app')

@section('title', 'Product List')

@section('content')
<div class="container mt-3">
    <h3>Product List</h3>

    <a href="{{ route('products.create') }}" class="btn btn-success mb-3">
        <i class="bi bi-plus-circle"></i> Add Product
    </a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Name</th>
                <th>Type</th>
                <th>Expiry Date</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $product)
                <tr>
                    <td>{{ $product->name }}</td>
                    <td>{{ ucfirst($product->type) }}</td>
                    <td>{{ $product->expiry_date ?? '-' }}</td>
                    <td>
                        @if($product->is_active)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-danger">Inactive</span>
                        @endif
                    </td>
                    <td>
                        {{-- View icon --}}
                        <a href="{{ route('products.show', $product->id) }}" class="btn btn-info btn-sm" title="View">
                            <i class="bi bi-eye"></i>
                        </a>

                        {{-- Edit icon --}}
                        <a href="{{ route('products.edit', $product->id) }}" class="btn btn-primary btn-sm" title="Edit">
                            <i class="bi bi-pencil-square"></i>
                        </a>

                        {{-- Delete icon --}}
                        <form action="{{ route('products.destroy', $product->id) }}" method="POST" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" 
                                title="Delete" 
                                onclick="return confirm('Are you sure you want to delete this product?')">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
