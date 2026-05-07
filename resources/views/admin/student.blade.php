@extends('admin/layout')

@section('content')
    <section class="pc-container">
        <div class="pc-content">
            <div class="page-header">
                <div class="page-block">
                    <div class="row align-items-center">
                        <div class="col-md-12">
                            <ul class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#">Admission</a></li>
                                <li class="breadcrumb-item"><a href="javascript: void(0)">Student Candidate</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <!-- [ basic-table ] start -->
                <div class="col-xl-12">
                    <div class="card">
                        <div class="card-header">
                            <h5>Student Candidate</h5>
                        </div>
                        <div class="card-body table-border-style">
                        <div class="table-responsive" id="pc-dt-filter"> </div>
                        </div>
                    </div>
                </div>
                <!-- [ basic-table ] end -->
            </div>
        </div>
    </section>
    <script src="{{ asset('assets/js/plugins/simple-datatables.js')}}"></script>
    <script>
        const dtt = document.createElement('table');
        dtt.classList.add('table');
        document.querySelector('#pc-dt-filter').appendChild(dtt);

        // Ambil data dari route Laravel
        fetch("{{ route('admin.studentdata') }}")
        .then(response => response.json())
        .then(json => {
            const data = {
                headings: ['Kode Pendaftaran', 'Tanggal Pendaftaran', 'Nama Lengkap', 'Branch', 'Grade Level', 'Alamat', 'Telp', 'Nama Orang Tua', 'Aksi'],
                data: json.data.map(item => [
                    item.kode_regist,
                    formatTanggalIndo(item.created_at),
                    item.nama_siswa,
                    item.sekolah ? item.branch.title : 'N/A',
                    item.jenjang ? item.jenjang.nama : 'N/A',
                    item.alamat,
                    item.no_hp,
                    item.parents[0]?.father_name,
                    `
                    <div class="d-flex gap-1">
                        <button class="btn btn-sm btn-danger" onclick="deleteyear(${item.id})">
                            <i class="ti ti-trash"></i>
                        </button>
                        <div class="btn-group" style="position: static;">
                            <button type="button" class="btn btn-success btn-sm dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="ti ti-printer"></i> Cetak
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="{{ url('formulir') }}/${item.id}" target="_blank"><i class="ti ti-file-text"></i> Formulir</a></li>
                                <li><a class="dropdown-item" href="{{ url('kesehatan') }}/${item.id}" target="_blank"><i class="ti ti-heart-broken"></i> Kesehatan</a></li>
                                <li><a class="dropdown-item" href="{{ url('pernyataan') }}/${item.id}" target="_blank"><i class="ti ti-printer"></i> Pengantar</a></li>
                            </ul>
                        </div>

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

        function formatTanggalIndo(tanggal) {
            if (!tanggal) return '-';
            const date = new Date(tanggal);
            const bulanIndo = [
                "Januari", "Februari", "Maret", "April", "Mei", "Juni",
                "Juli", "Agustus", "September", "Oktober", "November", "Desember"
            ];
            const tgl = date.getDate();
            const bln = bulanIndo[date.getMonth()];
            const thn = date.getFullYear();
            return `${tgl} ${bln} ${thn}`;
        }

    </script>
@endsection