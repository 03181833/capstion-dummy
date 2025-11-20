{{-- @extends('layouts.app')

@section('title', 'Edit Floor')

@section('content')
<div class="container-fluid mt-2">
    <div class="row justify-content-center">
        <div class="col-12 col-md-8">
            <div class="card p-4 shadow-sm">
                <form id="floorEditForm" action="{{ route('floor.update', $floor->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <!-- First Row: Project, Floor Name, Gross Area -->
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Project</label>
                            <select name="project_id" class="form-select" required>
                                <option value="">Select Project</option>
                                @foreach($projects as $project)
                                    <option value="{{ $project->id }}" {{ $floor->project_id == $project->id ? 'selected' : '' }}>{{ $project->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Floor Name</label>
                            <input type="text" name="name" class="form-control" value="{{ $floor->name }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Gross Area</label>
                            <input type="number" name="gross_area" class="form-control" value="{{ $floor->gross_area }}" required>
                        </div>
                    </div>

                    <!-- Second Row: Net Area, Status, Type -->
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Net Area</label>
                            <input type="number" name="net_area" class="form-control" value="{{ $floor->net_area }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select" required>
                                <option value="pending" {{ $floor->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="inprogress" {{ $floor->status == 'inprogress' ? 'selected' : '' }}>In Progress</option>
                                <option value="complete" {{ $floor->status == 'complete' ? 'selected' : '' }}>Complete</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Type</label>
                            <select name="type[]" class="form-select select2" multiple required>
                                @foreach(['office','shop','apartment'] as $type)
                                    <option value="{{ $type }}" {{ in_array($type,json_decode($floor->type)) ? 'selected' : '' }}>{{ ucfirst($type) }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="row mb-3">
                        <div class="col-12">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="3">{{ $floor->description }}</textarea>
                        </div>
                    </div>

                    <!-- Image -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <label class="form-label">Floor Image</label>
                            <input type="file" name="image" class="form-control">
                            @if($floor->image)
                                <img src="{{ asset('storage/'.$floor->image) }}" width="100" class="mt-2">
                            @endif
                        </div>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg">Update Floor</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function(){
    $('.select2').select2({ placeholder: "Select Type(s)", allowClear:true, width:'100%' });

    $('#floorEditForm').submit(function(e){
        e.preventDefault();
        let formData = new FormData(this);

        $.ajax({
            url: "{{ route('floor.update', $floor->id) }}",
            type: "POST",
            data: formData,
            contentType: false,
            processData: false,
            success: function(response){
                alert(response.success);
                window.location.href = "{{ route('floor.index') }}";
            },
            error: function(err){
                console.log(err);
                alert('Error updating floor');
            }
        });
    });
});
</script>
@endsection --}}
