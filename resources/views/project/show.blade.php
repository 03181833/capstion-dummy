@extends('layouts.app')

@section('title', $project->name)

@section('content')
<div class="container mt-3">
    <div class="card shadow-sm p-4">
        <div class="d-flex justify-content-between align-items-start mb-3">
            <div>
                <h3 class="fw-bold">{{ $project->name }}</h3>
                <div class="small text-muted">Type: <span class="badge bg-info text-dark text-capitalize">{{ $project->type }}</span></div>
            </div>
            <div>
                <a href="{{ route('projects.edit', $project->id) }}" class="btn btn-outline-primary btn-sm">Edit</a>
                <a href="{{ route('projects.index') }}" class="btn btn-outline-secondary btn-sm">Back</a>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4">
                @if($project->image)
                    <img src="{{ asset('storage/public/images/'.$project->image) }}" class="img-fluid rounded" alt="project image">
                @else
                    <div class="border rounded p-4 text-center text-muted">No image</div>
                @endif
            </div>

            <div class="col-md-8">
                <p><strong>Gross Area:</strong> {{ $project->gross_area }}</p>
                <p><strong>Net Area:</strong> {{ $project->net_area }}</p>
                <p><strong>Latitude:</strong> {{ $project->lat ?? 'N/A' }}</p>
                <p><strong>Longitude:</strong> {{ $project->lng ?? 'N/A' }}</p>
                <p><strong>Description:</strong></p>
                <div class="border rounded p-2">{{ $project->desc ?? 'No description' }}</div>
            </div>
        </div>
    </div>
</div>
@endsection
