@extends('layout')

@section('content')
<section class="pc-container">
    <div class="pc-content">
      <!-- [ breadcrumb ] start -->
      <div class="page-header">
        <div class="page-block">
          <div class="row align-items-center">
            <div class="col-md-12">
              <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Campus</a></li>
                <li class="breadcrumb-item"><a href="javascript: void(0)">Brochure</a></li>
              </ul>
            </div>
          </div>
        </div>
      </div>
      <!-- [ breadcrumb ] end -->

      <!-- [ Main Content ] start -->
      <div class="row">
        <!-- [ basic-table ] start -->
        <div class="col-xl-12">
          <div class="card">
            <div class="card-header">
              <h5>Brochure</h5>
                <div class="card-header-right">
                    <a href="#" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addModal">
                        Add Brochure
                    </a>
                </div>
                <div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="addModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                      <div class="modal-content">
                        <div class="modal-header">
                          <h5 class="modal-title" id="addModalLabel">Add Brochure</h5>
                          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                          <form class="mt-3">
                          @csrf
                          <div class="mb-3">
                            <label for="branchName" class="form-label">Title</label>
                            <input type="text" class="form-control" id="title" name="title" required>
                          </div>
                            <div class="mb-3">
                                <label for="brochuredescription" class="form-label">Description</label>
                                <input type="text" class="form-control" id="brochuredescription" name="brochure_description" required>
                            </div>
                            <div class="mb-3">
                                <label for="brochureimage" class="form-label">Image</label>
                                <input type="file" class="form-control" id="brochureimage" name="brochure_image" required>
                            </div>
                            <div class="mb-3">
                                <label for="brochuretype" class="form-label">Type</label>
                                <select class="form-select" id="brochuretype" name="brochure_type" required>
                                    <option value="">Select Type</option>
                                    <option value="admission">Admission</option>
                                    <option value="fee">Fees</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="brochurebranch" class="form-label">Branch</label>
                                <select class="form-select" id="brochurebranch" name="branch_id" required>
                                    <option value="">Select Branch</option>
                                    @foreach($branches as $branch)
                                        <option value="{{ $branch->id }}">{{ $branch->title }}</option>
                                    @endforeach
                                </select>
                            </div>
                          <button type="button" class="btn btn-primary" onclick="addbrochure()">Add</button>
                          </form>
                        </div>
                      </div>
                    </div>
                </div>
                <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                      <div class="modal-content">
                        <div class="modal-header">
                          <h5 class="modal-title" id="editModalLabel">Add Brochure</h5>
                          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form class="mt-3">
                            @csrf
                            <input type="hidden" id="brochureId" name="brochure_id">
                            <div class="mb-3">
                                <label for="brochure" class="form-label">Title</label>
                                <input type="text" class="form-control" id="brochureedit" name="brochure_title" required>
                            </div>
                            <div class="mb-3">
                                <label for="brochuredescription" class="form-label">Description</label>
                                <input type="text" class="form-control" id="brochureDescriptionedit" name="brochure_description" required>
                            </div>
                            <div class="mb-3">
                                <label for="brochureimage" class="form-label">File</label>
                                <input type="file" class="form-control" id="brochurefileedit" name="brochure_file" required>
                            </div>
                            <div class="mb-3">
                                <label for="brochuretype" class="form-label">Type</label>
                                <select class="form-select" id="brochureTypeedit" name="brochure_type" required>
                                    <option value="">Select Type</option>
                                    <option value="admission">Admission</option>
                                    <option value="fee">Fees</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="brochurebranch" class="form-label">Branch</label>
                                <select class="form-select" id="brochureBranchedit" name="branch_id" required>
                                    <option value="">Select Branch</option>
                                    @foreach($branches as $branch)
                                        <option value="{{ $branch->id }}">{{ $branch->title }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <button type="button" class="btn btn-primary" onclick="savebrochure()">Update</button>
                            </form>
                        </div>
                      </div>
                    </div>
                </div>
            </div>
            <div class="card-body table-border-style">
              <div class="table-responsive" id="pc-dt-filter"> </div>
            </div>
          </div>
        </div>
        <!-- [ basic-table ] end -->
      </div>
      
      <!-- [ Main Content ] end -->
    </div>
</section>
<script src="{{ asset('assets/js/plugins/simple-datatables.js')}}"></script>
<script>
    const dtt = document.createElement('table');
    dtt.classList.add('table');
    document.querySelector('#pc-dt-filter').appendChild(dtt);

    // Ambil data dari route Laravel
    fetch("{{ route('brochure.data') }}")
    .then(response => response.json())
    .then(json => {
        const data = {
            headings: ['Brochure', 'Title', 'Description', 'Branch', 'Create By', 'Actions'],
            data: json.data.map(item => [
                item.file_path ? `<a href="{{ asset('${item.file_path}') }}" target="_blank" class="btn btn-sm btn-info">View File</a>` : 'No File',
                item.title, 
                item.description, 
                item.branch.title, 
                item.user.name, 
                `
                <div class="d-flex gap-1">
                    <button class="btn btn-sm btn-warning" onclick="editBrochure(${item.id})">
                        <i class="ti ti-edit"></i>
                    </button>
                    <button class="btn btn-sm btn-danger" onclick="deleteBrochure(${item.id})">
                        <i class="ti ti-trash"></i>
                    </button>
                </div>
                `
            ])
        };

        window.dt = new simpleDatatables.DataTable(dtt, {
            data: data
        });
    })
    .catch(error => {
        console.error('Error loading data:', error);
    });

    function addbrochure() {
        const title = document.getElementById('title').value;
        const brochureDescription = document.getElementById('brochuredescription').value;
        const brochureImage = document.getElementById('brochureimage').files[0];
        const brochureType = document.getElementById('brochuretype').value;
        const brochureBranch = document.getElementById('brochurebranch').value;

        const formData = new FormData();
        formData.append('title', title);
        formData.append('description', brochureDescription);
        formData.append('file', brochureImage);
        formData.append('type', brochureType);
        formData.append('branch_id', brochureBranch);

        $.ajax({
            url: '{{ route('brochure.store') }}',
            type: 'POST',
            data: formData,
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.code == 01) {
                    $('#addModal').modal('hide');
                    Swal.fire({
                        icon: response.status,
                        title: response.status,
                        text: response.message,
                    }).then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire({
                        icon: response.status,
                        title: response.status,
                        text: response.message,
                    });
                }
            },
            error: function(xhr, status, error) {
                console.error(error);
                alert('An error occurred while adding the brochure.');
            }
        });
    }

    function editBrochure(id) {
        $.ajax({
            url: '{{ route('brochure.edit', '') }}/' + id,
            type: 'GET',
            success: function(response) {
                if (response.code == 01) {
                    const brochure = response.data;
                    document.getElementById('brochureId').value = brochure.id;
                    document.getElementById('brochureedit').value = brochure.title;
                    if (brochure.file_path) {
                        const fileLabel = document.createElement('p');
                        fileLabel.textContent = `Current File: ${brochure.file_path}`;
                        document.getElementById('brochurefileedit').insertAdjacentElement('beforebegin', fileLabel);
                    }
                    document.getElementById('brochureDescriptionedit').value = brochure.description;
                    document.getElementById('brochureTypeedit').value = brochure.type;
                    document.getElementById('brochureBranchedit').value = brochure.branch_id;
                    $('#editModal').modal('show');
                } else {
                    Swal.fire({
                        icon: response.status,
                        title: response.status,
                        text: response.message,
                    });
                }
            },
        });
    }

    function savebrochure() {
        const id = document.getElementById('brochureId').value;
        const title = document.getElementById('brochureedit').value;
        const brochureDescription = document.getElementById('brochureDescriptionedit').value;
        const brochureFile = document.getElementById('brochurefileedit').files[0];
        const brochureType = document.getElementById('brochureTypeedit').value;
        const brochureBranch = document.getElementById('brochureBranchedit').value;

        const formData = new FormData();
        formData.append('title', title);
        formData.append('description', brochureDescription);
        formData.append('file', brochureFile);
        formData.append('type', brochureType);
        formData.append('branch_id', brochureBranch);

        $.ajax({
            url: '{{ route('brochure.update', '') }}/' + id,
            type: 'POST',
            data: formData,
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.code == 01) {
                    $('#editModal').modal('hide');
                    Swal.fire({
                        icon: response.status,
                        title: response.status,
                        text: response.message,
                    }).then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire({
                        icon: response.status,
                        title: response.status,
                        text: response.message,
                    });
                }
            },
            error: function(xhr, status, error) {
                console.error(error);
                alert('An error occurred while updating the brochure.');
            }
        });
    }

    function deleteBrochure(id) {
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
            $.ajax({
                url: `{{ route('brochure.delete', '') }}/${id}`,
                type: 'POST',
                data: {
                _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                if (response.code == 01) {
                    Swal.fire({
                    icon: response.status,
                    title: response.status,
                    text: response.message,
                    }).then(() => {
                    location.reload();
                    });
                } else {
                    Swal.fire({
                    icon: response.status,
                    title: response.status,
                    text: response.message,
                    });
                }
                },
                error: function(xhr, status, error) {
                console.error(error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'An error occurred while deleting the branch.',
                });
                }
            });
            }
        });
    }
</script>
@endsection