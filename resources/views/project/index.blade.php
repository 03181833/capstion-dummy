@extends('layouts.app')

@section('title', 'Project List')
@section('action')
    <a href="{{ route('projects.create') }}" class="btn btn-primary">Add Project</a>
@endsection

@section('content')
<div class="container-fluid mt-2">

    {{-- SweetAlert Success Message --}}
    @if(session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: '{{ session('success') }}',
                timer: 1800,
                showConfirmButton: false
            });
        </script>
    @endif

    <div class="d-flex justify-content-between mb-3">
        <h4>Projects</h4>

        <form class="d-flex" method="GET" action="{{ route('projects.index') }}">
            <input type="text" name="q" class="form-control me-2" placeholder="Search..." value="{{ request('q') }}">
            <button type="submit" class="btn btn-primary">Search</button>
        </form>
    </div>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Name</th>
                        <th>Image</th>
                        <th>Longitude</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($projects as $project)
                    <tr>
                        <td>{{ $project->name }}</td>

                        <td>
                            @if($project->image)
                                <img src="{{ asset('storage/public/images/' . $project->image) }}" 
                                     class="img-thumbnail" 
                                     style="width:100px; height:80px; object-fit:cover;">
                            @else
                                <span class="text-muted">N/A</span>
                            @endif
                        </td>

                        <td>{{ $project->lng ?? 'N/A' }}</td>

                        <td>
                            <div class="d-flex justify-content-center">

                                <a href="{{ route('projects.show', $project->id) }}" 
                                   class="btn btn-sm btn-info me-1">
                                    <i class="bi bi-eye"></i>
                                </a>

                                <a href="{{ route('projects.edit', $project->id) }}" 
                                   class="btn btn-sm btn-warning me-1">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                {{-- Delete --}}
                                <button class="btn btn-sm btn-danger deleteBtn" data-id="{{ $project->id }}">
                                    <i class="bi bi-trash"></i>
                                </button>

                                {{-- Hidden Delete Form --}}
                                <form id="delete-form-{{ $project->id }}" 
                                      action="{{ route('projects.destroy', $project->id) }}" 
                                      method="POST" 
                                      style="display:none;">
                                    @csrf
                                    @method('DELETE')
                                </form>

                            </div>
                        </td>
                    </tr>

                    @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted">No projects found</td>
                    </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        <div class="p-3">
            {{ $projects->links() }}
        </div>
    </div>
</div>

{{-- SweetAlert Delete Confirmation --}}
<script>
document.querySelectorAll('.deleteBtn').forEach(btn => {
    btn.addEventListener('click', function () {
        let id = this.getAttribute('data-id');

        Swal.fire({
            title: "Are you sure?",
            text: "This project will be permanently deleted!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#d33",
            cancelButtonColor: "#3085d6",
            confirmButtonText: "Yes, delete it!"
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form-' + id).submit();
            }
        });

    });
});
</script>

@endsection
