
@extends('layoutfront')

@section('content')
<section id="hero" class="hero2 section">

    <div class="container" data-aos="fade-up" data-aos-delay="100">
      <!-- Language Switcher -->
      <div class="row mb-3">
        <div class="col-md-12 text-end">
          <div class="btn-group" role="group" aria-label="Language switcher">
            <button type="button" class="btn btn-outline-primary" id="btn-id" onclick="switchLanguage('id')">Bahasa Indonesia</button>
            <button type="button" class="btn btn-outline-primary active" id="btn-en" onclick="switchLanguage('en')">English</button>
          </div>
        </div>
      </div>

      <div class="row align-items-center justify-content-center">
        <div class="col-md-12">
          <div class="card shadow-lg rounded-3">
            <div class="card-body p-4">
              <div class="row">
                <div class="col-md-6">
                  <dl class="row">
                    <dt class="col-sm-5" data-en="Name" data-id="Nama">Name</dt>
                    <dd class="col-sm-7">{{ $student->nama_siswa ?? '-' }}</dd>

                    <dt class="col-sm-5" data-en="Place, Date of Birth" data-id="Tempat, Tanggal Lahir">Place, Date of Birth</dt>
                    <dd class="col-sm-7">
                      {{ $student->tempat_lahir ?? '-' }},
                      {{ $student->tanggal_lahir ? \Carbon\Carbon::parse($student->tanggal_lahir)->translatedFormat('d F Y') : '-' }}
                    </dd>

                    <dt class="col-sm-5" data-en="Address" data-id="Alamat">Address</dt>
                    <dd class="col-sm-7">{{ $student->alamat ?? '-' }}</dd>

                    <dt class="col-sm-5" data-en="Gender" data-id="Jenis Kelamin">Gender</dt>
                    <dd class="col-sm-7">{{ strtoupper($student->gender ?? '-') }}</dd>

                  </dl>
                </div>
                <div class="col-md-6">
                  <dl class="row">
                    <dt class="col-sm-5" data-en="Registration Code" data-id="Kode Registrasi">Registration Code</dt>
                    <dd class="col-sm-7">{{ $student->kode_regist ?? '-' }}</dd>

                    <dt class="col-sm-5" data-en="School" data-id="Sekolah">School</dt>
                    <dd class="col-sm-7">{{ $student->branch->title ?? '-' }}</dd>

                    <dt class="col-sm-5" data-en="Academic Year" data-id="Tahun Ajaran">Academic Year</dt>
                    <dd class="col-sm-7">{{ $student->school_year->year_start ?? '-' }} - {{ $student->school_year->year_end ?? '-' }}</dd>

                    <dt class="col-sm-5" data-en="Level" data-id="Jenjang">Level</dt>
                    <dd class="col-sm-7">{{ $student->jenjang->nama ?? '-' }}</dd>
                  </dl>
                </div>
                <div class="col-md-12">
                   @php
                      $diri_lengkap = !empty($student->nik) && !empty($student->updated_at);
                      $kesehatan_lengkap = !empty($kesehatan);
                    @endphp
                    @if(!$diri_lengkap && !$kesehatan_lengkap)
                      <button class="btn btn-warning mb-2" type="button" onclick="showOnlyForm('diri')" data-en="Complete Personal Data" data-id="Lengkapi Data Diri">Complete Personal Data</button>
                      <button class="btn btn-success mb-2" type="button" onclick="showOnlyForm('kesehatan')" data-en="Complete Health Data" data-id="Lengkapi Data Kesehatan">Complete Health Data</button>
                    @elseif(!$diri_lengkap)
                      <button class="btn btn-warning mb-2" type="button" onclick="showOnlyForm('diri')" data-en="Complete Personal Data" data-id="Lengkapi Data Diri">Complete Personal Data</button>
                    @elseif(!$kesehatan_lengkap)
                      <button class="btn btn-info mb-2" type="button" onclick="showOnlyForm('kesehatan')" data-en="Complete Health Data" data-id="Lengkapi Data Kesehatan">Complete Health Data</button>
                    @endif
                  @if(
                    empty($student->nik) ||
                    empty($student->updated_at) ||
                    empty($student->berat_badan) ||
                    empty($student->tinggi_badan) ||
                    empty($student->anak_ke) ||
                    empty($student->status_anak) ||
                    empty($kesehatan)
                    )
                    <div class="alert alert-warning mt-4">
                      <p data-en="Please complete your data before downloading the form." data-id="Silakan lengkapi data Anda sebelum mengunduh formulir.">Please complete your data before downloading the form.</p>
                    </div>
                  @else
                    <a href="{{ route('admission.pdf', session('student_id')) }}" class="btn btn-success" data-en="Download Form" data-id="Download Formulir">Download Form</a>
                  @endif
                </div>
              </div>
            </div>
          </div>
          <div class="mt-4">
            <div id="form-kesehatan" style="display:none;">
              <div class="card shadow-lg rounded-3 mt-3">
                <div class="card-body p-4">
                  <form>
                    <div class="mt-4">
                      <h1 data-en="Student Health Data" data-id="Data Kesehatan Siswa">Student Health Data</h1>
                      @csrf
                      <div class="row">
                        <strong data-en="Emergency Contact Other Than Parents" data-id="Kontak Darurat Selain Orang Tua">Emergency Contact Other Than Parents</strong>
                        <hr>
                        <div class="col-md-3">
                          <div class="mb-3">
                            <label for="nama_darurat" class="form-label" data-en="Emergency Contact Name 1" data-id="Nama Kontak Darurat 1">Emergency Contact Name 1</label>
                            <input type="text" class="form-control" id="nama_darurat" name="nama_darurat">
                          </div>
                          <div class="mb-3">
                            <label for="nama_darurat2" class="form-label" data-en="Emergency Contact Name 2" data-id="Nama Kontak Darurat 2">Emergency Contact Name 2</label>
                            <input type="text" class="form-control" id="nama_darurat2" name="nama_darurat2">
                          </div>
                        </div>
                        <div class="col-md-3">
                          <div class="mb-3">
                            <label for="no_telp_darurat" class="form-label" data-en="Phone Number" data-id="No. Telepon">Phone Number</label>
                            <input type="text" class="form-control" id="no_telp_darurat" name="no_telp_darurat">
                          </div>
                          <div class="mb-3">
                            <label for="no_telp_darurat2" class="form-label" data-en="Phone Number" data-id="No. Telepon">Phone Number</label>
                            <input type="text" class="form-control" id="no_telp_darurat2" name="no_telp_darurat2">
                          </div>
                        </div>
                        <div class="col-md-3">
                          <div class="mb-3">
                            <label for="dokter1" class="form-label" data-en="Doctor 1" data-id="Dokter 1">Doctor 1</label>
                            <input type="text" class="form-control" id="dokter1" name="dokter1">
                          </div>
                          <div class="mb-3">
                            <label for="dokter2" class="form-label" data-en="Doctor 2" data-id="Dokter 2">Doctor 2</label>
                            <input type="text" class="form-control" id="dokter2" name="dokter2">
                          </div>
                        </div>
                        <div class="col-md-3">
                          <div class="mb-3">
                            <label for="rumah_sakit1" class="form-label" data-en="Hospital 1" data-id="Rumah Sakit 1">Hospital 1</label>
                            <input type="text" class="form-control" id="rumah_sakit1" name="rumah_sakit1">
                          </div>
                          <div class="mb-3">
                            <label for="rumah_sakit2" class="form-label" data-en="Hospital 2" data-id="Rumah Sakit 2">Hospital 2</label>
                            <input type="text" class="form-control" id="rumah_sakit2" name="rumah_sakit2">
                          </div>
                        </div>
                        <div class="mt-4">
                          <strong data-en="Basic Immunization:" data-id="Imunisasi Dasar:">Basic Immunization:</strong>
                          <hr>
                        </div>
                        <div class="col-md-6">
                          <div class="mb-3">
                            <div class="row">
                              <div class="col-md-6">
                                <div class="mb-2">
                                  <label for="bcg" class="form-label">BCG (Bacillus Calmette-Guérin)</label>
                                </div>
                                <div class="mb-2">
                                  <label for="hepatitis_b" class="form-label">Hepatitis B</label>
                                </div>
                                <div class="mb-2">
                                  <label for="dpt" class="form-label">DPT (Difteria, Pertusis, Tetanus)</label>
                                </div>
                                <div class="mb-2">
                                  <label for="polio" class="form-label">Polio</label>
                                </div>
                              </div>
                              <div class="col-md-6">
                                <div class="mb-5">
                                  <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="bcg" id="bcg_ya" value="ya" {{ (isset($kesehatan->bcg) && $kesehatan->bcg == 'ya') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="bcg_ya" data-en="Yes" data-id="Ya">Yes</label>
                                  </div>
                                  <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="bcg" id="bcg_tidak" value="tidak" {{ (isset($kesehatan->bcg) && $kesehatan->bcg == 'tidak') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="bcg_tidak" data-en="No" data-id="Tidak">No</label>
                                  </div>
                                </div>
                                <div class="mb-3">
                                  <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="hepatitis_b" id="hepatitis_b_ya" value="ya" {{ (isset($kesehatan->hepatitisB) && $kesehatan->hepatitisB == 'ya') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="hepatitis_b_ya" data-en="Yes" data-id="Ya">Yes</label>
                                  </div>
                                  <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="hepatitis_b" id="hepatitis_b_tidak" value="tidak" {{ (isset($kesehatan->hepatitisB) && $kesehatan->hepatitisB == 'tidak') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="hepatitis_b_tidak" data-en="No" data-id="Tidak">No</label>
                                  </div>
                                </div>
                                <div class="mb-4">
                                  <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="dpt" id="dpt_ya" value="ya" {{ (isset($kesehatan->dtp) && $kesehatan->dtp == 'ya') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="dpt_ya" data-en="Yes" data-id="Ya">Yes</label>
                                  </div>
                                  <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="dpt" id="dpt_tidak" value="tidak" {{ (isset($kesehatan->dtp) && $kesehatan->dtp == 'tidak') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="dpt_tidak" data-en="No" data-id="Tidak">No</label>
                                  </div>
                                </div>
                                <div class="mb-3">
                                  <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="polio" id="polio_ya" value="ya" {{ (isset($kesehatan->polio) && $kesehatan->polio == 'ya') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="polio_ya" data-en="Yes" data-id="Ya">Yes</label>
                                  </div>
                                  <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="polio" id="polio_tidak" value="tidak" {{ (isset($kesehatan->polio) && $kesehatan->polio == 'tidak') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="polio_tidak" data-en="No" data-id="Tidak">No</label>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="mb-3">
                            <div class="row">
                              <div class="col-md-6">
                                <div class="mb-2">
                                  <label for="bcg" class="form-label">Hepatitis A</label>
                                </div>
                                <div class="mb-2">
                                  <label for="hepatitis_b" class="form-label">MMR (Measles, Mumps, Rubella)</label>
                                </div>
                                <div class="mb-2">
                                  <label for="dpt" class="form-label" data-en="Influenza" data-id="Influenza">Influenza</label>
                                </div>
                                <div class="mb-2">
                                  <label for="polio" class="form-label" data-en="Measles" data-id="Campak">Measles</label>
                                </div>
                              </div>
                              <div class="col-md-6">
                                <div class="mb-4">
                                  <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="hepatitis_a" id="hepatitis_a_ya" value="ya" {{ (isset($kesehatan->hepatitisA) && $kesehatan->hepatitisA == 'ya') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="hepatitis_a_ya" data-en="Yes" data-id="Ya">Yes</label>
                                  </div>
                                  <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="hepatitis_a" id="hepatitis_a_tidak" value="tidak" {{ (isset($kesehatan->hepatitisA) && $kesehatan->hepatitisA == 'tidak') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="hepatitis_a_tidak" data-en="No" data-id="Tidak">No</label>
                                  </div>
                                </div>
                                <div class="mb-4">
                                  <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="mmr" id="mmr_ya" value="ya" {{ (isset($kesehatan->mmr) && $kesehatan->mmr == 'ya') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="mmr_ya" data-en="Yes" data-id="Ya">Yes</label>
                                  </div>
                                  <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="mmr" id="mmr_tidak" value="tidak" {{ (isset($kesehatan->mmr) && $kesehatan->mmr == 'tidak') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="mmr_tidak" data-en="No" data-id="Tidak">No</label>
                                  </div>
                                </div>
                                <div class="mb-3">
                                  <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="influenza" id="influenza_ya" value="ya" {{ (isset($kesehatan->influenza) && $kesehatan->influenza == 'ya') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="influenza_ya" data-en="Yes" data-id="Ya">Yes</label>
                                  </div>
                                  <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="influenza" id="influenza_tidak" value="tidak" {{ (isset($kesehatan->influenza) && $kesehatan->influenza == 'tidak') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="influenza_tidak" data-en="No" data-id="Tidak">No</label>
                                  </div>
                                </div>
                                <div class="mb-3">
                                  <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="campak" id="campak" value="ya" {{ (isset($kesehatan->campak) && $kesehatan->campak == 'ya') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="campak_ya" data-en="Yes" data-id="Ya">Yes</label>
                                  </div>
                                  <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="campak" id="campak" value="tidak" {{ (isset($kesehatan->campak) && $kesehatan->campak == 'tidak') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="campak_tidak" data-en="No" data-id="Tidak">No</label>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="col-md-12">
                          <div class="mb-3">
                            <label for="lainnya" class="form-label" data-en="Others" data-id="Lainnya">Others</label>
                            <textarea class="form-control" id="lainnya" name="lainnya">{{ $kesehatan->imunisasi_lain ?? '' }}</textarea>
                          </div>
                        </div>
                      </div>
                      <div class="row">
                        <div class="mt-4">
                          <strong data-en="Health Notes:" data-id="Catatan Kesehatan:">Health Notes:</strong>
                          <hr>
                        </div>
                        <div class="col-md-6">
                          <div style="margin-bottom: 50px">
                            <label for="alergi" class="form-label" data-en="Allergies" data-id="Alergi">Allergies</label>
                            <div class="row">
                              <div class="col-md-6">
                                <div class="mb-3">
                                  <label for="makanan" class="form-label" data-en="Food" data-id="Makanan">Food</label>
                                </div>
                                <div class="mb-3">
                                  <label for="obat" class="form-label" data-en="Medicine" data-id="Obat">Medicine</label>
                                </div>
                                <div class="mb-3">
                                  <label for="lain_lain" class="form-label" data-en="Others" data-id="Lain-lain">Others</label>
                                </div>
                              </div>
                              <div class="col-md-6">
                                <div class="mb-4">
                                  <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="alergi_makanan" id="alergi_makanan_ya" value="ya" {{ (isset($kesehatan->alergi_makanan) && $kesehatan->alergi_makanan == 'ya') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="alergi_makanan_ya" data-en="Yes" data-id="Ya">Yes</label>
                                  </div>
                                  <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="alergi_makanan" id="alergi_makanan_tidak" value="tidak" {{ (isset($kesehatan->alergi_makanan) && $kesehatan->alergi_makanan == 'tidak') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="alergi_makanan_tidak" data-en="No" data-id="Tidak">No</label>
                                  </div>
                                </div>
                                <div class="mb-4">
                                  <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="alergi_obat" id="alergi_obat_ya" value="ya" {{ (isset($kesehatan->alergi_obat) && $kesehatan->alergi_obat == 'ya') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="alergi_obat_ya" data-en="Yes" data-id="Ya">Yes</label>
                                  </div>
                                  <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="alergi_obat" id="alergi_obat_tidak" value="tidak" {{ (isset($kesehatan->alergi_obat) && $kesehatan->alergi_obat == 'tidak') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="alergi_obat_tidak" data-en="No" data-id="Tidak">No</label>
                                  </div>
                                </div>
                                <div class="mb-4">
                                  <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="alergi_lain" id="alergi_lain_ya" value="ya" {{ (isset($kesehatan->alergi_lain) && $kesehatan->alergi_lain == 'ya') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="alergi_lain_ya" data-en="Yes" data-id="Ya">Yes</label>
                                  </div>
                                  <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="alergi_lain" id="alergi_lain_tidak" value="tidak" {{ (isset($kesehatan->alergi_lain) && $kesehatan->alergi_lain == 'tidak') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="alergi_lain_tidak" data-en="No" data-id="Tidak">No</label>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                          <div class="mb-3">
                            <div class="row">
                              <div class="col-md-6">
                                <div class="mb-5">
                                  <label for="kacamata" class="form-label" data-en="Using Glasses" data-id="Menggunakan Kacamata">Using Glasses</label>
                                </div>
                                <div class="mb-3">
                                  <label for="alat_dengar" class="form-label" data-en="Using Hearing Aid" data-id="Menggunakan Alat Bantu Dengar">Using Hearing Aid</label>
                                </div>
                              </div>
                              <div class="col-md-6">
                                <div class="mb-5">
                                  <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="kacamata" id="kacamata_ya" value="ya" {{ (isset($kesehatan->kacamata) && $kesehatan->kacamata == 'ya') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="kacamata_ya" data-en="Yes" data-id="Ya">Yes</label>
                                  </div>
                                  <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="kacamata" id="kacamata_tidak" value="tidak" {{ (isset($kesehatan->kacamata) && $kesehatan->kacamata == 'tidak') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="kacamata_tidak" data-en="No" data-id="Tidak">No</label>
                                  </div>
                                </div>
                                <div class="mb-5">
                                  <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="alat_dengar" id="alat_dengar_ya" value="ya" {{ (isset($kesehatan->alat_dengar) && $kesehatan->alat_dengar == 'ya') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="alat_dengar_ya" data-en="Yes" data-id="Ya">Yes</label>
                                  </div>
                                  <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="alat_dengar" id="alat_dengar_tidak" value="tidak" {{ (isset($kesehatan->alat_dengar) && $kesehatan->alat_dengar == 'tidak') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="alat_dengar_tidak" data-en="No" data-id="Tidak">No</label>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="mb-3">
                            <label for="alergidesc" class="form-label" data-en="If Yes, Please Explain:" data-id="Jika Ya, Jelaskan:">If Yes, Please Explain:</label>
                            <textarea name="alergidesc" id="alergidesc" rows="2" class="form-control w-100">{{ $kesehatan->alergidesc ?? '' }}</textarea>
                          </div>
                          <div class="mb-3">
                            <label for="golongan_darah" class="form-label" data-en="Blood Type" data-id="Golongan Darah">Blood Type</label>
                            <input type="text" id="golongan_darah" class="form-control" name="golongan_darah" value="{{ $kesehatan->golongan_darah ?? '' }}">
                          </div>
                          <div class="mb-3">
                            <div class="row">
                              <div class="col-md-6">
                                <label for="leftEyeglasses" class="form-label" data-en="Left" data-id="Kiri">Left</label>
                                <input type="text" id="leftEyeglasses" class="form-control" name="leftEyeglasses" value="{{ $kesehatan->leftEyeglasses ?? '' }}">
                              </div>
                              <div class="col-md-6">
                                <label for="rightEyeglasses" class="form-label" data-en="Right" data-id="Kanan">Right</label>
                                <input type="text" id="rightEyeglasses" class="form-control" name="rightEyeglasses" value="{{ $kesehatan->rightEyeglasses ?? '' }}">
                              </div>
                              <div class="col-md-6">
                                <label for="leftHearing" class="form-label" data-en="Left" data-id="Kiri">Left</label>
                                <input type="text" id="leftHearing" class="form-control" name="leftHearing" value="{{ $kesehatan->leftHearing ?? '' }}">
                              </div>
                              <div class="col-md-6">
                                <label for="rightHearing" class="form-label">Kanan</label>
                                <input type="text" id="rightHearing" class="form-control" name="rightHearing" value="{{ $kesehatan->rightHearing ?? '' }}">
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>

                      <div class="row">
                        <div class="mt-4">
                          <strong data-en="Pregnancy History (Student's Mother):" data-id="Riwayat Kehamilan (Ibu Dari Siswa):">Pregnancy History (Student's Mother):</strong>
                          <hr>
                        </div>
                        <div class="col-md-6 mt-5">
                          <div class="mb-3">
                            <div class="row">
                              <div class="col-md-6">
                                <div class="mb-3">
                                  <label for="konsumsi_obat" class="form-label" data-en="Medicine consumption during pregnancy" data-id="Konsumsi obat-obatan pada saat kehamilan">Medicine consumption during pregnancy</label>
                                </div>
                                <div class="mb-3">
                                  <label for="penyakit_kehamilan" class="form-label" data-en="Illness during pregnancy" data-id="Penyakit selama kehamilan">Illness during pregnancy</label>
                                </div>
                              </div>
                              <div class="col-md-6">
                                <div class="mb-5">
                                  <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="konsumsi_obat" id="konsumsi_obat_ya" value="ya" {{ (isset($kesehatan->konsumsi_obat) && $kesehatan->konsumsi_obat == 'ya') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="konsumsi_obat_ya" data-en="Yes" data-id="Ya">Yes</label>
                                  </div>
                                  <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="konsumsi_obat" id="konsumsi_obat_tidak" value="tidak" {{ (isset($kesehatan->konsumsi_obat) && $kesehatan->konsumsi_obat == 'tidak') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="konsumsi_obat_tidak" data-en="No" data-id="Tidak">No</label>
                                  </div>
                                </div>
                                <div class="mb-5">
                                  <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="penyakit_kehamilan" id="penyakit_kehamilan_ya" value="ya" {{ (isset($kesehatan->penyakit_kehamilan) && $kesehatan->penyakit_kehamilan == 'ya') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="penyakit_kehamilan_ya" data-en="Yes" data-id="Ya">Yes</label>
                                  </div>
                                  <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="penyakit_kehamilan" id="penyakit_kehamilan_tidak" value="tidak" {{ (isset($kesehatan->penyakit_kehamilan) && $kesehatan->penyakit_kehamilan == 'tidak') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="penyakit_kehamilan_tidak" data-en="No" data-id="Tidak">No</label>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="mb-3">
                            <div class="row">
                              <div class="mb-3">
                                <label for="konsumsiobat_desc" class="form-label" data-en="If Yes, Please Explain:" data-id="Jika Ya, Jelaskan:">If Yes, Please Explain:</label>
                                <textarea name="konsumsiobat_desc" id="konsumsiobat_desc" rows="3" class="form-control w-100">{{ $kesehatan->konsumsiobat_desc ?? '' }}</textarea>
                              </div>
                              <div class="mb-3">
                                <label for="penyakit_kehamilan_desc" class="form-label" data-en="If Yes, Please Explain:" data-id="Jika Ya, Jelaskan:">If Yes, Please Explain:</label>
                                <textarea name="penyakit_kehamilan_desc" id="penyakit_kehamilan_desc" rows="3" class="form-control w-100">{{ $kesehatan->penyakit_kehamilan_desc ?? '' }}</textarea>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="row">
                        <div class="mt-4">
                          <strong data-en="Birth History:" data-id="Riwayat Kelahiran:">Birth History:</strong>
                          <hr>
                        </div>
                        <div class="col-md-6">
                          <div class="mb-3">
                            <div class="row">
                              <div class="mb-3">
                                <label for="usiakehamilan" class="form-label" data-en="Pregnancy Age at Delivery" data-id="Usia Kehamilan Pada Saat Persalinan">Pregnancy Age at Delivery</label>
                                <select class="form-select" id="usiakehamilan" name="usiakehamilan">
                                    <option value="" data-en="-- Select One --" data-id="-- Pilih Salah Satu --">-- Select One --</option>
                                    <option value="Cukup" {{ optional($kesehatan)->usiakehamilan == 'Cukup' ? 'selected' : '' }} data-en="Sufficient" data-id="Cukup">Sufficient</option>
                                    <option value="Kurang" {{ optional($kesehatan)->usiakehamilan == 'Kurang' ? 'selected' : '' }} data-en="Insufficient" data-id="Kurang">Insufficient</option>
                                    <option value="Lebih Bulan" {{ optional($kesehatan)->usiakehamilan == 'Lebih Bulan' ? 'selected' : '' }} data-en="Overdue" data-id="Lebih Bulan">Overdue</option>
                                </select>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="mb-3">
                            <div class="row">
                              <div class="mb-3">
                                <label for="prosespersalinan" class="form-label" data-en="Delivery Process" data-id="Proses Persalinan">Delivery Process</label>
                                <select class="form-select" id="prosespersalinan" name="prosespersalinan">
                                    <option value="" data-en="-- Select One --" data-id="-- Pilih Salah Satu --">-- Select One --</option>
                                    <option value="Persalinan Normal" {{ optional($kesehatan)->prosespersalinan == 'Persalinan Normal' ? 'selected' : '' }} data-en="Normal Delivery" data-id="Persalinan Normal">Normal Delivery</option>
                                    <option value="Persalinan Operasi" {{ optional($kesehatan)->prosespersalinan == 'Persalinan Operasi' ? 'selected' : '' }} data-en="Surgical Delivery" data-id="Persalinan Operasi">Surgical Delivery</option>
                                </select>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="col-md-12">
                          <div class="mb-3">
                            <div class="row">
                              <div class="mb-3">
                                <label for="Kondisi" class="form-label" data-en="Baby's Condition After Birth" data-id="Kondisi Bayi Setelah Lahir">Baby's Condition After Birth</label>
                                <div class="row">
                                  <div class="col-md-6">
                                    <label for="beratlahir" class="form-label" data-en="Birth Weight (kg)" data-id="Berat Lahir (kg)">Birth Weight (kg)</label>
                                    <input type="number" id="beratlahir" class="form-control" name="beratlahir" value="{{ $kesehatan->beratlahir ?? '' }}">
                                  </div>
                                  <div class="col-md-6">
                                    <label for="panjanglahir" class="form-label" data-en="Birth Length (cm)" data-id="Panjang Lahir (cm)">Birth Length (cm)</label>
                                    <input type="number" id="panjanglahir" class="form-control" name="panjanglahir" value="{{ $kesehatan->panjanglahir ?? '' }}">
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="mb-3">
                            <div class="row">
                              <div class="col-md-6">
                                <div class="mb-3">
                                  <label for="student_medicine" class="form-label" data-en="Are there any medicines regularly consumed by your child?" data-id="Apakah ada obat - obatan yang secara rutin dikonsumsi oleh ananda?">Are there any medicines regularly consumed by your child?</label>
                                </div>
                              </div>
                              <div class="col-md-6">
                                <div class="mb-5">
                                  <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="student_medicine" id="student_medicine_ya" value="ya" {{ (isset($kesehatan->student_medicine) && $kesehatan->student_medicine == 'ya') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="student_medicine_ya" data-en="Yes" data-id="Ya">Yes</label>
                                  </div>
                                  <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="student_medicine" id="student_medicine_tidak" value="tidak" {{ (isset($kesehatan->student_medicine) && $kesehatan->student_medicine == 'tidak') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="student_medicine_tidak" data-en="No" data-id="Tidak">No</label>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="mb-3">
                            <div class="row">
                              <div class="mb-3">
                                <label for="student_medicinedesc" class="form-label" data-en="If Yes, Please Explain:" data-id="Jika Ya, Jelaskan:">If Yes, Please Explain:</label>
                                <textarea name="student_medicinedesc" id="student_medicinedesc" rows="3" class="form-control w-100">{{ $kesehatan->student_medicinedesc ?? '' }}</textarea>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="row">
                        <div class="mt-4">
                          <strong data-en="Previous Medical History:" data-id="Riwayat Penyakit Dahulu:">Previous Medical History:</strong>
                          <hr>
                        </div>
                        <div class="col-md-6">
                          <div class="mb-3">
                            <div class="row">
                              <div class="col-md-6">
                                <div class="mb-3">
                                  <label for="surgery" class="form-label" data-en="Has your child ever had surgery?" data-id="Pernahkah ananda dioperasi">Has your child ever had surgery?</label>
                                </div>
                              </div>
                              <div class="col-md-6">
                                <div class="mb-5">
                                  <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="surgery" id="surgery_ya" value="ya" {{ (isset($kesehatan->surgery) && $kesehatan->surgery == 'ya') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="surgery_ya" data-en="Yes" data-id="Ya">Yes</label>
                                  </div>
                                  <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="surgery" id="surgery_tidak" value="tidak" {{ (isset($kesehatan->surgery) && $kesehatan->surgery == 'tidak') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="surgery_tidak" data-en="No" data-id="Tidak">No</label>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="mb-3">
                            <div class="row">
                              <div class="mb-3">
                                <label for="operasidesc" class="form-label" data-en="If Yes, Please Explain:" data-id="Jika Ya, Jelaskan:">If Yes, Please Explain:</label>
                                <textarea name="operasidesc" id="operasidesc" rows="3" class="form-control w-100">{{ $kesehatan->operasidesc ?? '' }}</textarea>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="mb-3">
                            <div class="row">
                              <div class="col-md-6">
                                <div class="mb-3">
                                  <label for="hospitalized" class="form-label" data-en="Has your child ever been hospitalized?" data-id="Pernahkah ananda dirawat dirumah sakit">Has your child ever been hospitalized?</label>
                                </div>
                              </div>
                              <div class="col-md-6">
                                <div class="mb-5">
                                  <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="hospitalized" id="hospitalized_ya" value="ya" {{ (isset($kesehatan->hospitalized) && $kesehatan->hospitalized == 'ya') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="hospitalized_ya" data-en="Yes" data-id="Ya">Yes</label>
                                  </div>
                                  <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="hospitalized" id="hospitalized_tidak" value="tidak" {{ (isset($kesehatan->hospitalized) && $kesehatan->hospitalized == 'tidak') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="hospitalized_tidak" data-en="No" data-id="Tidak">No</label>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="mb-3">
                            <div class="row">
                              <div class="mb-3">
                                <label for="rawatrumahsakitdesc" class="form-label" data-en="If Yes, Please Explain:" data-id="Jika Ya, Jelaskan:">If Yes, Please Explain:</label>
                                <textarea name="rawatrumahsakitdesc" id="rawatrumahsakitdesc" rows="3" class="form-control w-100">{{ $kesehatan->rawatrumahsakitdesc ?? '' }}</textarea>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="mb-3">
                            <div class="row">
                              <div class="col-md-6">
                                <div class="mb-3">
                                  <label for="previous_disease" class="form-label" data-en="Diseases previously suffered by your child" data-id="Penyakit yang pernah diderita oleh ananda sebelumnya">Diseases previously suffered by your child</label>
                                </div>
                              </div>
                              <div class="col-md-6">
                                <div class="mb-5">
                                  <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="previous_disease" id="previous_disease_ya" value="ya" {{ (isset($kesehatan->previous_disease) && $kesehatan->previous_disease == 'ya') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="previous_disease_ya" data-en="Yes" data-id="Ya">Yes</label>
                                  </div>
                                  <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="previous_disease" id="previous_disease_tidak" value="tidak" {{ (isset($kesehatan->previous_disease) && $kesehatan->previous_disease == 'tidak') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="previous_disease_tidak" data-en="No" data-id="Tidak">No</label>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="mb-3">
                            <div class="row">
                              <div class="mb-3">
                                <label for="penyakitanandadesc" class="form-label" data-en="If Yes, Please Explain:" data-id="Jika Ya, Jelaskan:">If Yes, Please Explain:</label>
                                <textarea name="penyakitanandadesc" id="penyakitanandadesc" rows="3" class="form-control w-100">{{ $kesehatan->penyakitanandadesc ?? '' }}</textarea>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="row">
                        <div class="mt-4">
                          <strong data-en="Family Medical History:" data-id="Riwayat Penyakit Keluarga:">Family Medical History:</strong>
                          <hr>
                        </div>
                        <div class="col-md-12">
                          <div class="mb-3">
                            <div class="row">
                              <div class="mb-3">
                               <textarea name="penyakitkeluarga" id="penyakitkeluarga" rows="3" class="form-control w-100" placeholder="Please describe family medical history" data-en-placeholder="Please describe family medical history" data-id-placeholder="Silakan jelaskan riwayat penyakit keluarga">{{ $kesehatan->penyakitkeluarga ?? '' }}</textarea>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="mt-4">
                        <div class="row">
                          <div class="col-md-12 text-end">
                            <button type="button" onclick="submitEdit()" id="btnhealth" class="btn btn-primary" data-en="Submit" data-id="Submit">Submit</button>
                          </div>
                        </div>
                      </div>
                    </form>
                  </div>
                </div>
              </div>
            </div>

            <div id="form-diri" style="display:none;">
              <div class="card shadow-lg rounded-3 mt-3">
                <div class="card-body p-4">
                  <form>
                    <div class="mt-4">
                      <strong data-en="A. Student Information" data-id="A. Keterangan Calon Peserta Didik">A. Student Information</strong>
                      <hr>
                      @csrf
                      <div class="row">
                        <div class="col-md-6">
                          <div class="mb-3">
                            <label for="nik" class="form-label">NIK</label>
                            <input type="text" class="form-control" id="nik" name="nik" value="{{ $student->nik ?? '' }}">
                          </div>
                          <div class="mb-3">
                            <label for="nama" class="form-label" data-en="Student Name" data-id="Nama Siswa">Student Name</label>
                            <input type="text" class="form-control" id="nama" name="nama" value="{{ $student->nama_siswa ?? '' }}">
                          </div>
                          <div class="mb-3">
                            <label for="nama_panggilan" class="form-label" data-en="Nickname" data-id="Nama Panggilan">Nickname</label>
                            <input type="text" class="form-control" id="nama_panggilan" name="nama_panggilan" value="{{ $student->nama_panggilan ?? '' }}">
                          </div>
                          <div class="mb-3">
                            <label for="gender" class="form-label" data-en="Gender" data-id="Jenis Kelamin">Gender</label>
                            <select class="form-select" id="gender" name="gender">
                              <option value="Laki-laki" {{ $student->gender == 'Laki-laki' ? 'selected' : '' }} data-en="Male" data-id="Laki-laki">Male</option>
                              <option value="Perempuan" {{ $student->gender == 'Perempuan' ? 'selected' : '' }} data-en="Female" data-id="Perempuan">Female</option>
                            </select>
                          </div>
                          <div class="mb-3">
                            <label for="tempat_lahir" class="form-label" data-en="Place of Birth" data-id="Tempat Lahir">Place of Birth</label>
                            <input type="text" class="form-control" id="tempat_lahir" name="tempat_lahir" value="{{ $student->tempat_lahir ?? '' }}">
                          </div>
                          <div class="mb-3">
                            <label for="berat_badan" class="form-label" data-en="Weight (kg)" data-id="Berat Badan (kg)">Weight (kg)</label>
                            <input type="number" class="form-control" id="berat_badan" name="berat_badan" value="{{ $student->berat_badan ?? '' }}">
                          </div>
                          <div class="mb-3">
                            <label for="lingkar_kepala" class="form-label" data-en="Head Circumference (cm)" data-id="Lingkar Kepala (cm)">Head Circumference (cm)</label>
                            <input type="number" class="form-control" id="lingkar_kepala" name="lingkar_kepala" value="{{ $student->berat_badan ?? '' }}">
                          </div>
                          <div class="mb-3">
                            <label for="anak_ke" class="form-label" data-en="Child Number" data-id="Anak Ke">Child Number</label>
                            <input type="number" class="form-control" id="anak_ke" name="anak_ke" value="{{ $student->anak_ke ?? '' }}">
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="mb-3">
                            <label for="sekolah" class="form-label" data-en="School" data-id="Sekolah">School</label>
                            <select name="sekolah" id="sekolah" class="form-control">
                              <option value="" data-en="Select School" data-id="Pilih Sekolah">Select School</option>
                              @foreach($branches as $branch)
                                <option value="{{ $branch->id }}" {{ $student->sekolah == $branch->id ? 'selected' : '' }}>{{ $branch->title }}</option>
                              @endforeach
                            </select>
                          </div>
                          <div class="mb-3">
                            <label for="jenjang" class="form-label" data-en="Level" data-id="Jenjang">Level</label>
                            <select name="jenjang" id="jenjang" class="form-select">
                              <option value="" data-en="Select Level" data-id="Pilih Jenjang">Select Level</option>
                              @foreach($jenjangs as $jenjang)
                                <option value="{{ $jenjang->id }}" {{ $student->jenjang?->id == $jenjang->id ? 'selected' : '' }}>{{ $jenjang->nama }}</option>
                              @endforeach
                            </select>
                          </div>
                          <div class="mb-3">
                            <label for="asal_sekolah" class="form-label" data-en="Previous School" data-id="Asal Sekolah">Previous School</label>
                            <input type="text" class="form-control" id="asal_sekolah" name="asal_sekolah" value="{{ $student->asal_sekolah ?? '' }}">
                          </div>
                          <div class="mb-3">
                            <label for="agama" class="form-label" data-en="Religion" data-id="Agama">Religion</label>
                            <select id="agama" class="form-select">
                              <option value="" data-en="Select Religion" data-id="Pilih Agama">Select Religion</option>
                              <option value="islam" {{ $student->agama == 'islam' ? 'selected' : '' }} data-en="Islam" data-id="Islam">Islam</option>
                              <option value="kristen" {{ $student->agama == 'kristen' ? 'selected' : '' }} data-en="Christian" data-id="Kristen">Christian</option>
                              <option value="katolik" {{ $student->agama == 'katolik' ? 'selected' : '' }} data-en="Catholic" data-id="Katolik">Catholic</option>
                              <option value="hindu" {{ $student->agama == 'hindu' ? 'selected' : '' }} data-en="Hindu" data-id="Hindu">Hindu</option>
                              <option value="budha" {{ $student->agama == 'budha' ? 'selected' : '' }} data-en="Buddhist" data-id="Budha">Buddhist</option>
                              <option value="lainnya" {{ $student->agama == 'lainnya' ? 'selected' : '' }} data-en="Others" data-id="Lainnya">Others</option>
                            </select>
                          </div>
                          <div class="mb-3">
                            <label for="tanggal_lahir" class="form-label" data-en="Date of Birth" data-id="Tanggal Lahir">Date of Birth</label>
                            <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir" value="{{ $student->tanggal_lahir ?? '' }}">
                          </div>
                          <div class="mb-3">
                            <label for="tinggi_badan" class="form-label" data-en="Height (cm)" data-id="Tinggi Badan (cm)">Height (cm)</label>
                            <input type="text" class="form-control" id="tinggi_badan" name="tinggi_badan" value="{{ $student->tinggi_badan ?? '' }}">
                          </div>
                          <div class="mb-3">
                            <label for="status_anak" class="form-label" data-en="Child Status" data-id="Status Anak">Child Status</label>
                            <select name="status_anak" id="status_anak" class="form-control">
                              <option value="" data-en="== Select One ==" data-id="== Pilih Salah Satu ==">== Select One ==</option>
                              <option value="Kandung" data-en="Biological" data-id="Kandung">Biological</option>
                              <option value="Tiri" data-en="Step" data-id="Tiri">Step</option>
                              <option value="Angkat" data-en="Adopted" data-id="Angkat">Adopted</option>
                            </select>
                          </div>
                          <div class="mb-3">
                            <label for="foto_kartu_keluarga" class="form-label" data-en="Family Card Photo" data-id="Foto Kartu Keluarga">Family Card Photo</label>
                            <input type="file" class="form-control" id="foto_kartu_keluarga" name="foto_kartu_keluarga" value="">
                          </div>
                        </div>
                      </div>
                      <div class="row">
                        <div class="col-md-4">
                          <div class="mb-3">
                            <label for="saudara_kandung" class="form-label" data-en="Number of Biological Siblings" data-id="Jumlah Saudara Kandung">Number of Biological Siblings</label>
                            <input type="number" class="form-control" id="saudara_kandung" name="saudara_kandung" value="{{ $student->jmlh_kandung ?? '' }}">
                          </div>
                          <div class="mb-3">
                            <label for="saudara_tiri" class="form-label" data-en="Number of Step Siblings" data-id="Jumlah Saudara Tiri">Number of Step Siblings</label>
                            <input type="number" class="form-control" id="saudara_tiri" name="saudara_tiri" value="{{ $student->jmlh_tiri ?? '' }}">
                          </div>
                          <div class="mb-3">
                            <label for="saudara_angkat" class="form-label" data-en="Number of Adopted Siblings" data-id="Jumlah Saudara Angkat">Number of Adopted Siblings</label>
                            <input type="number" class="form-control" id="saudara_angkat" name="saudara_angkat" value="{{ $student->jmlh_angkat ?? '' }}">
                          </div>
                        </div>
                        <div class="col-md-4">
                          <div class="mb-3">
                            <label for="adik_kandung" class="form-label" data-en="Number of Younger Siblings" data-id="Jumlah Adik">Number of Younger Siblings</label>
                            <input type="number" class="form-control" id="adik_kandung" name="adik_kandung" value="{{ $student->adik_kandung ?? '' }}">
                          </div>
                          <div class="mb-3">
                            <label for="adik_tiri" class="form-label" data-en="Number of Younger Siblings" data-id="Jumlah Adik">Number of Younger Siblings</label>
                            <input type="number" class="form-control" id="adik_tiri" name="adik_tiri" value="{{ $student->adik_tiri ?? '' }}">
                          </div>
                          <div class="mb-3">
                            <label for="adik_angkat" class="form-label" data-en="Number of Younger Siblings" data-id="Jumlah Adik">Number of Younger Siblings</label>
                            <input type="number" class="form-control" id="adik_angkat" name="adik_angkat" value="{{ $student->adik_angkat ?? '' }}">
                          </div>
                        </div>
                        <div class="col-md-4">
                          <div class="mb-3">
                            <label for="kakak_kandung" class="form-label" data-en="Number of Older Siblings" data-id="Jumlah Kakak">Number of Older Siblings</label>
                            <input type="number" class="form-control" id="kakak_kandung" name="kakak_kandung" value="{{ $student->kakak_kandung ?? '' }}">
                          </div>
                          <div class="mb-3">
                            <label for="kakak_tiri" class="form-label" data-en="Number of Older Siblings" data-id="Jumlah Kakak">Number of Older Siblings</label>
                            <input type="number" class="form-control" id="kakak_tiri" name="kakak_tiri" value="{{ $student->kakak_tiri ?? '' }}">
                          </div>
                          <div class="mb-3">
                            <label for="kakak_angkat" class="form-label" data-en="Number of Older Siblings" data-id="Jumlah Kakak">Number of Older Siblings</label>
                            <input type="number" class="form-control" id="kakak_angkat" name="kakak_angkat" value="{{ $student->kakak_angkat ?? '' }}">
                          </div>
                        </div>
                        <div class="col-md-12">
                          <div class="mb-3">
                            <label for="alamat" class="form-label" data-en="Address" data-id="Alamat">Address</label>
                            <textarea class="form-control" id="alamat" name="alamat">{{ $student->alamat ?? '' }}</textarea>
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="mb-3">
                            <label for="bahasa_pengantar" class="form-label" data-en="Language of Instruction" data-id="Bahasa Pengantar">Language of Instruction</label>
                            <input type="text" class="form-control" id="bahasa_pengantar" name="bahasa_pengantar" value="{{ $student->bahasa_pengantar ?? '' }}">
                          </div>
                          <div class="mb-3">
                            <label for="tinggal_dengan" class="form-label" data-en="Living With" data-id="Tinggal Dengan">Living With</label>
                            <input type="text" class="form-control" id="tinggal_dengan" name="tinggal_dengan" value="{{ $student->tinggal_dengan ?? '' }}">
                          </div>
                          <div class="mb-5">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" value="{{ $student->email ?? '' }}">
                          </div>
                          <div class="mb-5">
                            <div class="row">
                              <div class="col-md-6">
                                <div class="mb-3">
                                  <label for="absenschool" class="form-label" data-en="Has the student ever been out of school?" data-id="Apakah siswa pernah tidak bersekolah?">Has the student ever been out of school?</label>
                                </div>
                              </div>
                              <div class="col-md-6">
                                <div class="mb-3">
                                  <input type="radio" id="absenschool_ya" name="absenschool" value="ya" {{ $student->absenschool == 'ya' ? 'checked' : '' }}>
                                  <label for="absenschool_ya" class="form-label" data-en="Yes" data-id="Ya">Yes</label>
                                  <input type="radio" id="absenschool_tidak " name="absenschool" value="tidak" {{ $student->absenschool == 'tidak' ? 'checked' : '' }}>
                                  <label for="absenschool_tidak" class="form-label" data-en="No" data-id="Tidak">No</label>
                                </div>
                              </div>
                            </div>
                          </div>
                          <div class="mb-3">
                            <div class="row">
                              <div class="col-md-6">
                                <div class="mb-3">
                                  <label for="terapi" class="form-label" data-en="Has the student ever undergone special therapy related to physical/behavioral difficulties?" data-id="Apakah siswa pernah menjalani terapi khusus sehubungan dengan hambatan fisik/tingkah laku?">Has the student ever undergone special therapy related to physical/behavioral difficulties?</label>
                                </div>
                              </div>
                              <div class="col-md-6">
                                <div class="mb-3">
                                  <input type="radio" id="terapi_ya" name="terapi" value="ya" {{ $student->terapi == 'ya' ? 'checked' : '' }}>
                                  <label for="terapi_ya" class="form-label" data-en="Yes" data-id="Ya">Yes</label>
                                  <input type="radio" id="terapi_tidak" name="terapi" value="tidak" {{ $student->terapi == 'tidak' ? 'checked' : '' }}>
                                  <label for="terapi_tidak" class="form-label" data-en="No" data-id="Tidak">No</label>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="mb-3">
                            <label for="bahasa_lain" class="form-label" data-en="Other Language" data-id="Bahasa Lain">Other Language</label>
                            <input type="text" class="form-control" id="bahasa_lain" name="bahasa_lain" value="{{ $student->bahasa_lain ?? '' }}">
                          </div>
                          <div class="mb-3">
                            <label for="jarak_sekolah" class="form-label" data-en="Distance to School (Meters)" data-id="Jarak Sekolah (Meter)">Distance to School (Meters)</label>
                            <input type="number" class="form-control" id="jarak_sekolah" name="jarak_sekolah" value="{{ $student->jarak_sekolah ?? '' }}">
                          </div>
                          <div class="mb-3">
                            <label for="no_hp" class="form-label" data-en="Phone Number" data-id="No HP">Phone Number</label>
                            <input type="text" class="form-control" id="no_hp" name="no_hp" value="{{ $student->no_hp ?? '' }}">
                          </div>
                          <div class="mb-3">
                            <label for="absenschooldesc" class="form-label" data-en="If Yes, how long and what was the reason?" data-id="Jika Ya, Berapa lama dan alasannya apa?">If Yes, how long and what was the reason?</label>
                            <textarea class="form-control" id="absenschooldesc" name="absenschooldesc">{{ $student->absenschooldesc ?? '' }}</textarea>
                          </div>
                          <div class="mb-3">
                            <label for="terapidesc" class="form-label" data-en="If Yes, what type of therapy?" data-id="Jika Ya, Apakah jenis terapinya??">If Yes, what type of therapy?</label>
                            <textarea class="form-control" id="terapidesc" name="terapidesc">{{ $student->terapidesc ?? '' }}</textarea>
                          </div>
                        </div>
                    </div>
                    <div class="mt-4">
                      <strong data-en="B. Biological Parents Information" data-id="B. Keterangan Orang Tua Kandung">B. Biological Parents Information</strong>
                      <hr>
                      <div class="row">
                        <div class="col-md-6">
                          <span data-en="Full Name" data-id="Nama Lengkap">Full Name</span>
                          <div class="row">
                            <div class="col-md-6">
                              <div class="mb-3">
                                <label for="ayah" class="form-label" data-en="A. Father" data-id="A. Ayah">A. Father</label>
                              </div>
                              <div class="mb-3">
                                <label for="ibu" class="form-label" data-en="B. Mother" data-id="B. Ibu">B. Mother</label>
                              </div>
                            </div>
                            <div class="col-md-6">
                              <div class="mb-3">
                                <input type="text" class="form-control" id="ayah" name="ayah" value="{{ $parent->father_name ?? '' }}">
                              </div>
                              <div class="mb-3">
                                <input type="text" class="form-control" id="ibu" name="ibu" value="{{ $parent->mother_name ?? '' }}">
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="col-md-6">
                          <span data-en="Place, Date of Birth" data-id="Tempat, Tanggal Lahir">Place, Date of Birth</span>
                          <div class="row">
                            <div class="col-md-6">
                              <div class="mb-3">
                                <input type="text" class="form-control" id="tempat_lahir_ayah" name="tempat_lahir_ayah" value="{{ $parent->tmptlahir_ayah ?? '' }}" data-en-placeholder="Father's Place of Birth" data-id-placeholder="Tempat Lahir Ayah" placeholder="Father's Place of Birth">
                              </div>
                              <div class="mb-3">
                                <input type="text" class="form-control" id="tempat_lahir_ibu" name="tempat_lahir_ibu" value="{{ $parent->tmptlahir_ibu ?? '' }}" data-en-placeholder="Mother's Place of Birth" data-id-placeholder="Tempat Lahir Ibu" placeholder="Mother's Place of Birth">
                              </div>
                            </div>
                            <div class="col-md-6">
                              <div class="mb-3">
                                <input type="date" class="form-control" id="tanggal_lahir_ayah" name="tanggal_lahir_ayah" value="{{ $parent->tgllahir_ayah ?? '' }}">
                              </div>
                              <div class="mb-3">
                                <input type="date" class="form-control" id="tanggal_lahir_ibu" name="tanggal_lahir_ibu" value="{{ $parent->tgllahir_ibu ?? '' }}">
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="col-md-6">
                          <span data-en="Occupation" data-id="Pekerjaan">Occupation</span>
                          <div class="mb-3">
                            <div class="row">
                              <div class="col-md-6">
                                <div class="mb-3">
                                  <label for="pekerjaan_ayah" class="form-label" data-en="A. Father" data-id="A. Ayah">A. Father</label>
                                </div>
                                <div class="mb-3">
                                  <label for="pekerjaan_ibu" class="form-label" data-en="B. Mother" data-id="B. Ibu">B. Mother</label>
                                </div>
                              </div>
                              <div class="col-md-6">
                                <div class="mb-3">
                                  <input type="text" class="form-control" id="pekerjaan_ayah" name="pekerjaan_ayah" value="{{ $parent->pekerjaan_ayah ?? '' }}">
                                </div>
                                <div class="mb-3">
                                  <input type="text" class="form-control" id="pekerjaan_ibu" name="pekerjaan_ibu" value="{{ $parent->pekerjaan_ibu ?? '' }}">
                                </div>
                              </div>
                            </div>
                          </div>
                          <div class="mb-3">
                            <label for="penghasilan_ortu" class="form-label" data-en="Monthly Income" data-id="Penghasilan Perbulan">Monthly Income</label>
                            <div class="row">
                              <div class="col-md-6">
                                <div class="mb-3">
                                  <label for="penghasilan_ayah" class="form-label" data-en="A. Father" data-id="A. Ayah">A. Father</label>
                                </div>
                                <div class="mb-3">
                                  <label for="penghasilan_ibu" class="form-label" data-en="B. Mother" data-id="B. Ibu">B. Mother</label>
                                </div>
                              </div>
                              <div class="col-md-6">
                                <div class="mb-3">
                                  <input type="number" class="form-control" id="penghasilan_ayah" name="penghasilan_ayah" value="{{ $parent->penghasilan_ayah ?? '' }}">
                                </div>
                                <div class="mb-3">
                                  <input type="number" class="form-control" id="penghasilan_ibu" name="penghasilan_ibu" value="{{ $parent->penghasilan_ibu ?? '' }}">
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="mb-3">
                            <label for="alamat_ortu" class="form-label" data-en="Parents' Address" data-id="Alamat Orang Tua">Parents' Address</label>
                            <textarea name="alamat_ortu" id="alamat_ortu" cols="30" rows="3" class="form-control">{{ $parent->alamat ?? '' }}</textarea>
                          </div>
                          <div class="mb-3">
                            <label for="keterangan_ortu" class="form-label" data-en="Information" data-id="Keterangan">Information</label>
                            <div class="row">
                              <div class="col-md-6">
                                <div class="mb-3">
                                  <label for="keterangan_ayah" class="form-label" data-en="A. Father" data-id="A. Ayah">A. Father</label>
                                </div>
                                <div class="mb-3">
                                  <label for="keterangan_ibu" class="form-label" data-en="B. Mother" data-id="B. Ibu">B. Mother</label>
                                </div>
                              </div>
                              <div class="col-md-6">
                                <div class="mb-3">
                                  <input type="text" class="form-control" id="keterangan_ayah" name="keterangan_ayah" data-en-placeholder="Still Alive/Passed Away Year" data-id-placeholder="Masih Ada/Meninggal Tahun" placeholder="Still Alive/Passed Away Year" value="{{ $parent->ket_ayah ?? '' }}">
                                </div>
                                <div class="mb-3">
                                  <input type="text" class="form-control" id="keterangan_ibu" data-en-placeholder="Still Alive/Passed Away Year" data-id-placeholder="Masih Ada/Meninggal Tahun" placeholder="Still Alive/Passed Away Year" name="keterangan_ibu" value="{{ $parent->ket_ibu ?? '' }}">
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="col-md-12">
                          <div class="mb-3">
                            <label for="dokumen_ortu" class="form-label" data-en="Documents" data-id="Dokumen">Documents</label>
                            <div class="row">
                              <div class="col-md-3">
                                <div class="mb-3">
                                  <label for="ktp_ayah" class="form-label" data-en="A. Father's ID Card" data-id="A. KTP Ayah">A. Father's ID Card</label>
                                </div>
                                <div class="mb-3">
                                  <label for="ktp_ibu" class="form-label" data-en="B. Mother's ID Card" data-id="B. KTP Ibu">B. Mother's ID Card</label>
                                </div>
                              </div>
                              <div class="col-md-9">
                                <div class="mb-3">
                                  <input type="file" class="form-control" id="ktp_ayah" name="ktp_ayah">
                                </div>
                                <div class="mb-3">
                                  <input type="file" class="form-control" id="ktp_ibu" name="ktp_ibu">
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="mt-4">
                      <strong data-en="C. Guardian Information (Optional)" data-id="C. Keterangan Wali (Opsional)">C. Guardian Information (Optional)</strong>
                      <hr>
                      <div class="row">
                        <div class="col-md-6">
                          <div class="mb-3">
                            <label for="nama_wali" class="form-label" data-en="Full Name" data-id="Nama Lengkap">Full Name</label>
                            <input type="text" class="form-control" id="nama_wali" name="nama_wali" value="{{ $parent->nama_wali ?? '' }}">
                          </div>
                          <div class="mb-3">
                            <label for="tmptlahir_wali" class="form-label" data-en="Place of Birth" data-id="Tempat Lahir">Place of Birth</label>
                            <input type="text" class="form-control" id="tmptlahir_wali" name="tmptlahir_wali" value="{{ $parent->tmptlahir_wali ?? '' }}">
                          </div>
                          <div class="mb-3">
                            <label for="agama_wali" class="form-label" data-en="Religion" data-id="Agama">Religion</label>
                            <select class="form-select" id="agama_wali" name="agama_wali">
                              <option value="">Pilih Agama</option>
                              <option value="Islam" {{ ($parent->agama ?? '') == 'Islam' ? 'selected' : '' }}>Islam</option>
                              <option value="Kristen" {{ ($parent->agama ?? '') == 'Kristen' ? 'selected' : '' }}>Kristen</option>
                              <option value="Hindu" {{ ($parent->agama ?? '') == 'Hindu' ? 'selected' : '' }}>Hindu</option>
                              <option value="Buddha" {{ ($parent->agama ?? '') == 'Buddha' ? 'selected' : '' }}>Buddha</option>
                            </select>
                          </div>

                          <div class="mb-3">
                            <label for="alamat_wali" class="form-label" data-en="Address" data-id="Alamat">Address</label>
                            <textarea class="form-control" id="alamat_wali" name="alamat_wali">{{ $parent->alamat_wali ?? '' }}</textarea>
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="mb-3">
                            <label for="gender_wali" class="form-label" data-en="Gender" data-id="Jenis Kelamin">Gender</label>
                            <select class="form-select" id="gender_wali" name="gender_wali">
                              <option value="" data-en="Select Gender" data-id="Pilih Jenis Kelamin">Select Gender</option>
                              <option value="Laki-laki" {{ ($parent->gender ?? '') == 'Laki-laki' ? 'selected' : '' }} data-en="Male" data-id="Laki-laki">Male</option>
                              <option value="Perempuan" {{ ($parent->gender ?? '') == 'Perempuan' ? 'selected' : '' }} data-en="Female" data-id="Perempuan">Female</option>
                            </select>
                          </div>
                          <div class="mb-3">
                            <label for="tgllahir_wali" class="form-label" data-en="Date of Birth" data-id="Tanggal Lahir">Date of Birth</label>
                            <input type="date" class="form-control" id="tgllahir_wali" name="tgllahir_wali" value="{{ $parent->tgllahir_wali ?? '' }}">
                          </div>
                          <div class="mb-3">
                            <label for="pekerjaan_wali" class="form-label" data-en="Occupation" data-id="Pekerjaan">Occupation</label>
                            <input type="text" class="form-control" id="pekerjaan_wali" name="pekerjaan_wali" value="{{ $parent->pekerjaan_wali ?? '' }}">
                          </div>
                          <div class="mb-3">
                            <label for="penghasilan_wali" class="form-label" data-en="Income" data-id="Penghasilan">Income</label>
                            <input type="text" class="form-control" id="penghasilan_wali" name="penghasilan_wali" value="{{ $parent->penghasilan_wali ?? '' }}">
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="mt-4">
                      <div class="row">
                        <div class="col-md-12 text-end">
                          <button type="button" id="btnSubmit" onclick="submitForm()" class="btn btn-primary" data-en="Submit" data-id="Submit">Submit</button>
                        </div>
                      </div>
                    </div>
                  </form>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <script>

      let currentLanguage = 'en';

    function switchLanguage(lang) {
      currentLanguage = lang;
      
      // Update button styles
      document.getElementById('btn-id').classList.toggle('btn-primary', lang === 'id');
      document.getElementById('btn-id').classList.toggle('btn-outline-primary', lang !== 'id');
      document.getElementById('btn-en').classList.toggle('btn-primary', lang === 'en');
      document.getElementById('btn-en').classList.toggle('btn-outline-primary', lang !== 'en');
      
      // Update all text elements with data-en and data-id attributes
      const elements = document.querySelectorAll('[data-en][data-id]');
      elements.forEach(element => {
        const text = element.getAttribute(`data-${lang}`);
        if (text) {
          if (element.tagName === 'INPUT' || element.tagName === 'TEXTAREA') {
            element.placeholder = text;
          } else {
            element.textContent = text;
          }
        }
      });

      // Update select options and placeholders
      updateSelectOptions(lang);
      updatePlaceholders(lang);
    }

    function updateSelectOptions(lang) {
      const selects = document.querySelectorAll('select option[data-en][data-id]');
      selects.forEach(option => {
        const text = option.getAttribute(`data-${lang}`);
        if (text) {
          option.textContent = text;
        }
      });
    }

    function updatePlaceholders(lang) {
      const placeholderElements = document.querySelectorAll('[data-en-placeholder][data-id-placeholder]');
      placeholderElements.forEach(element => {
        const placeholder = element.getAttribute(`data-${lang}-placeholder`);
        if (placeholder) {
          element.placeholder = placeholder;
        }
      });
    }
    
    $(document).ready(function() {
      $('#btnRefresh').on('click', function() {
        $('#captchaCode').attr('src', '/captcha/flat?' + Math.random());
      });
    })
      function showOnlyForm(type) {
        if(type === 'diri') {
          document.getElementById('form-diri').style.display = 'block';
          document.getElementById('form-kesehatan').style.display = 'none';
        } else if(type === 'kesehatan') {
          document.getElementById('form-diri').style.display = 'none';
          document.getElementById('form-kesehatan').style.display = 'block';
        }
      }

      function submitForm(){
        let btn = $("#btnSubmit");
        btn.prop("disabled", true).html('<i class="fa fa-spinner fa-spin"></i> Loading...');
        let formData = new FormData();
        formData.append('nik', $('#nik').val());
        formData.append('nama_siswa', $('#nama').val());
        formData.append('nama_panggilan', $('#nama_panggilan').val());
        formData.append('gender', $('#gender').val());
        formData.append('tempat_lahir', $('#tempat_lahir').val());
        formData.append('berat_badan', $('#berat_badan').val());
        formData.append('lingkar_kepala', $('#lingkar_kepala').val());
        formData.append('anak_ke', $('#anak_ke').val());
        formData.append('sekolah', $('#sekolah').val());
        formData.append('jenjang', $('#jenjang').val());
        formData.append('asal_sekolah', $('#asal_sekolah').val());
        formData.append('agama', $('#agama').val());
        formData.append('tanggal_lahir', $('#tanggal_lahir').val());
        formData.append('tinggi_badan', $('#tinggi_badan').val());
        formData.append('status_anak', $('#status_anak').val());
        formData.append('foto_kartu_keluarga', $('#foto_kartu_keluarga')[0].files[0]);
        formData.append('saudara_kandung', $('#saudara_kandung').val());
        formData.append('saudara_tiri', $('#saudara_tiri').val());
        formData.append('saudara_angkat', $('#saudara_angkat').val());
        formData.append('adik_kandung', $('#adik_kandung').val());
        formData.append('adik_tiri', $('#adik_tiri').val());
        formData.append('adik_angkat', $('#adik_angkat').val());
        formData.append('kakak_kandung', $('#kakak_kandung').val());
        formData.append('kakak_tiri', $('#kakak_tiri').val());
        formData.append('kakak_angkat', $('#kakak_angkat').val());
        formData.append('alamat', $('#alamat').val());
        formData.append('bahasa_pengantar', $('#bahasa_pengantar').val());
        formData.append('tinggal_dengan', $('#tinggal_dengan').val());
        formData.append('email', $('#email').val());
        formData.append('absenschool', $('input[name=absenschool]:checked').val());
        formData.append('terapi', $('input[name=terapi]:checked').val());
        formData.append('absenschooldesc', $('#absenschooldesc').val());
        formData.append('terapidesc', $('#terapidesc').val());
        formData.append('bahasa_lain', $('#bahasa_lain').val());
        formData.append('jarak_sekolah', $('#jarak_sekolah').val());
        formData.append('no_hp', $('#no_hp').val());
        formData.append('ayah', $('#ayah').val());
        formData.append('ibu', $('#ibu').val());
        formData.append('tempat_lahir_ayah', $('#tempat_lahir_ayah').val());
        formData.append('tempat_lahir_ibu', $('#tempat_lahir_ibu').val());
        formData.append('tanggal_lahir_ayah', $('#tanggal_lahir_ayah').val());
        formData.append('tanggal_lahir_ibu', $('#tanggal_lahir_ibu').val());
        formData.append('pekerjaan_ayah', $('#pekerjaan_ayah').val());
        formData.append('pekerjaan_ibu', $('#pekerjaan_ibu').val());
        formData.append('penghasilan_ayah', $('#penghasilan_ayah').val());
        formData.append('penghasilan_ibu', $('#penghasilan_ibu').val());
        formData.append('alamat_ortu', $('#alamat_ortu').val());
        formData.append('keterangan_ayah', $('#keterangan_ayah').val());
        formData.append('keterangan_ibu', $('#keterangan_ibu').val());
        formData.append('ktp_ayah', $('#ktp_ayah')[0].files[0]);
        formData.append('ktp_ibu', $('#ktp_ibu')[0].files[0]);
        formData.append('nama_wali', $('#nama_wali').val());
        formData.append('tmptlahir_wali', $('#tmptlahir_wali').val());
        formData.append('agama_wali', $('#agama_wali').val());
        formData.append('alamat_wali', $('#alamat_wali').val());
        formData.append('gender_wali', $('#gender_wali').val());
        formData.append('tgllahir_wali', $('#tgllahir_wali').val());
        formData.append('pekerjaan_wali', $('#pekerjaan_wali').val());
        formData.append('penghasilan_wali', $('#penghasilan_wali').val());

        $.ajax({
          url: "{{ route('user.form.update') }}",
          type: "POST",
          data: formData,
          contentType: false,
          processData: false,
          headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
          },
          success: function(response) {
            if (response.code == 001){
              toastr.success(response.message);
              setTimeout(function(){
                  location.reload();
              }, 1500);
            } else {
              toastr.error(response.message);
              btn.prop("disabled", false).html('Submit');
            }
          }, error: function(xhr) {
            toastr.error('An error occurred while sending data.');
            btn.prop("disabled", false).html('Submit');
          }
        })
      }

      function submitEdit(){
        let btn = $("#btnhealth");
        btn.prop("disabled", true).html('<i class="fa fa-spinner fa-spin"></i> Loading...');
        let data = {
          nama_darurat: $('#nama_darurat').val(),
          nama_darurat2: $('#nama_darurat2').val(),
          no_telp_darurat: $('#no_telp_darurat').val(),
          no_telp_darurat2: $('#no_telp_darurat2').val(),
          dokter1: $('#dokter1').val(),
          dokter2: $('#dokter2').val(),
          rumah_sakit1: $('#rumah_sakit1').val(),
          rumah_sakit2: $('#rumah_sakit2').val(),
          bcg: $('input[name="bcg"]:checked').val(),
          hepatitis_a: $('input[name="hepatitis_a"]:checked').val(),
          hepatitis_b: $('input[name="hepatitis_b"]:checked').val(),
          dpt: $('input[name="dpt"]:checked').val(),
          polio: $('input[name="polio"]:checked').val(),
          mmr: $('input[name="mmr"]:checked').val(),
          influenza: $('input[name="influenza"]:checked').val(),
          campak: $('input[name="campak"]:checked').val(),
          lainnya: $('#lainnya').val(),
          alergi_makanan: $('input[name="alergi_makanan"]:checked').val(),
          alergi_obat: $('input[name="alergi_obat"]:checked').val(),
          alergi_lain: $('input[name="alergi_lain"]:checked').val(),
          kacamata: $('input[name="kacamata"]:checked').val(),
          alat_dengar:$('input[name="alat_dengar"]:checked').val(),
          alergidesc: $('#alergidesc').val(),
          golongan_darah: $('#golongan_darah').val(),
          leftEyeglasses: $('#leftEyeglasses').val(),
          rightEyeglasses: $('#rightEyeglasses').val(),
          leftHearing: $('#leftHearing').val(),
          rightHearing: $('#rightHearing').val(),
          konsumsi_obat: $('input[name="konsumsi_obat"]:checked').val(),
          penyakit_kehamilan: $('input[name="penyakit_kehamilan"]:checked').val(),
          konsumsiobat_desc: $('#konsumsiobat_desc').val(),
          penyakit_kehamilan_desc: $('#penyakit_kehamilan_desc').val(),
          usiakehamilan: $('#usiakehamilan').val(),
          prosespersalinan: $('#prosespersalinan').val(),
          beratlahir: $('#beratlahir').val(),
          panjanglahir: $('#panjanglahir').val(),
          student_medicine: $('input[name="student_medicine"]:checked').val(),
          student_medicinedesc: $('#student_medicinedesc').val(),
          surgery: $('input[name="surgery"]:checked').val(),
          operasidesc: $('#operasidesc').val(),
          hospitalized: $('input[name="hospitalized"]:checked').val(),
          rawatrumahsakitdesc: $('#rawatrumahsakitdesc').val(),
          previous_disease: $('input[name="previous_disease"]:checked').val(),
          penyakitanandadesc: $('#penyakitanandadesc').val(),
          penyakitkeluarga: $('#penyakitkeluarga').val(),
        };

        // console.log(data);        // tampilkan objek lengkap
        // console.table(data);  

        const optionalFields = [
          'nama_darurat2', 
          'no_telp_darurat2', 
          'dokter2', 
          'rumah_sakit2',
          'lainnya',
          'alergidesc',
          'konsumsiobat_desc',
          'penyakit_kehamilan_desc',
          'student_medicinedesc',
          'operasidesc',
          'rawatrumahsakitdesc',
          'penyakitanandadesc',
          'penyakitkeluarga'
        ];

        for (const [key, value] of Object.entries(data)) {
            if (optionalFields.includes(key)) continue; // skip validasi opsional

            if (value === "" || value === null || value === undefined) {
                let label = key.replace(/_/g, " ").toUpperCase();
                toastr.info("Field '" + label + "' is required!");
                btn.prop("disabled", false).html('Submit');
                return;
            }
        }

        $.ajax({
          url: "{{ route('user.health.update')}}",
          type: "POST",
          data: data,
          headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
          },
          success: function(response) {
            if (response.code == 001){
              toastr.success(response.message);
              setTimeout(function(){
                  location.reload();
              }, 1500);
            } else {
              toastr.error(response.message);
              btn.prop("disabled", false).html('Submit');
            }
          }, error: function(xhr) {
            toastr.error('An error occurred while sending data.');
            btn.prop("disabled", false).html('Submit');
          }
        })
      }
    </script>
  </section>
@endsection
