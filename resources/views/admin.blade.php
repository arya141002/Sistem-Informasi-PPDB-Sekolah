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
                <li class="breadcrumb-item"><a href="javascript: void(0)">Admin</a></li>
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
              <h5>Admin</h5>
                <div class="card-header-right">
                    <a href="#" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addModal">
                        Add Admin
                    </a>
                </div>
                <div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="addModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                      <div class="modal-content">
                        <div class="modal-header">
                          <h5 class="modal-title" id="addModalLabel">Add Admin</h5>
                          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                          <form class="mt-3">
                          @csrf
                          <div class="mb-3">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                          </div>
                            <div class="mb-3">
                                <label for="Email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="Email" name="email" required>
                            </div>
                            <div class="mb-3">
                                <label for="Password" class="form-label">Password</label>
                                <input type="password" class="form-control" id="Password" name="password" required>
                            </div>
                            <div class="mb-3">
                                <label for="Password" class="form-label">Confirm Password</label>
                                <input type="password" class="form-control" id="Password" name="password_confirmation" required>
                            </div>
                            <div class="mb-3">
                                <label for="Phone" class="form-label">Phone</label>
                                <input type="text" class="form-control" id="Phone" name="phone" required>
                            </div>
                            <div class="mb-3">
                                <label for="role" class="form-label">Role</label>
                                <select class="form-select" id="role" name="role" required>
                                    <option value="">Select Role</option>
                                    @foreach($roles as $role)
                                        <option value="{{ $role->id }}">{{ $role->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="branch" class="form-label">Branch</label>
                                <select class="form-select" id="branch" name="branch" required>
                                    <option value="">Select Branch</option>
                                    @foreach($branches as $branch)
                                        <option value="{{ $branch->id }}">{{ $branch->title }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="address" class="form-label">Address</label>
                                <input type="text" class="form-control" id="address" name="address" required>
                            </div>
                          <button type="button" class="btn btn-primary" onclick="addadmin()">Add</button>
                          </form>
                        </div>
                      </div>
                    </div>
                </div>
                <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                      <div class="modal-content">
                        <div class="modal-header">
                          <h5 class="modal-title" id="editModalLabel">Update Admin</h5>
                          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                          <form class="mt-3">
                          @csrf
                            <input type="hidden" id="adminId" name="adminId">
                            <div class="mb-3">
                                <label for="name" class="form-label">Name</label>
                                <input type="text" class="form-control" id="adminName" name="adminName" required>
                            </div>
                            <div class="mb-3">
                                <label for="Email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="adminEmail" name="adminEmail" required>
                            </div>
                            <div class="mb-3">
                                <label for="Phone" class="form-label">Phone</label>
                                <input type="text" class="form-control" id="adminPhone" name="adminPhone" required>
                            </div>
                            <div class="mb-3">
                                <label for="role" class="form-label">Role</label>
                                <select class="form-select" id="adminRole" name="adminRole" required>
                                    <option value="">Select Role</option>
                                    @foreach($roles as $role)
                                        <option value="{{ $role->id }}">{{ $role->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="branch" class="form-label">Branch</label>
                                <select class="form-select" id="adminBranch" name="adminBranch" required>
                                    <option value="">Select Branch</option>
                                    @foreach($branches as $branch)
                                        <option value="{{ $branch->id }}">{{ $branch->title }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="address" class="form-label">Address</label>
                                <input type="text" class="form-control" id="adminAddress" name="adminAddress" required>
                            </div>
                          <button type="button" class="btn btn-primary" onclick="saveadmin()">Update</button>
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
    fetch("{{ route('admin.data') }}")
    .then(response => response.json())
    .then(json => {
        const data = {
            headings: ['Name', 'Branch', 'Role', 'Email', 'Phone', 'Action'],
            data: json.data.map(item => [
                item.name, 
                item.branch.title,
                item.role.name,
                item.email,
                item.phone,
                `
                <div class="d-flex gap-1">
                    <button class="btn btn-sm btn-warning" onclick="editadmin(${item.id})">
                        <i class="ti ti-edit"></i>
                    </button>
                    <button class="btn btn-sm btn-danger" onclick="deleteadmin(${item.id})">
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

    function addadmin() {
        const name = document.getElementById('name').value;
        const email = document.getElementById('Email').value;
        const password = document.getElementById('Password').value;
        const password_confirmation = document.getElementById('Password').value;
        const phone = document.getElementById('Phone').value;
        const role = document.getElementById('role').value;
        const branch = document.getElementById('branch').value;
        const address = document.getElementById('address').value;
        console.log(name, email, password, password_confirmation, phone, role, branch, address);

        $.ajax({
            url: '{{ route('admin.store') }}',
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                name: name,
                email: email,
                password: password,
                password_confirmation: password_confirmation,
                phone: phone,
                role: role,
                branch: branch,
                address: address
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
                alert('An error occurred while adding the admin.');
            }
        });
    }

    function editadmin(id) {
        $.ajax({
            url: '{{ route('admin.edit', '') }}/' + id,
            type: 'GET',
            success: function(response) {
                if (response.code == 01) {
                    const admin = response.data;
                    document.getElementById('adminId').value = admin.id;
                    document.getElementById('adminName').value = admin.name;
                    document.getElementById('adminEmail').value = admin.email;
                    document.getElementById('adminPhone').value = admin.phone;
                    document.getElementById('adminRole').value = admin.role_id;
                    document.getElementById('adminBranch').value = admin.branch_id;
                    document.getElementById('adminAddress').value = admin.address;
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
                alert('An error occurred while fetching the admin data.');
            }
        });
    }

    function saveadmin() {
        const id = document.getElementById('adminId').value;
        const name = document.getElementById('adminName').value;
        const email = document.getElementById('adminEmail').value;
        const phone = document.getElementById('adminPhone').value;
        const role = document.getElementById('adminRole').value;
        const branch = document.getElementById('adminBranch').value;
        const address = document.getElementById('adminAddress').value;

        $.ajax({
            url: '{{ route('admin.update', '') }}/' + id,
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                name: name,
                email: email,
                phone: phone,
                role: role,
                branch: branch,
                address: address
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
                alert('An error occurred while updating the admin.');
            }
        });
    }

    function deleteadmin(id) {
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
                    url: '{{ route('admin.delete', '') }}/' + id,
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
                        alert('An error occurred while deleting the admin.');
                    }
                });
            }
        });
    }
</script>
@endsection