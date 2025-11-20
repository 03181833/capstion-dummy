@extends('layouts.app')

@section('title', 'Floor Details')

@section('content')
<div class="container-fluid mt-2">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm p-4">

                <h3 class="mb-4">Floor Details</h3>

                <div class="mb-3">
                    <strong>Project:</strong> {{ $floor->project->name }}
                </div>

                <div class="mb-3">
                    <strong>Floor Name:</strong> {{ $floor->name }}
                </div>

                <div class="mb-3">
                    <strong>Gross Area:</strong> {{ $floor->gross_area }}
                </div>

                <div class="mb-3">
                    <strong>Net Area:</strong> {{ $floor->net_area }}
                </div>

                <div class="mb-3">
                    <strong>Status:</strong> {{ ucfirst($floor->status) }}
                </div>

                <div class="mb-3">
                    <strong>Type:</strong> {{ implode(', ', json_decode($floor->type)) }}
                </div>

                <div class="mb-3">
                    <strong>Description:</strong>
                    <p>{{ $floor->description ?? '-' }}</p>
                </div>

                <div class="mb-3">
                    <strong>Floor Image:</strong><br>
                    @if($floor->image)
                        <img src="{{ asset('storage/'.$floor->image) }}" class="img-fluid" alt="Floor Image">
                    @else
                        <p>-</p>
                    @endif
                </div>

                <a href="{{ route('floors.index') }}" class="btn btn-secondary">Back to List</a>
                <a href="{{ route('floors.edit', $floor->id) }}" class="btn btn-primary">Edit Floor</a>

            </div>
        </div>
    </div>
</div>
@endsection
