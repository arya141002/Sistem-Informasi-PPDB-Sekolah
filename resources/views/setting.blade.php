@extends('layout')
@section('title', 'Settings')
@section('content')
<div class="pc-container">
    <div class="pc-content">
      <!-- [ breadcrumb ] start -->
      <div class="page-header">
        <div class="page-block">
          <div class="row align-items-center">
            <div class="col-md-12">
              <div class="page-header-title">
                <h5 class="m-b-10">Management System</h5>
              </div>
              <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="javascript: void(0)">Other</a></li>
                <li class="breadcrumb-item" aria-current="page">Management System</li>
              </ul>
            </div>
          </div>
        </div>
      </div>
      <!-- [ breadcrumb ] end -->

      <!-- [ Main Content ] start -->
      <div class="row">
        <!-- [ sample-page ] start -->
        <div class="col-sm-12">
          <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
              <h5>Management System</h5>
              <a href="#" data-bs-toggle="modal" data-bs-target="#imageModal">
                  <img src="{{ asset('icon/' . $system->photo) }}" alt="Logo" style="height: 40px;" class="img-fluid rounded-circle">
              </a>
              <div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                  <div class="modal-content">
                    <div class="modal-header">
                      <h5 class="modal-title" id="imageModalLabel">Logo</h5>
                      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body text-center">
                      <img src="{{ asset('assets/img/CIS_Logo.png') }}" alt="Logo" style="width: 70%; height: auto;">
                      <form class="mt-3">
                      @csrf
                      <div class="mb-3">
                        <label for="logoInput" class="form-label">Upload New Logo</label>
                        <input type="file" class="form-control" id="logoInput" name="logo" accept="image/*">
                      </div>
                      <button type="button" class="btn btn-primary" onclick="savephoto()">Upload</button>
                      </form>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="card-body">
                <div class="profile-description">
                    <h6>Nama</h6>
                    <p>{{ $system->name }}</p>
                </div><hr>
                <div class="profile-description">
                    <h6>Title</h6>
                    <p>{{ $system->title }}</p>
                </div><hr>
                <div class="profile-description">
                    <h6>Title ID</h6>
                    <p>{{ $system->title_id }}</p>
                </div><hr>
                <div class="profile-description">
                    <h6>Description</h6>
                    <p>{{ $system->description }}</p>
                </div><hr>
                <div class="profile-description">
                    <h6>Description ID</h6>
                    <p>{{ $system->description_id }}</p>
                </div><hr>
                <div class="text-end mt-4">
                  <button type="button" class="btn btn-success" onclick="edit()">Edit</button>
                </div>
            </div>
          </div>
        </div>

        <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="editModalLabel">Edit Management System</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <form>
                  <div class="mb-3">
                    <label for="name" class="form-label">Nama</label>
                    <input type="text" class="form-control" id="name" name="name" required>
                  </div>
                  <div class="mb-3">
                    <label for="title" class="form-label">Title</label>
                    <input type="text" class="form-control" id="title" name="title" required>
                  </div>
                  <div class="mb-3">
                    <label for="title_id" class="form-label">Title ID</label>
                    <input type="text" class="form-control" id="title_id" name="title_id" required>
                  </div>
                  <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control" id="description" name="description" rows="3" required></textarea>
                  </div>
                  <div class="mb-3">
                    <label for="description_id" class="form-label">Description ID</label>
                    <textarea class="form-control" id="description_id" name="description_id" rows="3" required></textarea>
                  </div>
                  <div class="text-end">
                    <button type="button" onclick="savedata()" class="btn btn-primary">Save Changes</button>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
        <script>
          function edit() {
            $('#editModal').modal('show');
          }
        </script>
        <!-- [ sample-page ] end -->
      </div>
      <!-- [ Main Content ] end -->
    </div>
  </div>
  <script>
    function openPopup(imageUrl) {
        const popup = window.open("", "_blank", "width=600,height=400");
        popup.document.write(`<img src="${imageUrl}" style="width:100%; height:auto;">`);
    }

    function edit() {
      $.ajax({
        url: '{{ route('settings.data') }}',
        type: 'GET',
        dataType: 'json',
        success: function(data) {
          let k = data.data
          $('#name').val(k.name);
          $('#title').val(k.title);
          $('#title_id').val(k.title_id);
          $('#description').val(k.description);
          $('#description_id').val(k.description_id);
          $('#editModal').modal('show');
        }
      })
    }

    function savedata() {
      let name = $('#name').val()
      let title = $('#title').val()
      let title_id = $('#title_id').val()
      let description = $('#description').val()
      let description_id = $('#description_id').val()

      $.ajax({
        url: '{{ route('settings.update') }}',
        type: 'POST',
        data: {
          _token: '{{ csrf_token() }}',
          name: name,
          title: title,
          title_id: title_id,
          description: description,
          description_id: description_id
        },
        success: function(response) {
          $('#editModal').modal('hide');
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
        }
      })
    }

    function savephoto(){
      let formData = new FormData();
      let logoInput = document.getElementById('logoInput').files[0];
      // console.log(logoInput);
      formData.append('photo', logoInput);
      formData.append('_token', '{{ csrf_token() }}');

      $.ajax({
        url: '{{ route('settings.logo') }}',
        type: 'POST',
        data: formData,
        contentType: false,
        processData: false,
        success: function(response) {
          $('#imageModal').modal('hide');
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
        }
      })
    }
</script>
@endsection