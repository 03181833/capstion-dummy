@extends('layouts.app')

@section('title', 'Edit Project')

@section('content')
<div class="container-fluid mt-2">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row justify-content-center">
        <div class="col-12">
            <div class="card shadow-sm p-4">
                <form action="{{ route('projects.update', $project->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Project Name</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $project->name) }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Gross Area</label>
                            <input type="number" name="gross_area" class="form-control" value="{{ old('gross_area', $project->gross_area) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Net Area</label>
                            <input type="number" name="net_area" class="form-control" value="{{ old('net_area', $project->net_area) }}">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Latitude</label>
                            <input type="text" name="lat" class="form-control" value="{{ old('lat', $project->lat) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Longitude</label>
                            <input type="text" name="lng" class="form-control" value="{{ old('lng', $project->lng) }}">
                        </div>
                         <div class="col-md-4">
                            <label for="type" class="form-label">Type</label>
                               <select name="type[]" class="form-select select2" multiple="multiple" required>
                                <option value="residential" {{ in_array('residential', $project->type) ? 'selected' : '' }}>Residential</option>
                                 <option value="commercial" {{ in_array('commercial', $project->type) ? 'selected' : '' }}>Commercial</option>
                                   <option value="offices" {{ in_array('offices', $project->type) ? 'selected' : '' }}>Offices</option>
                                     <option value="shops" {{ in_array('shops', $project->type) ? 'selected' : '' }}>Shops</option>
                                    </select>

                            @error('type')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-12">
                            <label class="form-label">Project Description</label>
                            <textarea name="description" class="form-control" rows="4">{{ old('description', $project->desc) }}</textarea>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-12">
                            <label class="form-label">Project Image</label>
                            @if($project->image)
                                <div class="mb-2">
                                     <img src="{{ asset('storage/public/images/'.$project->image) }}" class="img-fluid rounded" alt="project image">
                                </div>
                            @endif
                            <input type="file" name="image" class="form-control">
                            <div class="form-text">Upload a new image to replace existing one.</div>
                        </div>
                    </div>

                    <div class="d-grid d-md-flex gap-2">
                        <button class="btn btn-primary">Update Project</button>
                        <a href="{{ route('projects.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script>
    $(document).ready(function() {
        $('.select2').select2();
    });
</script>

@endsection
