@extends('layoutfront')

@section('content')

<section id="alur" class="alur section">
  <div class="container" data-aos="fade-up" data-aos-delay="100" style="margin-top: 100px;">
    <div class="row">
      <div class="col-lg-12">
        <h1 class="text-center mb-4">{{ __('general.registration_flow')}}</h1>
      </div>
    </div>
    <div class="row justify-content-center">
      <div class="col-lg-12">
      <div class="row">
        <div class="col-md-4 mb-4">
        <div class="card h-100 text-center">
          {{-- <img src="{{ asset('assets/img/alur1.png')}}" class="card-img-top mx-auto mt-3" style="width: 80px; height: 80px;" alt="Step 1"> --}}
          <div class="card-body">
          <h5 class="card-title">Registrasi</h5>
          <p class="card-text">Registrasi akun di <a href="http://127.0.0.1:8000/register" target="_blank">ppdb.chalidanaislamicschool.sch.id</a></p>
          </div>
        </div>
        </div>
        <div class="col-md-4 mb-4">
        <div class="card h-100 text-center">
          {{-- <img src="{{ asset('assets/img/alur2.png')}}" class="card-img-top mx-auto mt-3" style="width: 80px; height: 80px;" alt="Step 2"> --}}
          <div class="card-body">
          <h5 class="card-title">Data Diri</h5>
          <p class="card-text">Isi data diri dan kesehatan siswa.</p>
          </div>
        </div>
        </div>
        <div class="col-md-4 mb-4">
        <div class="card h-100 text-center">
          {{-- <img src="{{ asset('assets/img/alur3.png')}}" class="card-img-top mx-auto mt-3" style="width: 80px; height: 80px;" alt="Step 3"> --}}
          <div class="card-body">
          <h5 class="card-title">Download Berkas</h5>
          <p class="card-text">Download semua berkas pendaftaran di akun ppdb.chalidanaislamicschool.sch.id</p>
          </div>
        </div>
        </div>
      </div>
      <div class="row">
        <div class="col-md-4 mb-4">
        <div class="card h-100 text-center">
          {{-- <img src="{{ asset('assets/img/alur1.png')}}" class="card-img-top mx-auto mt-3" style="width: 80px; height: 80px;" alt="Step 4"> --}}
          <div class="card-body">
          <h5 class="card-title">Observasi</h5>
          <p class="card-text">Observasi Kesiapan Belajar bersama tim dan wawancara dengan Kepala Sekolah.
          Proses Observasi/Wawancara akan dilakukan di tempat/online</p>
          </div>
        </div>
        </div>
        <div class="col-md-4 mb-4">
        <div class="card h-100 text-center">
          {{-- <img src="{{ asset('assets/img/alur2.png')}}" class="card-img-top mx-auto mt-3" style="width: 80px; height: 80px;" alt="Step 5"> --}}
          <div class="card-body">
          <h5 class="card-title">Penerimaan</h5>
          <p class="card-text">Admission Officer akan mengirimkan hasil akhir pendaftaran melalui email. 
          Untuk mengkonfirmasi kursi Anda, kami memerlukan konfirmasi Anda dan pembayaran biaya yang diperlukan.</p>
          </div>
        </div>
        </div>
        <div class="col-md-4 mb-4">
        <div class="card h-100 text-center">
          {{-- <img src="{{ asset('assets/img/alur3.png')}}" class="card-img-top mx-auto mt-3" style="width: 80px; height: 80px;" alt="Step 6"> --}}
          <div class="card-body">
          <h5 class="card-title">Payment</h5>
          <p class="card-text">Pembayaran dilakukan setelah menerima surat penerimaan melalui email.</p>
          </div>
        </div>
        </div>
      </div>
      </div>
    </div>
  </div>
</section>

@endsection