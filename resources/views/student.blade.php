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
                <li class="breadcrumb-item"><a href="javascript: void(0)">Student Candidate</a></li>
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
              <h5>Student Candidate</h5>
            </div>
            <div class="card-body table-border-style">
                {{-- <div class="row mb-3"> --}}
                    {{-- <div class="col-md-2">
                        <label for="branchFilter" class="form-label">Branch</label>
                        <select id="branchFilter" class="form-select">
                            <option value="">All Branches</option>
                            @foreach($branches as $branch)
                                <option value="{{ $branch->id }}">{{ $branch->title }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label for="schoolyearFilter" class="form-label">School Year</label>
                        <select id="schoolyearFilter" class="form-select">
                            <option value="">All School Years</option>
                            @foreach($schoolyears as $year)
                                <option value="{{ $year->id }}">{{ $year->year_start }} - {{ $year->year_end }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button class="btn btn-primary w-100" type="button" id="filterButton">
                            Filter
                        </button>
                    </div> --}}
                {{-- </div> --}}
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
    fetch("{{ route('student.candidate.data') }}")
    .then(response => response.json())
    .then(json => {
        const data = {
            headings: ['Tanggal Pendaftaran','Name', 'Branch', 'Grade Level', 'Alamat', 'Telp','Nama Orang Tua', 'Aksi'],
            data: json.data.map(item => [
                formatTanggalIndo(item.created_at),
                item.nama_siswa,
                item.sekolah ? item.branch.title : 'N/A',
                item.jenjang ? item.jenjang.nama : 'N/A',
                item.alamat,
                item.no_hp,
                item.father_name,
                `
                <div class="d-flex gap-1">
                    <button class="btn btn-sm btn-danger" onclick="deleteyear(${item.id})">
                        <i class="ti ti-trash"></i>
                    </button>
                    <a href="{{ url('formulir') }}/${item.id}" class="btn btn-sm btn-success">
                        <i class="ti ti-printer"></i>
                    </a>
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