@extends('layouts.app')

@section('title', 'Floor List')

@section('content')
<div class="container-fluid mt-2">

    <div class="row mb-3">
        <div class="col-12 text-end">
            <button class="btn btn-primary" id="addFloorBtn">Add Floor</button>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered" id="floorTable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Project</th>
                    <th>Name</th>
                    <th>Gross Area</th>
                    <th>Net Area</th>
                    <th>Status</th>
                    <th>Type</th>
                    <th>Image</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="floorModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form id="floorForm" enctype="multipart/form-data">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title" id="floorModalTitle">Add Floor</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">

            <input type="hidden" name="floor_id" id="floor_id">

            <div class="row mb-3">
                <div class="col-md-4">
                    <label>Project</label>
                    <select name="project_id" class="form-select" id="project_id" required>
                        <option value="">Select Project</option>
                        @foreach($projects as $project)
                            <option value="{{ $project->id }}">{{ $project->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label>Floor Name</label>
                    <input type="text" name="name" id="name" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label>Gross Area</label>
                    <input type="number" name="gross_area" id="gross_area" class="form-control" required>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-4">
                    <label>Net Area</label>
                    <input type="number" name="net_area" id="net_area" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label>Status</label>
                    <select name="status" id="status" class="form-select" required>
                        <option value="pending">Pending</option>
                        <option value="inprogress">In Progress</option>
                        <option value="complete">Complete</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label>Type</label>
                    <select name="type[]" id="type" class="form-select select2" multiple required>
                        <option value="office">Office</option>
                        <option value="shop">Shop</option>
                        <option value="apartment">Apartment</option>
                    </select>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-12">
                    <label>Description</label>
                    <textarea name="description" id="description" class="form-control" rows="3"></textarea>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-12">
                    <label>Floor Image</label>
                    <input type="file" name="image" id="image" class="form-control">
                    <img id="previewImage" width="100" class="mt-2" style="display:none;">
                </div>
            </div>

        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary" id="saveFloorBtn">Save Floor</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
$(document).ready(function(){
    $('.select2').select2({ placeholder: "Select Type(s)", allowClear: true, width: '100%' });

    // Load floor list
    function loadFloor(){
        $.ajax({
            url: "{{ route('floors.index') }}",
            type: "GET",
            dataType: "json",
            headers: { 'X-Requested-With':'XMLHttpRequest' },
            success: function(data){
                let tbody = '';
                data.forEach(function(floor){
                    tbody += `<tr>
                        <td>${floor.id}</td>
                        <td>${floor.project_name}</td>
                        <td>${floor.name}</td>
                        <td>${floor.gross_area}</td>
                        <td>${floor.net_area}</td>
                        <td>${floor.status}</td>
                        <td>${floor.type.join(', ')}</td>
                        <td>${floor.image ? `<img src="/storage/${floor.image}" width="50">` : ''}</td>
                        <td>
                            <button class="btn btn-sm btn-info editFloor" data-id="${floor.id}">Edit</button>
                            <button class="btn btn-sm btn-danger deleteFloor" data-id="${floor.id}">Delete</button>
                        </td>
                    </tr>`;
                });
                $('#floorTable tbody').html(tbody);
            }
        });
    }

    loadFloor();

    // Open modal for Add
    $('#addFloorBtn').click(function(){
        $('#floorForm')[0].reset();
        $('#floor_id').val('');
        $('#previewImage').hide();
        $('#floorModalTitle').text('Add Floor');
        $('.select2').val(null).trigger('change');
        $('#floorModal').modal('show');
    });

    // Save Floor (Add/Edit)
    $('#floorForm').submit(function(e){
        e.preventDefault();
        let floor_id = $('#floor_id').val();
        let url = floor_id ? `/floor/${floor_id}` : "{{ route('floors.store') }}";
        let type = floor_id ? 'POST' : 'POST'; // Laravel PUT will be set via _method
        let formData = new FormData(this);
        if(floor_id) formData.append('_method','PUT');

        $.ajax({
            url: url,
            type: 'POST',
            data: formData,
            contentType:false,
            processData:false,
            success: function(res){
                alert(res.success);
                $('#floorModal').modal('hide');
                loadFloor();
            },
            error: function(err){
                console.log(err);
                alert('Error saving floor');
            }
        });
    });

    // Edit Floor
    $(document).on('click','.editFloor', function(){
        let id = $(this).data('id');
        $.get(`/floor/${id}/edit`, function(data){
            $('#floorModalTitle').text('Edit Floor');
            $('#floor_id').val(data.floor.id);
            $('#project_id').val(data.floor.project_id);
            $('#name').val(data.floor.name);
            $('#gross_area').val(data.floor.gross_area);
            $('#net_area').val(data.floor.net_area);
            $('#status').val(data.floor.status);
            $('#description').val(data.floor.description);
            $('#type').val(data.floor.type).trigger('change');
            if(data.floor.image){
                $('#previewImage').attr('src','/storage/'+data.floor.image).show();
            }else{
                $('#previewImage').hide();
            }
            $('#floorModal').modal('show');
        });
    });

    // Delete Floor
    $(document).on('click','.deleteFloor', function(){
        let id = $(this).data('id');
        if(confirm('Are you sure?')){
            $.ajax({
                url:`/floor/${id}`,
                type:'DELETE',
                data:{_token:'{{ csrf_token() }}'},
                success:function(res){
                    alert(res.success);
                    loadFloor();
                }
            });
        }
    });

});
</script>
@endsection
