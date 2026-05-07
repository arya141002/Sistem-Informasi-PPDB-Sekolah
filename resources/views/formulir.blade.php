<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Formulir Pendaftaran</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
  <style>
    @media print {
      @page {
        size: 210mm 330mm; /* F4 paper size */
        margin: 20mm;
      }
    }
    
    body {
      font-size: 12pt;
      margin: 20px;
    }
    .kop {
      text-align: center;
      border-bottom: 2px solid #000;
      margin-bottom: 10px;
      padding-bottom: 10px;
    }
    .kop img {
      height: 80px;
      float: left;
      margin-right: 15px;
    }
    .kop h1, .kop h4, .kop p {
      margin: 0;
    }
    .form-label {
      font-weight: 600;
    }
  </style>
</head>
<body>

<div class="container">

    <!-- KOP -->
    <div class="kop" style="text-align: center">
        <img src="data:image/png;base64,{{ base64_encode(file_get_contents($imagepath)) }}" alt="Logo" style="height:40px;">
        <br><br>
    </div>

    <!-- SURAT PENGANTAR -->
    <h3 style="text-align: center; margin-bottom: 30px;">SURAT PENGANTAR</h3>
    <table class="table table-borderless">
        <tr>
        <td class="text-center"> Perihal : Surat Pengantar</td>
        </tr>
        <br>
        <tr>
        <td class="text-center"> Kepada Yth. </td>
        </tr>
        <tr>
        <td class="text-center">Pimpinan Chalidana Islamic School</td>
        </tr>
        <tr>
        <td class="text-center"> di Tempat</td>
        </tr>
        <br>
        <br>
        <br>
        <tr>
        <td class="text-center" style="font-style: italic">Assalamu'alaikum Warahmatullahi Wabarakatuh</td>
        </tr>
        <br>
        <tr>
        <td class="text-center">Bersama ini kami mengajukan pendaftaran peserta didik baru ke Chalidana Islamic School:</td>
        </tr>
    </table>
  <br>
    <table class="table table-bordered">
        <tr>
            <td>Nama Lengkap</td>
            <td>:</td>
            <td>{{ $student->nama_siswa }}</td>
        </tr>
        <tr>
            <td>Tempat, Tanggal Lahir</td>
            <td>:</td>
            <td>{{ $student->tempat_lahir }}, {{ \Carbon\Carbon::parse($student->tanggal_lahir)->format('d F Y') }}</td>
        </tr>
        <tr>
            <td>Jenjang Pendidikan</td>
            <td>:</td>
            <td>{{ $student->nama }}</td>
        </tr>
        <tr>
            <td>Sekolah Tujuan</td>
            <td>:</td>
            <td>{{ $student->title }}</td>
        </tr>
        <tr>
            <td>Tahun Ajaran</td>
            <td>:</td>
            <td>{{ $student->year_start }} / {{ $student->year_end }}</td>
        </tr>
        <br>
    </table>
    <br>
    <table class="table table-borderless">
        <tr>
            <td class="text-center">Seluruh persyaratan pendaftaran peserta didik baru sebagaimana
            tercantum dalam dokumen terlampir akan kami penuhi semestinya.</td>
        </tr>
        <br>
        <tr>
            <td style="font-style: italic">Wassalamu'alaikum Warahmatullahi Wabarakatuh</td>
        </tr>
        <br>
        <br>
    </table>
    <div class="d-flex justify-content-end">
        <table class="table table-borderless" style="width: 350px;">
            <tr>
                <td class="text-center">Jakarta, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</td>
            </tr>
            <tr>
                <td class="text-center">Orang Tua</td>
            </tr>
            <tr>
                <td style="height: 60px;"></td>
            </tr>
            <tr>
                <td class="text-center">{{ $student->father_name }}</td>
            </tr>
        </table>
    </div>
    
    <div style="page-break-before: always;"></div>
    <div class="kop" style="text-align: center">
        <img src="{{ public_path('assets2/images/CIS_Branding_Logo.png') }}" alt="Logo" style="height:40px;">
        <br><br>
    </div>
  <!-- Registration Info -->
    <table class="table table-borderless" style="width: 100%; font-size: 12pt; margin-bottom: 20px;">
        <tr>
        <td style="width: 23%; text-align: left;">
            <strong>Kode Registrasi</strong><br>
            <em style="font-size: 10pt;">Registration Code</em>
        </td>
        <td style="width: 2%;">
            :
        </td>
        <td style="width: 23%;">
            {{ $student->kode_regist ?? '-' }}
        </td>
        <td style="width: 23%; text-align: left;">
            <strong>Tanggal Pendaftaran</strong><br>
            <em style="font-size: 10pt;">Registration Date</em>
        </td>
        <td style="width: 2%;">
            :
        </td>
        <td style="width: 27%;">
            {{ $student->created_at ? $student->created_at->locale('id')->translatedFormat('d F Y') : '-' }}
        </td>
        </tr>
    </table>

  <!-- FORMULIR -->
    <h4>A. Keterangan Calon Peserta Didik</h4>
    <p style="margin-top: -10px; margin-bottom: 15px;"><em style="font-size: 10pt;">Student Candidate Information</em></p>
    <table class="table table-borderless" style="width: 100%; font-size: 12pt;">
        
        <tr style="border-bottom: 1px solid #000;">
            <td style="width: 30%;">Nama Lengkap<br><em style="font-size: 10pt;">Full Name</em></td>
            <td style="width: 3%;">:</td>
            <td style="width: 62%;">{{ $student->nama_siswa }}</td>
        </tr>
        <tr>
            <td>Nama Panggilan<br><em style="font-size: 10pt;">Nickname</em></td>
            <td>:</td>
            <td>{{ $student->nama_panggilan }}</td>
        </tr>
        <tr>
            <td>Jenis Kelamin<br><em style="font-size: 10pt;">Gender</em></td>
            <td>:</td>
            <td>{{ $student->gender }}</td>
        </tr>
        <tr>
            <td>Tempat, Tanggal Lahir<br><em style="font-size: 10pt;">Place, Date of Birth</em></td>
            <td>:</td>
            <td>{{ $student->tempat_lahir }}, {{ $student->tanggal_lahir ? \Carbon\Carbon::parse($student->tanggal_lahir)->locale('id')->translatedFormat('d F Y') : '-' }}</td>
        </tr>
        <tr>
            <td>Berat Badan / Tinggi Badan<br><em style="font-size: 10pt;">Weight / Height</em></td>
            <td>:</td>
            <td>{{ $student->berat_badan }} kg / {{ $student->tinggi_badan }} cm</td>
        </tr>
        <tr>
            <td>Lingkar Kepala<br><em style="font-size: 10pt;">Head Circumference</em></td>
            <td>:</td>
            <td>{{ $student->lingkar_kepala }} cm</td>
        </tr>
        <tr>
            <td>Agama<br><em style="font-size: 10pt;">Religion</em></td>
            <td>:</td>
            <td>{{ $student->agama }}</td>
        </tr>
        <tr>
            <td>Alamat<br><em style="font-size: 10pt;">Address</em></td>
            <td>:</td>
            <td>{{ $student->alamat }}</td>
        </tr>
        <tr>
            <td>Nomor Telepon / HP<br><em style="font-size: 10pt;">Phone Number</em></td>
            <td>:</td>
            <td>{{ $student->no_hp }}</td>
        </tr>
        <tr>
            <td>Asal Sekolah<br><em style="font-size: 10pt;">Previous School</em></td>
            <td>:</td>
            <td>{{ $student->asal_sekolah ?? '-' }}</td>
        </tr>
        <tr>
            <td>Anak Ke<br><em style="font-size: 10pt;">Child Number</em></td>
            <td>:</td>
            <td>{{ $student->anak_ke }}</td>
        </tr>
        <tr>
            <td>Bahasa Pengantar di Rumah<br><em style="font-size: 10pt;">Language at Home</em></td>
            <td>:</td>
            <td>{{ $student->bahasa_harian }}</td>
        </tr>
        <tr>
            <td>Bahasa Lainnya<br><em style="font-size: 10pt;">Other Languages</em></td>
            <td>:</td>
            <td>{{ $student->bahasa_lain ?? '-' }}</td>
        </tr>
        <tr>
            <td>Tinggal Bersama<br><em style="font-size: 10pt;">Living With</em></td>
            <td>:</td>
            <td>{{ $student->live_with }}</td>
        </tr>
        <tr>
            <td>Jarak Tempat Tinggal ke Sekolah<br><em style="font-size: 10pt;">Distance to School</em></td>
            <td>:</td>
            <td>{{ $student->jarak }} km</td>
        </tr>
        <tr>
            <td>Alamat Email<br><em style="font-size: 10pt;">Email Address</em></td>
            <td>:</td>
            <td>{{ $student->email ?? '-' }}</td>
        </tr>
        {{-- <tr>
            <td>Status Dalam Keluarga<br><em style="font-size: 10pt;">Family Status</em></td>
            <td>:</td>
            <td>{{ $student->status_anak }}</td>
        </tr> --}}
    </table>
    <div style="page-break-before: always;"></div>
    
    <!-- KOP Halaman 2 -->
    <div class="kop" style="text-align: center; margin-bottom: 20px;">
        <img src="{{ public_path('assets2/images/CIS_Branding_Logo.png') }}" alt="Logo" style="height:40px;">
        <br><br>
    </div>
    <h5 style="margin-top: 20px; margin-bottom: 15px;">Informasi Saudara Kandung<br><em style="font-size: 10pt;">Sibling Information</em></h5>
    <table class="table table-borderless" style="width: 100%; font-size: 12pt; margin-bottom: 15px;">
        <tr>
            <td style="width: 25%;">Jumlah Saudara Kandung<br><em style="font-size: 10pt;">Total Siblings</em></td>
            <td style="width: 2%;">:</td>
            <td style="width: 8%;">{{ $student->jmlh_kandung ?? '-' }}</td>
            <td style="width: 25%;">Kakak Kandung<br><em style="font-size: 10pt;">Older Siblings</em></td>
            <td style="width: 2%;">:</td>
            <td style="width: 8%;">{{ $student->kakak_kandung ?? '-' }}</td>
            <td style="width: 25%;">Adik Kandung<br><em style="font-size: 10pt;">Younger Siblings</em></td>
            <td style="width: 2%;">:</td>
            <td style="width: 8%;">{{ $student->adik_kandung ?? '-' }}</td>
        </tr>
    </table>
    
    <h5 style="margin-bottom: 15px;">Informasi Saudara Tiri<br><em style="font-size: 10pt;">Step-Sibling Information</em></h5>
    <table class="table table-borderless" style="width: 100%; font-size: 12pt; margin-bottom: 15px;">
        <tr>
            <td style="width: 25%;">Jumlah Saudara Tiri<br><em style="font-size: 10pt;">Total Step-Siblings</em></td>
            <td style="width: 2%;">:</td>
            <td style="width: 8%;">{{ $student->jmlh_tiri ?? '-' }}</td>
            <td style="width: 25%;">Kakak Tiri<br><em style="font-size: 10pt;">Older Step-Siblings</em></td>
            <td style="width: 2%;">:</td>
            <td style="width: 8%;">{{ $student->kakak_tiri ?? '-' }}</td>
            <td style="width: 25%;">Adik Tiri<br><em style="font-size: 10pt;">Younger Step-Siblings</em></td>
            <td style="width: 2%;">:</td>
            <td style="width: 8%;">{{ $student->adik_tiri ?? '-' }}</td>
        </tr>
    </table>
    
    <h5 style="margin-bottom: 15px;">Informasi Saudara Angkat<br><em style="font-size: 10pt;">Adopted Sibling Information</em></h5>
    <table class="table table-borderless" style="width: 100%; font-size: 12pt; margin-bottom: 20px;">
        <tr>
            <td style="width: 25%;">Jumlah Saudara Angkat<br><em style="font-size: 10pt;">Total Adopted Siblings</em></td>
            <td style="width: 2%;">:</td>
            <td style="width: 8%;">{{ $student->jmlh_angkat ?? '-' }}</td>
            <td style="width: 25%;">Kakak Angkat<br><em style="font-size: 10pt;">Older Adopted Siblings</em></td>
            <td style="width: 2%;">:</td>
            <td style="width: 8%;">{{ $student->kakak_angkat ?? '-' }}</td>
            <td style="width: 25%;">Adik Angkat<br><em style="font-size: 10pt;">Younger Adopted Siblings</em></td>
            <td style="width: 2%;">:</td>
            <td style="width: 8%;">{{ $student->adik_angkat ?? '-' }}</td>
        </tr>
    </table>
    <br>
    <table class="table table-borderless" style="width: 100%; font-size: 12pt;">
    <h5 style="margin-top: 20px; margin-bottom: 15px;">Riwayat Pendidikan dan Terapi<br><em style="font-size: 10pt;">Educational and Therapy History</em></h5>
    
    <table class="table table-borderless" style="width: 100%; font-size: 12pt; margin-bottom: 15px;">
        <tr>
            <td style="width: 50%;">Apakah Siswa Pernah Tidak Sekolah Sebelumnya?<br><em style="font-size: 10pt;">Has the student ever been out of school before?</em></td>
            <td style="width: 2%;">:</td>
            <td style="width: 48%;">
                <span style="margin-right: 20px;">
                    <input type="checkbox" {{ ($student->absenschool ?? '') == 'ya' ? 'checked' : '' }} disabled style="margin-right: 5px;">
                    Ya <em style="font-size: 9pt;">(Yes)</em>
                </span>
                <span>
                    <input type="checkbox" {{ ($student->absenschool ?? '') == 'tidak' ? 'checked' : '' }} disabled style="margin-right: 5px;">
                    Tidak <em style="font-size: 9pt;">(No)</em>
                </span>
            </td>
        </tr>
        <tr>
            <td style="width: 50%;">Jika Ya, Berapa Lama Tidak Sekolah?<br><em style="font-size: 10pt;">If yes, how long was out of school?</em></td>
            <td style="width: 2%;">:</td>
            <td style="width: 48%; padding: 8px; background-color: #f8f9fa; border-radius: 4px;">
                {{ $student->absenschooldesc ?? '-' }}
            </td>
        </tr>
    </table>
    
    <table class="table table-borderless" style="width: 100%; font-size: 12pt; margin-bottom: 20px;">
        <tr>
            <td style="width: 50%;">Apakah siswa pernah menjalani terapi khusus sehubungan dengan hambatan fisik / tingkah laku?<br><em style="font-size: 10pt;">Has the student ever undergone special therapy related to physical / behavioral barriers?</em></td>
            <td style="width: 2%;">:</td>
            <td style="width: 48%;">
                <span style="margin-right: 20px;">
                    <input type="checkbox" {{ ($student->terapi ?? '') == 'ya' ? 'checked' : '' }} disabled style="margin-right: 5px;">
                    Ya <em style="font-size: 9pt;">(Yes)</em>
                </span>
                <span>
                    <input type="checkbox" {{ ($student->terapi ?? '') == 'tidak' ? 'checked' : '' }} disabled style="margin-right: 5px;">
                    Tidak <em style="font-size: 9pt;">(No)</em>
                </span>
            </td>
        </tr>
        <tr>
            <td style="width: 50%;">Jika Ya, apakah jenis terapinya?<br><em style="font-size: 10pt;">If yes, what type of therapy?</em></td>
            <td style="width: 2%;">:</td>
            <td style="width: 48%; padding: 8px; background-color: #f8f9fa; border-radius: 4px;">
                {{ $student->terapidesc ?? '-' }}
            </td>
        </tr>
    </table>

    <div style="page-break-before: always;"></div>
    <div class="kop" style="text-align: center">
        <img src="{{ public_path('assets2/images/CIS_Branding_Logo.png') }}" alt="Logo" style="height:40px;">
        <br><br>
    </div>
    <h4>B. Keterangan Orang Tua</h4>
    <p style="margin-top: -10px; margin-bottom: 15px;"><em style="font-size: 10pt;">Parent Information</em></p>
    
    <div style="display: flex; gap: 20px; margin-bottom: 20px;">
        <!-- Informasi Ayah -->
        <div style="flex: 1;">
            <h5 style="margin-bottom: 15px; color: #2c3e50;">Informasi Ayah<br><em style="font-size: 10pt;">Father Information</em></h5>
            <table class="table table-borderless" style="width: 100%; font-size: 12pt;">
                <tr>
                    <td style="width: 40%;">Nama Ayah<br><em style="font-size: 10pt;">Father's Name</em></td>
                    <td style="width: 5%;">:</td>
                    <td style="width: 55%;">{{ $student->father_name ?? ($student->parents[0]->father_name ?? '-') }}</td>
                </tr>
                <tr>
                    <td>Tempat, Tanggal Lahir<br><em style="font-size: 10pt;">Place, Date of Birth</em></td>
                    <td>:</td>
                    <td>{{ $student->tmptlahir_ayah }}, {{ $student->tgllahir_ayah ? \Carbon\Carbon::parse($student->tgllahir_ayah)->locale('id')->translatedFormat('d F Y') : '-' }}</td>
                </tr>
                <tr>
                    <td>Pekerjaan<br><em style="font-size: 10pt;">Occupation</em></td>
                    <td>:</td>
                    <td>{{ $student->pekerjaan_ayah }}</td>
                </tr>
                <tr>
                    <td>Penghasilan<br><em style="font-size: 10pt;">Income</em></td>
                    <td>:</td>
                    <td>Rp {{ number_format($student->penghasilan_ayah ?? 0, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>Keterangan<br><em style="font-size: 10pt;">Notes</em></td>
                    <td>:</td>
                    <td>{{ $student->ket_ayah ?? '-' }}</td>
                </tr>
            </table>
        </div>
        
        <!-- Informasi Ibu -->
        <div style="flex: 1;">
            <h5 style="margin-bottom: 15px; color: #2c3e50;">Informasi Ibu<br><em style="font-size: 10pt;">Mother Information</em></h5>
            <table class="table table-borderless" style="width: 100%; font-size: 12pt;">
                <tr>
                    <td style="width: 40%;">Nama Ibu<br><em style="font-size: 10pt;">Mother's Name</em></td>
                    <td style="width: 5%;">:</td>
                    <td style="width: 55%;">{{ $student->mother_name ?? ($student->parents[0]->mother_name ?? '-') }}</td>
                </tr>
                <tr>
                    <td>Tempat, Tanggal Lahir<br><em style="font-size: 10pt;">Place, Date of Birth</em></td>
                    <td>:</td>
                    <td>{{ $student->tmptlahir_ibu }}, {{ $student->tgllahir_ibu ? \Carbon\Carbon::parse($student->tgllahir_ibu)->locale('id')->translatedFormat('d F Y') : '-' }}</td>
                </tr>
                <tr>
                    <td>Pekerjaan<br><em style="font-size: 10pt;">Occupation</em></td>
                    <td>:</td>
                    <td>{{ $student->pekerjaan_ibu }}</td>
                </tr>
                <tr>
                    <td>Penghasilan<br><em style="font-size: 10pt;">Income</em></td>
                    <td>:</td>
                    <td>Rp {{ number_format($student->penghasilan_ibu ?? 0, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>Keterangan<br><em style="font-size: 10pt;">Notes</em></td>
                    <td>:</td>
                    <td>{{ $student->ket_ibu ?? '-' }}</td>
                </tr>
            </table>
        </div>
    </div>
    
    <div style="margin-bottom: 20px; padding: 15px; background-color: #f8f9fa; border-radius: 8px;">
        <h6 style="margin-bottom: 10px; color: #2c3e50;">Alamat Orang Tua<br><em style="font-size: 10pt;">Parent Address</em></h6>
        <p style="margin: 0; font-size: 12pt; line-height: 1.5;">
            {{ $student->alamat ?? ($student->parents[0]->alamat ?? '-') }}
        </p>
    </div>
    <br>
    <div style="page-break-before: always;"></div>
    <div class="kop" style="text-align: center">
        <img src="{{ public_path('assets2/images/CIS_Branding_Logo.png') }}" alt="Logo" style="height:40px;">
        <br><br>
    </div>
    <h4>C. Keterangan Wali</h4>
    <p style="margin-top: -10px; margin-bottom: 15px;"><em style="font-size: 10pt;">Guardian Information</em></p>
    
    <div style="background-color: #f8f9fa; padding: 20px; border-radius: 8px; margin-bottom: 20px;">
        <table class="table table-borderless" style="width: 100%; font-size: 12pt;">
            <tr>
                <td style="width: 30%;">Nama Wali<br><em style="font-size: 10pt;">Guardian's Name</em></td>
                <td style="width: 3%;">:</td>
                <td style="width: 67%;">{{ $student->nama_wali ?? '-' }}</td>
            </tr>
            <tr>
                <td>Jenis Kelamin Wali<br><em style="font-size: 10pt;">Guardian's Gender</em></td>
                <td>:</td>
                <td>{{ $student->gender_wali ?? '-' }}</td>
            </tr>
            <tr>
                <td>Tempat, Tanggal Lahir Wali<br><em style="font-size: 10pt;">Guardian's Place, Date of Birth</em></td>
                <td>:</td>
                <td>
                    @if($student->tmptlahir_wali && $student->tgllahir_wali)
                        {{ $student->tmptlahir_wali }}, {{ \Carbon\Carbon::parse($student->tgllahir_wali)->locale('id')->translatedFormat('d F Y') }}
                    @else
                        -
                    @endif
                </td>
            </tr>
            <tr>
                <td>Agama Wali<br><em style="font-size: 10pt;">Guardian's Religion</em></td>
                <td>:</td>
                <td>{{ $student->agama_wali ?? '-' }}</td>
            </tr>
            <tr>
                <td>Pekerjaan Wali<br><em style="font-size: 10pt;">Guardian's Occupation</em></td>
                <td>:</td>
                <td>{{ $student->pekerjaan_wali ?? '-' }}</td>
            </tr>
            <tr>
                <td>Alamat Wali<br><em style="font-size: 10pt;">Guardian's Address</em></td>
                <td>:</td>
                <td>{{ $student->alamat_wali ?? '-' }}</td>
            </tr>
            <tr>
                <td>Penghasilan Wali<br><em style="font-size: 10pt;">Guardian's Income</em></td>
                <td>:</td>
                <td>
                    @if($student->penghasilan_wali)
                        Rp {{ number_format($student->penghasilan_wali, 0, ',', '.') }}
                    @else
                        -
                    @endif
                </td>
            </tr>
        </table>
    </div>

    <br>
    <table class="table table-borderless" style="width: 100%; font-size: 12pt;">
        <tr>
            <td style="width: 70%;"></td>
            <td style="width: 30%; text-align: center;">
                <p>............ , {{ date('d F Y') }}</p>
                <p style="margin-bottom: 15px;">Orang Tua / Wali<br><em style="font-size: 10pt;">Parent / Guardian</em></p>
                <br>
                <div style="display: inline-block; border: 2px dashed #999; width: 80px; height: 80px; margin-bottom: 15px; position: relative; background-color: #fafafa;">
                    <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); font-size: 8pt; color: #999; text-align: center; line-height: 1.2;">
                        MATERAI<br>
                        <em style="font-size: 7pt;">STAMP</em>
                    </div>
                </div>
                <br>
                <p style="margin-bottom: 15px;">{{ $student->father_name ?? $student->nama_wali  }}</p>
            </td>
        </tr>
    </table>
    <div style="page-break-before: always;"></div>
    <!-- =============================== -->
    <!-- BAGIAN LAMPIRAN -->
    <!-- =============================== -->

    <h4 style="margin-top: 30px;">D. Lampiran Dokumen</h4>
    <p style="margin-top: -10px; margin-bottom: 15px;"><em style="font-size: 10pt;">Document Attachments</em></p>

    <!-- Baris Foto KTP Ayah & Ibu -->
    <table style="width: 100%; border-collapse: collapse; margin-top: 10px;">
        <tr>
            <td style="width: 50%; text-align: center; vertical-align: top;">
                <strong>Foto KTP Ayah</strong><br>
                <em style="font-size: 10pt;">Father's ID Card Photo</em><br>
                @if(!empty($student->ktp_ayah))
                    <img src="{{ public_path('uploads/ktpp/'.$student->ktp_ayah) }}"
                        alt="KTP Ayah"
                        style="width: 90%; max-width: 250px; border: 1px solid #000; margin-top: 5px; border-radius: 5px;">
                @else
                    <em style="color: #666;">Tidak ada lampiran KTP Ayah<br><span style="font-size: 9pt;">No Father's ID Card attachment</span></em>
                @endif
            </td>

            <td style="width: 50%; text-align: center; vertical-align: top;">
                <strong>Foto KTP Ibu</strong><br>
                <em style="font-size: 10pt;">Mother's ID Card Photo</em><br>
                @if(!empty($student->ktp_ibu))
                    <img src="{{ public_path('uploads/ktpi/'.$student->ktp_ibu) }}"
                        alt="KTP Ibu"
                        style="width: 90%; max-width: 250px; border: 1px solid #000; margin-top: 5px; border-radius: 5px;">
                @else
                    <em style="color: #666;">Tidak ada lampiran KTP Ibu<br><span style="font-size: 9pt;">No Mother's ID Card attachment</span></em>
                @endif
            </td>
        </tr>
    </table>

    <!-- Foto KK (lebar penuh, sekertas) -->
    <div style="page-break-before: always; text-align: center; margin-top: 20px;">
        <strong>Kartu Keluarga (KK)</strong><br>
        @if(!empty($student->kartu_keluarga))
            <img src="{{ public_path('uploads/kk/'.$student->kartu_keluarga) }}"
                alt="Kartu Keluarga"
                style="transform: rotate(90deg); width: 200%; height: auto; max-height: 100vh; object-fit: contain; margin-top: 10px; border: 1px solid #000;">
        @else
            <em>Tidak ada lampiran KK</em>
        @endif
    </div>

</div>

</body>
</html>
