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
                <li class="breadcrumb-item"><a href="#">Admission</a></li>
                <li class="breadcrumb-item"><a href="javascript: void(0)">Flow</a></li>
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
              <h5>Alur</h5>
                <div class="card-header-right">
                    <a href="#" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addModal">
                        Add Flow
                    </a>
                </div>
                <div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="addModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                      <div class="modal-content">
                        <div class="modal-header">
                          <h5 class="modal-title" id="addModalLabel">Add Flow</h5>
                          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                          <form class="mt-3">
                          @csrf
                        <div class="mb-3">
                            <label for="stepNumber" class="form-label">Step Number</label>
                            <input type="text" class="form-control" id="stepNumber" name="step_number" required>
                        </div>
                        <div class="mb-3">
                            <label for="title" class="form-label">Title</label>
                            <input type="text" class="form-control" id="title" name="title" required>
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <input type="text" class="form-control" id="description" name="description" required>
                        </div>
                        <div class="mb-3">
                            <label for="image" class="form-label">Image</label>
                            <input type="text" class="form-control" id="image" name="image" required>
                        </div>
                          <button type="button" class="btn btn-primary" onclick="addflow()">Add</button>
                          </form>
                        </div>
                      </div>
                    </div>
                </div>
                <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                      <div class="modal-content">
                        <div class="modal-header">
                          <h5 class="modal-title" id="editModalLabel">Edit Flow</h5>
                          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                          <form class="mt-3">
                          @csrf
                        <input type="hidden" id="branchId" name="branch_id">
                        <div class="mb-3">
                            <label for="stepNumberedit" class="form-label">Step Number</label>
                            <input type="text" class="form-control" id="stepNumberedit" name="step_number" required>
                        </div>
                        <div class="mb-3">
                            <label for="titleedit" class="form-label">Title</label>
                            <input type="text" class="form-control" id="titleedit" name="title" required>
                        </div>
                        <div class="mb-3">
                            <label for="descriptionedit" class="form-label">Description</label>
                            <input type="text" class="form-control" id="descriptionedit" name="description" required>
                        </div>
                        <div class="mb-3">
                            <label for="imageedit" class="form-label">Image</label>
                            <input type="text" class="form-control" id="imageedit" name="image" required>
                        </div>
                          <button type="button" class="btn btn-primary" onclick="saveflow()">Update</button>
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
    fetch("{{ route('admission.data') }}")
    .then(response => response.json())
    .then(json => {
        const data = {
            headings: ['Step Number', 'Title', 'Description', 'Actions'],
            data: json.data.map(item => [
                item.step_number,
                item.title,
                item.description,
                `
                <div class="d-flex gap-1">
                    <button class="btn btn-sm btn-warning" onclick="editBranch(${item.id})">
                        <i class="ti ti-edit"></i>
                    </button>
                    <button class="btn btn-sm btn-danger" onclick="deleteBranch(${item.id})">
                        <i class="fas fa-eraser"></i>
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

    function addbranch() {
        const branchName = document.getElementById('branchName').value;
        const branchNPSN = document.getElementById('branchNPSN').value;
        const subject = document.getElementById('subject').value;
        const branchAddress = document.getElementById('branchAddress').value;
        const branchPhone = document.getElementById('branchPhone').value;
        const mapLocation = document.getElementById('mapLocation').value;

        console.log(branchName, branchNPSN, subject, branchAddress, branchPhone, mapLocation);
    
        $.ajax({
        url: '{{ route('branch.store') }}',
        type: 'POST',
        data: {
            _token: '{{ csrf_token() }}',
            name: branchName,
            npsn: branchNPSN,
            subject: subject,
            address: branchAddress,
            phone: branchPhone,
            map_location: mapLocation
        },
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
            alert('An error occurred while adding the branch.');
        }
        });
    }

    function editBranch(id) {
        $.ajax({
            url: `{{ route('branch.edit', '') }}/${id}`,
            type: 'GET',
            success: function(response) {
                if (response.code == 01) {
                    $('#editModal').modal('show');
                    document.getElementById('branchId').value = response.data.id;
                    document.getElementById('branchNameedit').value = response.data.title;
                    document.getElementById('branchNPSNedit').value = response.data.npsn;
                    document.getElementById('subjectedit').value = response.data.subject;
                    document.getElementById('branchAddressedit').value = response.data.address;
                    document.getElementById('branchPhoneedit').value = response.data.contact;
                    document.getElementById('mapLocationedit').value = response.data.maplocation;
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
                alert('An error occurred while fetching the branch data.');
            }
        })
    }

    function savebranch() {
        const id = document.getElementById('branchId').value;
        const branchName = document.getElementById('branchNameedit').value;
        const branchNPSN = document.getElementById('branchNPSNedit').value;
        const subject = document.getElementById('subjectedit').value;
        const branchAddress = document.getElementById('branchAddressedit').value;
        const branchPhone = document.getElementById('branchPhoneedit').value;
        const mapLocation = document.getElementById('mapLocationedit').value;

        console.log(branchName, branchNPSN, subject, branchAddress, branchPhone, mapLocation);
    
        $.ajax({
            url: '{{ route('branch.update', '') }}/' + id,
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                name: branchName,
                npsn: branchNPSN,
                subject: subject,
                address: branchAddress,
                phone: branchPhone,
                map_location: mapLocation
            },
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
                alert('An error occurred while updating the branch.');
            }
        });
    }

    function deleteBranch(id) {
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
                url: `{{ route('branch.delete', '') }}/${id}`,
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