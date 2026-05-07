@extends('admin/layout')

@section('content')
    <section class="pc-container">
        <div class="pc-content">
            <div class="row">
                <!-- [ sample-page ] start -->
                <div class="col-md-6 col-xl-6">
                    <div class="card">
                    <div class="card-body">
                        <h6 class="mb-2 f-w-400 text-muted">Calon Siswa Baru</h6>
                        <h4 class="mb-3">{{ $Student }}</h4>
                    </div>
                    </div>
                </div>
                <div class="col-md-6 col-xl-6">
                    <div class="card">
                    <div class="card-body">
                        <h6 class="mb-2 f-w-400 text-muted">Pengunjung Bulan Ini</h6>
                        <h4 class="mb-3">{{ $Visit }}</h4>
                    </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection