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
                <li class="breadcrumb-item"><a href="javascript: void(0)">School Year</a></li>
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
              <h5>School Year</h5>
                <div class="card-header-right">
                    <a href="#" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addModal">
                        Add School Year
                    </a>
                </div>
                <div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="addModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                      <div class="modal-content">
                        <div class="modal-header">
                          <h5 class="modal-title" id="addModalLabel">Add School Year</h5>
                          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                          <form class="mt-3">
                          @csrf
                          <div class="mb-3">
                            <label for="yearstart" class="form-label">Year Start</label>
                                <select class="form-select" id="yearstart" name="year_start" required>
                                    <option value="">Select Year Start</option>
                                    @for ($i = 2021; $i <= date('Y'); $i++)
                                        <option value="{{ $i }}">{{ $i }}</option>
                                    @endfor
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="yearend" class="form-label">Year End</label>
                                <select class="form-select" id="yearend" name="year_end" required>
                                    <option value="">Select Year End</option>
                                    @for ($i = 2021; $i <= date('Y') +1; $i++)
                                        <option value="{{ $i }}">{{ $i }}</option>
                                    @endfor
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="yearstatus" class="form-label">Year Status</label>
                                <select class="form-select" id="yearstatus" name="year_status" required>
                                    <option value="">Select Year Status</option>
                                    <option value="active">Active</option>
                                    <option value="inactive">Inactive</option>
                                </select>
                            </div>
                          <button type="button" class="btn btn-primary" onclick="addyear()">Add</button>
                          </form>
                        </div>
                      </div>
                    </div>
                </div>
                <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                      <div class="modal-content">
                        <div class="modal-header">
                          <h5 class="modal-title" id="editModalLabel">Update Year</h5>
                          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                          <form class="mt-3">
                          @csrf
                          <input type="hidden" id="roleId" name="role_id">
                          <div class="mb-3">
                            <label for="yearstart" class="form-label">Year Start</label>
                                <select class="form-select" id="yearstartedit" name="year_startedit" required>
                                    <option value="">Select Year Start</option>
                                    @for ($i = 2021; $i <= date('Y'); $i++)
                                        <option value="{{ $i }}">{{ $i }}</option>
                                    @endfor
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="yearend" class="form-label">Year End</label>
                                <select class="form-select" id="yearendedit" name="year_endedit" required>
                                    <option value="">Select Year End</option>
                                    @for ($i = 2021; $i <= date('Y') + 1; $i++)
                                        <option value="{{ $i }}">{{ $i }}</option>
                                    @endfor
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="yearstatus" class="form-label">Year Status</label>
                                <select class="form-select" id="yearstatusedit" name="year_statusedit" required>
                                    <option value="">Select Year Status</option>
                                    <option value="active">Active</option>
                                    <option value="inactive">Inactive</option>
                                </select>
                            </div>
                          <button type="button" class="btn btn-primary" onclick="saveyear()">Update</button>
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
    fetch("{{ route('schoolyear.data') }}")
    .then(response => response.json())
    .then(json => {
        const data = {
            headings: ['Year School', 'Status', 'Action'],
            data: json.data.map(item => [
                item.year_start + ' - ' + item.year_end,
                item.status == 'active' ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-danger">Inactive</span>', 
                `
                <div class="d-flex gap-1">
                    <button class="btn btn-sm btn-warning" onclick="edityear(${item.id})">
                        <i class="ti ti-edit"></i>
                    </button>
                    <button class="btn btn-sm btn-danger" onclick="deleteyear(${item.id})">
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

    function addyear() {
        const yearStart = document.getElementById('yearstart').value;
        const yearEnd = document.getElementById('yearend').value;
        const yearStatus = document.getElementById('yearstatus').value;

        $.ajax({
            url: '{{ route('schoolyear.store') }}',
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                year_start: yearStart,
                year_end: yearEnd,
                status: yearStatus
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

    function edityear(id) {
        $.ajax({
            url: '{{ route('schoolyear.edit', '') }}/' + id,
            type: 'GET',
            success: function(response) {
                if (response.code == 01) {
                    const year = response.data;
                    document.getElementById('roleId').value = year.id;
                    $('#yearstartedit').val(year.year_start).change();
                    $('#yearendedit').val(year.year_end).change();
                    $('#yearstatusedit').val(year.status).change();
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

    function saveyear() {
        const yearId = document.getElementById('roleId').value;
        const yearstart = document.getElementById('yearstartedit').value;
        const yearend = document.getElementById('yearendedit').value;
        const yearStatus = document.getElementById('yearstatusedit').value;

        if (!yearId || !yearstart || !yearend || !yearStatus) {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Please fill in all fields.',
            });
            return;
        }
        $.ajax({
            url: '{{ route('schoolyear.update', '') }}/' + yearId,
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                year_start: yearstart,
                year_end: yearend,
                status: yearStatus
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

    function deleteyear(id) {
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
                    url: '{{ route('schoolyear.delete', '') }}/' + id,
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
</script>

@endsection