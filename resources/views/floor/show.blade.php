@extends('layouts.app')

@section('title', $floor->name)

@section('content')
<div class="container mt-3">
    <div class="card shadow-sm p-4">

        <div class="d-flex justify-content-between align-items-start mb-3">
            <div>
                <h3 class="fw-bold">{{ $floor->name }}</h3>
                <div class="small text-muted">
                    Status:
                    <span class="badge bg-info text-dark text-capitalize">{{ $floor->status }}</span>
                </div>
            </div>

            <div>
                <a href="{{ route('floors.edit', $floor->id) }}" class="btn btn-outline-primary btn-sm">Edit</a>
                <a href="{{ route('floors.index') }}" class="btn btn-outline-secondary btn-sm">Back</a>
            </div>
        </div>

        <div class="row">

            <div class="col-md-4">
                @if($floor->image)
                    <img src="{{ asset('storage/public/images/'.$floor->image) }}" class="img-fluid rounded" alt="">
                @else
                    <div class="border rounded p-4 text-center text-muted">No image</div>
                @endif
            </div>

            <div class="col-md-8">
                <p><strong>Project:</strong> {{ $floor->project->name }}</p>
                <p><strong>Gross Area:</strong> {{ $floor->gross_area }}</p>
                <p><strong>Net Area:</strong> {{ $floor->net_area }}</p>
                <p><strong>Type:</strong> {{ ucfirst($floor->type) }}</p>

                <p><strong>Description:</strong></p>
                <div class="border rounded p-2">
                    {{ $floor->description ?? 'No description' }}
                </div>
            </div>

        </div>

    </div>
</div>
@endsection
