@extends('layouts.app')

@section('title', 'Project List')
@section('action')
    <a href="{{ route('projects.create') }}" class="btn btn-primary">Add Project</a>
@endsection


@section('content')
<div class="container-fluid mt-2">

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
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
                        <th >Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($projects as $project)
                    <tr>
                        <td>{{ $project->name }}</td>
                        <td>
    @if($project->image)
        <img src="{{ asset('storage/public/images/' . $project->image) }}" alt="Image" 
             class="img-thumbnail" style="width:100px; height:80px; object-fit:cover;">
    @else
        <span class="text-muted">N/A</span>
    @endif
</td>
                        <td>{{ $project->lng ?? 'N/A' }}</td>
                        <td>
                            <div class="d-flex justify-content-center">
                                <a href="{{ route('projects.show', $project->id) }}" class="btn btn-sm btn-info me-1" title="View">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('projects.edit', $project->id) }}" class="btn btn-sm btn-warning me-1" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <button class="btn btn-sm btn-danger" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#deleteModal"
                                    data-id="{{ $project->id }}" 
                                    data-name="{{ $project->name }}" 
                                    title="Delete">
                                    <i class="bi bi-trash"></i>
                                </button>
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

<!-- Delete Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form id="deleteForm" method="POST" action="">
            @csrf
            @method('DELETE')
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Delete Project</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Are you sure you want to delete <strong id="projectName"></strong>?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Yes, Delete</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- JS to set delete form action -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    var deleteModal = document.getElementById('deleteModal');
    deleteModal.addEventListener('show.bs.modal', function(event) {
        var button = event.relatedTarget;
        var id = button.getAttribute('data-id');
        var name = button.getAttribute('data-name');

        var form = document.getElementById('deleteForm');
        form.action = "{{ url('product/delete') }}/" + id;

        var projectName = document.getElementById('projectName');
        projectName.textContent = name;
    });
});
</script>

@endsection
