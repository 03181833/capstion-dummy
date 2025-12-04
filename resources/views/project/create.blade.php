 @extends('layouts.app')

@section('title', 'Add Project')

@section('content')
<div class="container-fluid mt-2">
    @session('success')
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endsession
    @session('error')
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endsession
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="card shadow-sm p-4">

                <form action="{{ route('projects.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
   
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="name" class="form-label">Project Name</label>
                            <input type="text" name="name" class="form-control" id="name" required>
                            @error('name')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4">
                            <label for="gross_area" class="form-label">Gross Area</label>
                            <input type="number" name="gross_area" class="form-control" id="gross_area">
                            @error('gross_area')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4">
                            <label for="net_area" class="form-label">Net Area</label>
                            <input type="number" name="net_area" class="form-control" id="net_area">
                            @error('net_area')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="lat" class="form-label">Latitude</label>
                            <input type="text" name="lat" class="form-control" id="lat">
                            @error('lat')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4">
                            <label for="lng" class="form-label">Longitude</label>
                            <input type="text" name="lng" class="form-control" id="lng">
                            @error('lng')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4">
                            <label for="type" class="form-label">Type</label>
                            <select name="type[]" class="form-select select2" multiple="multiple" required>
                                <option value="residential">Residential</option>
                                <option value="commercial">Commercial</option>
                                <option value="offices">Offices</option>
                                <option value="shops">Shops</option>
                            </select>
                            @error('type')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>

                    <div class="row mb-3">
                        <div class="col-12">
                            <label for="description" class="form-label">Project Description</label>
                            <textarea name="description" class="form-control" id="description" rows="4"></textarea>
                            @error('description')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

             
                    <div class="row mb-4">
                        <div class="col-12">
                            <label for="image" class="form-label">Project Image</label>
                            <input type="file" name="image" class="form-control" id="image">
                            @error('image')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg">Add Project</button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
<script>
$(document).ready(function() {
    $('.select2').select2({
        placeholder: "Select Type(s)",
        allowClear: true,
        width: '100%' // ensures it fits bootstrap form width
    });
});
</script>

@endsection
 