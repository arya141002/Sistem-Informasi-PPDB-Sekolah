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
                <li class="breadcrumb-item"><a href="#">User</a></li>
                <li class="breadcrumb-item"><a href="javascript: void(0)">Role</a></li>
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
              <h5>Role</h5>
                <div class="card-header-right">
                    <a href="#" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addModal">
                        Add Role
                    </a>
                </div>
                <div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="addModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                      <div class="modal-content">
                        <div class="modal-header">
                          <h5 class="modal-title" id="addModalLabel">Add Role</h5>
                          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                          <form class="mt-3">
                          @csrf
                          <div class="mb-3">
                            <label for="roleName" class="form-label">Role Name</label>
                            <input type="text" class="form-control" id="roleName" name="role_name" required>
                          </div>
                            <div class="mb-3">
                                <label for="roleDescription" class="form-label">Decription Role</label>
                                <input type="text" class="form-control" id="roleDescription" name="role_description" required>
                            </div>
                          <button type="button" class="btn btn-primary" onclick="addrole()">Add</button>
                          </form>
                        </div>
                      </div>
                    </div>
                </div>
                <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                      <div class="modal-content">
                        <div class="modal-header">
                          <h5 class="modal-title" id="editModalLabel">Update role</h5>
                          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                          <form class="mt-3">
                          @csrf
                          <input type="hidden" id="roleId" name="role_id">
                          <div class="mb-3">
                            <label for="rolename" class="form-label">Role Name</label>
                            <input type="text" class="form-control" id="rolenameedit" name="rolename" required>
                          </div>
                            <div class="mb-3">
                                <label for="roleDescription" class="form-label">Role Description</label>
                                <input type="text" class="form-control" id="roledescriptionedit" name="roleDescription" required>
                            </div>
                          <button type="button" class="btn btn-primary" onclick="saverole()">Update</button>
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
    fetch("{{ route('role.data') }}")
    .then(response => response.json())
    .then(json => {
        const data = {
            headings: ['Name', 'Description', 'Action'],
            data: json.data.map(item => [
                item.name, 
                item.description,
                `
                <div class="d-flex gap-1">
                    <button class="btn btn-sm btn-warning" onclick="editrole(${item.id})">
                        <i class="ti ti-edit"></i>
                    </button>
                    <button class="btn btn-sm btn-danger" onclick="deleterole(${item.id})">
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

    function addrole() {
        const roleName = document.getElementById('roleName').value;
        const roleDescription = document.getElementById('roleDescription').value;
    
        $.ajax({
        url: '{{ route('role.store') }}',
        type: 'POST',
        data: {
            _token: '{{ csrf_token() }}',
            name: roleName,
            description: roleDescription
        },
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
            alert('An error occurred while adding the branch.');
        }
        });
    }

    function editrole(id) {
        $.ajax({
            url: '{{ route('role.edit', '') }}/' + id,
            type: 'GET',
            success: function(response) {
                if (response.code == 01) {
                    document.getElementById('roleId').value = response.data.id;
                    document.getElementById('rolenameedit').value = response.data.name;
                    document.getElementById('roledescriptionedit').value = response.data.description;
                    $('#editModal').modal('show');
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
        });
    }

    function saverole() {
        const roleId = document.getElementById('roleId').value;
        const roleName = document.getElementById('rolenameedit').value;
        const roleDescription = document.getElementById('roledescriptionedit').value;
    
        $.ajax({
            url: '{{ route('role.update', '') }}/' + roleId,
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                name: roleName,
                description: roleDescription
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

    function deleterole(id) {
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
                    url: '{{ route('role.delete', '') }}/' + id,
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
                                window.dt.refresh();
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
                        alert('An error occurred while deleting the branch.');
                    }
                });
            }
        });
    }
</script>
@endsection