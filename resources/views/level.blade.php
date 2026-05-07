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
                <li class="breadcrumb-item"><a href="javascript: void(0)">Level</a></li>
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
              <h5>Level</h5>
                <div class="card-header-right">
                    <a href="#" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addModal">
                        Add Level
                    </a>
                </div>
                <div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="addModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                      <div class="modal-content">
                        <div class="modal-header">
                          <h5 class="modal-title" id="addModalLabel">Add Level</h5>
                          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                          <form class="mt-3">
                            @csrf
                            <div class="mb-3">
                                <label for="jenjang" class="form-label">Jenjang</label>
                                <input type="text" class="form-control" id="jenjang" name="jenjang" placeholder="Jenjang" required>
                            </div>
                          <button type="button" class="btn btn-primary" onclick="addlevel()">Add</button>
                          </form>
                        </div>
                      </div>
                    </div>
                </div>
                <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                      <div class="modal-content">
                        <div class="modal-header">
                          <h5 class="modal-title" id="editModalLabel">Update Jenjang</h5>
                          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                          <form class="mt-3">
                          @csrf
                            <input type="hidden" id="jenjangId" name="jenjang_id">
                            <div class="mb-3">
                                <label for="jenjang" class="form-label">Jenjang</label>
                                <input type="text" class="form-control" id="jenjangedit" name="jenjangedit" placeholder="Jenjang" required>
                            </div>
                          <button type="button" class="btn btn-primary" onclick="savejenjang()">Update</button>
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
    fetch("{{ route('level.data') }}")
    .then(response => response.json())
    .then(json => {
        const data = {
            headings: ['Kode', 'Nama', 'Action'],
            data: json.data.map(item => [
                item.kode,
                item.nama, 
                `
                <div class="d-flex gap-1">
                    <button class="btn btn-sm btn-warning" onclick="editlevel(${item.id})">
                        <i class="ti ti-edit"></i>
                    </button>
                    <button class="btn btn-sm btn-danger" onclick="deletelevel(${item.id})">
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

    function addlevel() {
        const jenjang = document.getElementById('jenjang').value;

        if (!jenjang) {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Please fill in all fields.',
            });
            return;
        }
        $.ajax({
            url: '{{ route('level.store') }}',
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                jenjang: jenjang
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

    function editlevel(id) {
        $.ajax({
            url: '{{ route('level.edit', '') }}/' + id,
            type: 'GET',
            success: function(response) {
                if (response.code == 01) {
                    $('#jenjangId').val(response.data.id);
                    $('#jenjangedit').val(response.data.nama);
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

    function savejenjang() {
        const id = document.getElementById('jenjangId').value;
        const jenjangedit = document.getElementById('jenjangedit').value;

        if (!jenjangedit) {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Please fill in all fields.',
            });
            return;
        }
        $.ajax({
            url: '{{ route('level.update', '') }}/' + id,
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                jenjangedit: jenjangedit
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

    function deletelevel(id) {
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
                    url: '{{ route('level.delete', '') }}/' + id,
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