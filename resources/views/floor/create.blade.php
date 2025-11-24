@extends('layouts.app')

@section('title', 'Add Floor')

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

                <form id="floor-creation-form"
                {{-- action="{{ route('floors.store') }}" 
                method="POST"  --}}
                enctype="multipart/form-data">
                    @csrf

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="project_id" class="form-label">Select Project</label>
                            <select name="project_id" id="project_id" class="form-select select2" required>
                                <option value="">Select Project</option>
                                @foreach($projects as $project)
                                    <option value="{{ $project->id }}">{{ $project->name }}</option>
                                @endforeach
                            </select>
                            @error('project_id')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="name" class="form-label">Floor Name</label>
                            <input type="text" name="name" class="form-control" id="name" required>
                            @error('name')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                       <div class="col-md-4">
                            <label for="type" class="form-label">Type</label>
                            <select name="type" class="form-select" required>
                                <option value="office">Office</option>
                                <option value="shop">Shop</option>
                                <option value="apartment">Apartment</option>
                            </select>
                            @error('type')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="gross_area" class="form-label">Gross Area</label>
                            <input type="number" step="0.01" name="gross_area" class="form-control" required>
                            @error('gross_area')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="net_area" class="form-label">Net Area</label>
                            <input type="number" step="0.01" name="net_area" class="form-control" required>
                            @error('net_area')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="status" class="form-label">Status</label>
                            <select name="status" class="form-select" required>
                                <option value="pending">Pending</option>
                                <option value="inprogress">In Progress</option>
                                <option value="complete">Complete</option>
                            </select>
                            @error('status')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
   

                    <div class="row mb-3">
                        <div class="col-12">
                            <label for="description" class="form-label">Floor Description</label>
                            <textarea name="description" class="form-control" rows="4"></textarea>
                            @error('description')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>


                    <div class="row mb-4">
                        <div class="col-12">
                            <label for="image" class="form-label">Floor Image</label>
                            <input type="file" name="image" class="form-control">
                            @error('image')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg">Add Floor</button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $('.select2').select2({
        placeholder: "Select Project",
        allowClear: true,
        width: '100%' // ensures it fits bootstrap form width
    });
});

$('#floor-creation-form').on('submit', function(e) {
    e.preventDefault();

    var formData = new FormData(this);

    $.ajax({
        url: "{{ route('floors.store') }}",
        type: "POST",
        data: formData,
        processData: false,
        contentType: false,
        success: function(response) {
            alert('Floor added successfully!');
            // window.location.href = "{{ route('floors.index') }}";
        },
        error: function(xhr) {
            var errors = xhr.responseJSON.errors;
            var errorMessages = '';
            $.each(errors, function(key, value) {
                errorMessages += value[0] + '\n';
            });
            alert('Error:\n' + errorMessages);
        }
    });
});
</script>

@endsection
