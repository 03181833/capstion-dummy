@extends('layouts.app')

@section('title', 'Floor List')
@section('action')
    <a href="{{ route('floors.create') }}" class="btn btn-primary">Add Floor</a>
@endsection

@section('content')
<div class="container-fluid mt-2">

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="d-flex justify-content-between mb-3">
        <h4>Floors</h4>
        <form class="d-flex" 
        method="GET" action="{{ route('floors.index') }}">
            <input type="text" name="q" class="form-control me-2"
                   placeholder="Search..." value="{{ request('q') }}">
            <button class="btn btn-primary">Search</button>
        </form>
    </div>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Name</th>
                        <th>Project</th>
                        <th>Status</th>
                        <th>Image</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($floors as $floor)
                    <tr>
                        <td>{{ $floor->name }}</td>
                        <td>{{ $floor->project->name ?? 'N/A' }}</td>
                        <td class="text-capitalize">{{ $floor->status }}</td>

                        <td>
                            @if($floor->image)
                                <img src="{{ asset('storage/public/images/'.$floor->image) }}"
                                     class="img-thumbnail"
                                     style="width:100px; height:80px; object-fit:cover;">
                            @else
                                <span class="text-muted">N/A</span>
                            @endif
                        </td>

                        <td>
                            <div class="d-flex justify-content-center">
                                <a href="{{ route('floors.show', $floor->id) }}" class="btn btn-info btn-sm me-1">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('floors.edit', $floor->id) }}" class="btn btn-warning btn-sm me-1">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <form 
                                action="{{ route('floors.destroy', $floor->id) }}" method="POST"
                                      onsubmit="return confirm('Delete this floor?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>

                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">No floors found</td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        <div class="p-3">
            {{ $floors->links() }}
        </div>
    </div>
</div>
@endsection
