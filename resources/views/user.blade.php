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
                <li class="breadcrumb-item"><a href="javascript: void(0)">User</a></li>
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
              <h5>User</h5>
                <div class="card-header-right">
                    <a href="#" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addModal">
                        Add User
                    </a>
                </div>
                <div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="addModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                      <div class="modal-content">
                        <div class="modal-header">
                          <h5 class="modal-title" id="addModalLabel">Add User</h5>
                          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                          <form class="mt-3">
                          @csrf
                        <div class="mb-3">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" class="form-control" id="Name" name="Name" required>
                        </div>
                        <div class="mb-3">
                            <label for="rolename" class="form-label">Username</label>
                            <input type="text" class="form-control" id="Username" name="Username" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="Email" name="Email" required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="Password" name="Password" required>
                        </div>
                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label">Confirm Password</label>
                            <input type="password" class="form-control" id="Password_confirmation" name="Password_confirmation" required>
                        </div>
                        <div class="mb-3">
                            <label for="phone" class="form-label">Phone</label>
                            <input type="text" class="form-control" id="Phone" name="Phone" required>
                        </div> 
                        <div class="mb-3">
                            <label for="role" class="form-label">Role</label>
                            <select class="form-select" id="Role" name="Role" required>
                                <option value="" disabled selected>Select Role</option>
                                @foreach ($roles as $role)
                                    <option value="{{ $role->id }}">{{ $role->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="branch" class="form-label">Branch</label>
                            <select class="form-select" id="branch" name="branch" required>
                                <option value="" disabled selected>Select Branch</option>
                                @foreach ($branches as $branch)
                                    <option value="{{ $branch->id }}">{{ $branch->title }}</option>
                                @endforeach
                            </select>
                        </div>
                          <button type="button" class="btn btn-primary" onclick="adduser()">Add</button>
                          </form>
                        </div>
                      </div>
                    </div>
                </div>
                <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                      <div class="modal-content">
                        <div class="modal-header">
                          <h5 class="modal-title" id="editModalLabel">Update User</h5>
                          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                          <form class="mt-3">
                          @csrf
                        <input type="hidden" id="userId" name="userId">
                        <div class="mb-3">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" class="form-control" id="nameedit" name="nameedit" required>
                        </div>
                        <div class="mb-3">
                            <label for="rolename" class="form-label">Username</label>
                            <input type="text" class="form-control" id="usernameedit" name="usernameedit" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="emailedit" name="emailedit" required>
                        </div>
                        <div class="mb-3">
                            <label for="phone" class="form-label">Phone</label>
                            <input type="text" class="form-control" id="phoneedit" name="phoneedit" required>
                        </div>
                        <div class="mb-3">
                            <label for="role" class="form-label">Role</label>
                            <select class="form-select" id="roleedit" name="roleedit" required>
                                <option value="" disabled selected>Select Role</option>
                                @foreach ($roles as $role)
                                    <option value="{{ $role->id }}">{{ $role->name }}</option>
                                @endforeach
                            </select>
                        </div>
                          <button type="button" class="btn btn-primary" onclick="saveuser()">Update</button>
                          </form>
                        </div>
                      </div>
                    </div>
                </div>
                <div class="modal fade" id="resetModal" tabindex="-1" aria-labelledby="resetModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                      <div class="modal-content">
                        <div class="modal-header">
                          <h5 class="modal-title" id="resetModalLabel">Reset Password</h5>
                          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form class="mt-3">
                                @csrf
                                <input type="hidden" id="userId" name="userId">
                                <div class="mb-3">
                                    <label for="password" class="form-label">New Password</label>
                                    <input type="password" class="form-control" id="newPassword" name="newPassword" required>
                                </div>
                                <div class="mb-3">
                                    <label for="password_confirmation" class="form-label">Confirm New Password</label>
                                    <input type="password" class="form-control" id="newPassword_confirmation" name="newPassword_confirmation" required>
                                </div>
                                <button type="button" class="btn btn-primary" onclick="savepassword()">Reset</button>
                            </form>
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
    fetch("{{ route('user.data') }}")
    .then(response => response.json())
    .then(json => {
        const data = {
            headings: ['Name', 'Username','Branch', 'As', 'Email', 'Phone', 'Action'],
            data: json.data.map(item => [
                item.name, 
                item.username,
                item.branch ? item.branch.title : 'N/A',
                item.role ? item.role.name : 'N/A',
                item.email,
                item.phone,
                `
                <div class="d-flex gap-1">
                    <button class="btn btn-sm btn-warning" onclick="edituser(${item.id})">
                        <i class="ti ti-edit"></i>
                    </button>
                    <button class="btn btn-sm btn-danger" onclick="deleteuser(${item.id})">
                        <i class="ti ti-trash"></i>
                    </button>
                    <button class="btn btn-sm btn-primary" onclick="resetpassword(${item.id})">
                        <i class="ti ti-key"></i>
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

    function resetpassword(id) {
        document.getElementById('userId').value = id;
        $('#resetModal').modal('show');
    }

    function adduser() {
        const name = document.getElementById('Name').value;
        const username = document.getElementById('Username').value;
        const email = document.getElementById('Email').value;
        const password = document.getElementById('Password').value;
        const password_confirmation = document.getElementById('Password_confirmation').value;
        const phone = document.getElementById('Phone').value;
        const role = document.getElementById('Role').value;
        const branch = document.getElementById('branch').value;
        if (password != password_confirmation) {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Password and Password Confirmation must be same',
            });
            return;
        }
        $.ajax({
            url: '{{ route('admin.store') }}',
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                name: name,
                username: username,
                email: email,
                password: password,
                password_confirmation: password_confirmation,
                phone: phone,
                role_id: role,
                branch: branch,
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

    function edituser(id) {
        $.ajax({
            url: '{{ route('user.edit', '') }}/' + id,
            type: 'GET',
            success: function(response) {
                if (response.code == 01) {
                    const user = response.data;
                    document.getElementById('userId').value = user.id;
                    document.getElementById('nameedit').value = user.name;
                    document.getElementById('usernameedit').value = user.username;
                    document.getElementById('emailedit').value = user.email;
                    document.getElementById('phoneedit').value = user.phone;
                    document.getElementById('roleedit').value = user.role_id;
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

    function saveuser() {
        const id = document.getElementById('userId').value;
        const name = document.getElementById('nameedit').value;
        const username = document.getElementById('usernameedit').value;
        const email = document.getElementById('emailedit').value;
        const phone = document.getElementById('phoneedit').value;
        const role = document.getElementById('roleedit').value;
        $.ajax({
            url: '{{ route('user.update', '') }}/' + id,
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                name: name,
                username: username,
                email: email,
                phone: phone,
                role_id: role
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

    function deleteuser(id) {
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
                    url: '{{ route('user.delete', '') }}/' + id,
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
                        alert('An error occurred while deleting the branch.');
                    }
                });
            }
        });
    }

    function savepassword() {
        const id = document.getElementById('userId').value;
        const newPassword = document.getElementById('newPassword').value;
        const newPassword_confirmation = document.getElementById('newPassword_confirmation').value;
        $.ajax({
            url: '{{ route('user.reset', '') }}/' + id,
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                password: newPassword,
                password_confirmation: newPassword_confirmation
            },
            success: function(response) {
                if (response.code == 01) {
                    $('#resetModal').modal('hide');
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
                alert('An error occurred while resetting the password.');
            }
        });
    }
</script>
@endsection