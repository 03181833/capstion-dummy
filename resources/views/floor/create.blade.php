@extends('layouts.app')
@section('title','Add Floor')
@section('content')
<div class="container-fluid mt-2">
    <div class="row justify-content-center">
        <div class="col-12 col-md-8">
            <div class="card p-4 shadow-sm">
                <form id="floorForm" action="{{ route('floors.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <!-- Your three inputs in row: Project, Floor Name, Gross Area -->
                    <!-- Your second row: Net Area, Status, Type -->
                    <!-- Description and Image rows -->
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg">Add Floor</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
$('#floorForm').submit(function(e){
    e.preventDefault();
    let formData = new FormData(this);
    $.ajax({
        url: "{{ route('floors.store') }}",
        type: "POST",
        data: formData,
        contentType:false,
        processData:false,
        success: function(res){
            alert(res.success);
            window.location.href = "{{ route('floors.index') }}";
        },
        error: function(err){ console.log(err); alert('Error!'); }
    });
});
</script>
@endsection
