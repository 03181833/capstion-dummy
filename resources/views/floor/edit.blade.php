@extends('layouts.app')

@section('title', 'Edit Floor')

@section('content')
<div class="container-fluid mt-2">

    <div class="card shadow-sm p-4">

        <form id="floor-edit-form"
        {{-- action="{{ route('floors.update', $floor->id) }}" 
        method="POST" --}}
         enctype="multipart/form-data">
            @csrf

            <div class="row mb-3">
                <div class="col-md-4">
                    <label>Project</label>
                    <select name="project_id" class="form-select">
                        @foreach($projects as $project)
                            <option value="{{ $project->id }}"
                                {{ $project->id == $floor->project_id ? 'selected' : '' }}>
                                {{ $project->name }}
                            </option>
                        @endforeach
                    </select> 
                </div>

                <div class="col-md-4">
                    <label>Name</label>
                    <input type="text" name="name" class="form-control"
                           value="{{ old('name', $floor->name) }}">
                </div>

                <div class="col-md-4">
                    <label>Status</label>
                    <select name="status" class="form-select">
                        <option value="pending"     {{ $floor->status=='pending' ? 'selected':'' }}>Pending</option>
                        <option value="inprogress"  {{ $floor->status=='inprogress' ? 'selected':'' }}>In Progress</option>
                        <option value="complete"    {{ $floor->status=='complete' ? 'selected':'' }}>Complete</option>
                    </select>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-4">
                    <label>Gross Area</label>
                    <input type="number" name="gross_area" class="form-control"
                           value="{{ old('gross_area', $floor->gross_area) }}">
                </div>

                <div class="col-md-4">
                    <label>Net Area</label>
                    <input type="number" name="net_area" class="form-control"
                           value="{{ old('net_area', $floor->net_area) }}">
                </div>

                <div class="col-md-4">
                    <label>Type</label>
                    <select name="type" class="form-select">
                        <option value="office"    {{ $floor->type=='office' ? 'selected':'' }}>Office</option>
                        <option value="shop"      {{ $floor->type=='shop' ? 'selected':'' }}>Shop</option>
                        <option value="apartment" {{ $floor->type=='apartment' ? 'selected':'' }}>Apartment</option>
                    </select>
                </div>
            </div>

            <div class="mb-3">
                <label>Description</label>
                <textarea class="form-control" name="description" rows="4">
                    {{ old('description', $floor->description) }}
                </textarea>
            </div>

            <div class="mb-3">
                <label>Floor Image</label><br>
                @if($floor->image)
                    <img src="{{ asset('storage/public/images/'.$floor->image) }}"
                         class="img-fluid rounded mb-2" style="width:150px">
                @endif
                <input type="file" name="image" class="form-control mt-2">
            </div>

            <div class="d-flex gap-2">
                <button class="btn btn-primary">Update Floor</button>
                <a href="{{ route('floors.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>

        </form>

    </div>

</div>
<script>
    $('#floor-edit-form').on('submit', function(e) {
        e.preventDefault();

        let formData = new FormData(this);

        $.ajax({
            url: "{{ route('floors.update', $floor->id) }}",
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                alert('Floor updated successfully!');
                window.location.href = "{{ route('floors.index') }}";
            },
            error: function(xhr) {
                alert('An error occurred while updating the floor.');
            }
        });
    });
</script>
@endsection
