@extends('user/layout')

@section('content')
<div class="pc-container">
    <div class="pc-content">
      <!-- [ breadcrumb ] start -->
      <div class="page-header">
        <div class="page-block">
          <div class="row align-items-center">
            <div class="col-md-12">
              <div class="page-header-title">
                <h5 class="m-b-10">Data Diri</h5>
              </div>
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
                <div class="card-header">
                <h5>Data Diri</h5>
                </div>
                <div class="card-body">
                @if ($student->nama_panggilan == null || !$parent )
                    <div class="alert alert-warning">
                    Data anda belum diisi.
                    </div>
                    <a href="{{ route('user.form.data') }}" class="btn btn-primary">Isi Data Diri</a>
                @else
                    <div class="alert alert-success">
                    Data anda sudah lengkap.
                    </div>
                    <a href="{{ route('user.form.data') }}" class="btn btn-warning">Edit Data Diri</a>
                    <a href="{{ route('user.form.show') }}" class="btn btn-success">Lihat Data Diri</a>
                @endif
                </div>
            </div>
            </div>
        <!-- [ sample-page ] end -->
      </div>
      <!-- [ Main Content ] end -->
    </div>
  </div>
@endsection