<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Data Kesehatan</title>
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
      margin-bottom: 30px;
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
    .section-header {
      background-color: #f8f9fa;
      padding: 10px 15px;
      border-radius: 6px;
      margin: 20px 0 15px 0;
      border-left: 4px solid #007bff;
    }
    .info-table {
      background-color: #f8f9fa;
      padding: 15px;
      border-radius: 6px;
      margin-bottom: 20px;
    }
  </style>
</head>
<body>

<div class="container">

  <!-- KOP -->
  <div class="kop" style="text-align: center">
    <img src="{{ public_path('assets2/images/CIS_Branding_Logo.png') }}" alt="Logo" style="height:40px;">
    <br><br>
  </div>

  <div style="text-align: center; margin-bottom: 30px;">
    <h3>DATA KESEHATAN SISWA</h3>
    <p><em style="font-size: 12pt;">STUDENT HEALTH DATA</em></p>
  </div>
  
  <!-- Informasi Dasar Siswa -->
  <div class="info-table">
    <h5 style="margin-bottom: 15px; color: #2c3e50;">Informasi Dasar Siswa<br><em style="font-size: 10pt;">Basic Student Information</em></h5>
    <table class="table table-borderless" style="width: 100%; font-size: 12pt;">
      <tr>
        <td style="width: 30%;">Nama Lengkap Siswa<br><em style="font-size: 10pt;">Student's Full Name</em></td>
        <td style="width: 3%;">:</td>
        <td style="width: 67%;">{{ $student->nama_siswa }}</td>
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
        <td>Nama Ayah<br><em style="font-size: 10pt;">Father's Name</em></td>
        <td>:</td>
        <td>{{ $student->father_name ?? '-' }}</td>
      </tr>
      <tr>
        <td>Nama Ibu<br><em style="font-size: 10pt;">Mother's Name</em></td>
        <td>:</td>
        <td>{{ $student->mother_name ?? '-' }}</td>
      </tr>
      <tr>
        <td>No. Telp/HP Orang Tua/Wali<br><em style="font-size: 10pt;">Parent/Guardian Phone Number</em></td>
        <td>:</td>
        <td>{{ $student->no_hp ?? '-' }}</td>
      </tr>
    </table>
  </div>
  <!-- Kontak Darurat -->
  <div class="section-header">
    <h5 style="margin: 0; color: #2c3e50;">Kontak Darurat<br><em style="font-size: 10pt;">Emergency Contacts</em></h5>
  </div>
  
  <p style="font-size: 12pt; margin-bottom: 15px;">Keadaan darurat yang harus dihubungi selain orang tua/wali:<br><em style="font-size: 10pt;">Emergency contacts other than parents/guardians:</em></p>
  
  <table class="table table-bordered" style="width: 100%; font-size: 11pt; margin-bottom: 20px;">
    <thead>
      <tr style="background-color: #e9ecef;">
        <th style="text-align: center; padding: 8px;">Nama<br><em style="font-size: 9pt;">Name</em></th>
        <th style="text-align: center; padding: 8px;">No. Telepon<br><em style="font-size: 9pt;">Phone Number</em></th>
        <th style="text-align: center; padding: 8px;">Dokter<br><em style="font-size: 9pt;">Doctor</em></th>
        <th style="text-align: center; padding: 8px;">Rumah Sakit<br><em style="font-size: 9pt;">Hospital</em></th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td style="text-align: center; padding: 8px;">{{ $student->emergencyname ?? '-' }}</td>
        <td style="text-align: center; padding: 8px;">{{ $student->emergencyphone ?? "-" }}</td>
        <td style="text-align: center; padding: 8px;">{{ $student->dokter ?? '-' }}</td>
        <td style="text-align: center; padding: 8px;">{{ $student->rumahsakit ?? '-' }}</td>
      </tr>
      <tr>
        <td style="text-align: center; padding: 8px;">{{ $student->emergencyname1 ?? '-' }}</td>
        <td style="text-align: center; padding: 8px;">{{ $student->emergencyphone1 ?? '-' }}</td>
        <td style="text-align: center; padding: 8px;">{{ $student->dokter1 ?? '-' }}</td>
        <td style="text-align: center; padding: 8px;">{{ $student->rumahsakit1 ?? '-' }}</td>
      </tr>
    </tbody>
  </table>
  <div style="page-break-before: always;"></div>
  <div class="kop" style="text-align: center">
    <img src="{{ public_path('assets2/images/CIS_Branding_Logo.png') }}" alt="Logo" style="height:40px;">
    <br><br>
  </div>
  <!-- Imunisasi Dasar -->
  <div class="section-header">
    <h5 style="margin: 0; color: #2c3e50;">Imunisasi Dasar<br><em style="font-size: 10pt;">Basic Immunization</em></h5>
  </div>
  
  <table class="table table-bordered" style="width: 100%; font-size: 11pt; margin-bottom: 20px;">
    <tbody>
      <tr style="background-color: #f8f9fa;">
        <td style="text-align: center; padding: 8px; width: 8%;">1.</td>
        <td style="padding: 8px; width: 25%;">BCG</td>
        <td style="text-align: center; padding: 8px; width: 17%;">{{ Str::upper($student->bcg) }}</td>
        <td style="text-align: center; padding: 8px; width: 8%;">6.</td>
        <td style="padding: 8px; width: 25%;">Hepatitis A</td>
        <td style="text-align: center; padding: 8px; width: 17%;">{{ Str::upper($student->hepatitisA) }}</td>
      </tr>
      <tr>
        <td style="text-align: center; padding: 8px;">2.</td>
        <td style="padding: 8px;">Hepatitis B</td>
        <td style="text-align: center; padding: 8px;">{{ Str::upper($student->hepatitisB) }}</td>
        <td style="text-align: center; padding: 8px;">7.</td>
        <td style="padding: 8px;">MMR</td>
        <td style="text-align: center; padding: 8px;">{{ Str::upper($student->mmr) }}</td>
      </tr>
      <tr style="background-color: #f8f9fa;">
        <td style="text-align: center; padding: 8px;">3.</td>
        <td style="padding: 8px;">Diphtheria/Tetanus/Pertussis</td>
        <td style="text-align: center; padding: 8px;">{{ Str::upper($student->dtp) }}</td>
        <td style="text-align: center; padding: 8px;">8.</td>
        <td style="padding: 8px;">Influenza</td>
        <td style="text-align: center; padding: 8px;">{{ Str::upper($student->influenza) }}</td>
      </tr>
      <tr>
        <td style="text-align: center; padding: 8px;">4.</td>
        <td style="padding: 8px;">Polio</td>
        <td style="text-align: center; padding: 8px;">{{ Str::upper($student->polio) }}</td>
        <td style="text-align: center; padding: 8px;">9.</td>
        <td style="padding: 8px;">Lain-lain<br><em style="font-size: 9pt;">Others</em></td>
        <td style="text-align: center; padding: 8px;">{{ Str::upper($student->imunisasi_lain) }}</td>
      </tr>
      <tr style="background-color: #f8f9fa;">
        <td style="text-align: center; padding: 8px;">5.</td>
        <td style="padding: 8px;">Campak<br><em style="font-size: 9pt;">Measles</em></td>
        <td style="text-align: center; padding: 8px;">{{ Str::upper($student->campak) }}</td>
        <td colspan="3"></td>
      </tr>
    </tbody>
  </table>
  <!-- Catatan Kesehatan -->
  <div class="section-header">
    <h5 style="margin: 0; color: #2c3e50;">Catatan Kesehatan<br><em style="font-size: 10pt;">Health Notes</em></h5>
  </div>
  
  <div class="info-table">
    <h6 style="margin-bottom: 10px;">Alergi<br><em style="font-size: 10pt;">Allergies</em></h6>
    <table class="table table-borderless" style="width: 100%; font-size: 12pt;">
      <tr>
        <td style="width: 25%;">Makanan<br><em style="font-size: 10pt;">Food</em></td>
        <td style="width: 3%;">:</td>
        <td style="width: 72%;">{{ Str::ucfirst($student->food_allergy ?? '-') }}</td>
      </tr>
      <tr>
        <td>Obat<br><em style="font-size: 10pt;">Medicine</em></td>
        <td>:</td>
        <td>{{ Str::ucfirst($student->medicine_allergy ?? '-') }}</td>
      </tr>
      <tr>
        <td>Lain-lain<br><em style="font-size: 10pt;">Others</em></td>
        <td>:</td>
        <td>{{ Str::ucfirst($student->other_allergy ?? '-') }}</td>
      </tr>
      <tr>
        <td>Penjelasan<br><em style="font-size: 10pt;">Description</em></td>
        <td>:</td>
        <td>{{ Str::ucfirst($student->alergidesc ?? '-') }}</td>
      </tr>
    </table>
  </div>
  <!-- Riwayat Kehamilan -->
  <div class="section-header">
    <h5 style="margin: 0; color: #2c3e50;">Riwayat Kehamilan<br><em style="font-size: 10pt;">Pregnancy History</em></h5>
  </div>
  
  <div class="info-table">
    <table class="table table-borderless" style="width: 100%; font-size: 12pt;">
      <tr>
        <td style="width: 40%;">Konsumsi Obat-obatan Pada Saat Kehamilan<br><em style="font-size: 10pt;">Medicine Consumption During Pregnancy</em></td>
        <td style="width: 3%;">:</td>
        <td style="width: 57%;">{{ Str::ucfirst($student->pregnanMedicine ?? '-') }}</td>
      </tr>
      @if($student->pregnanMedicine == 'ya')
      <tr>
        <td>Penjelasan<br><em style="font-size: 10pt;">Description</em></td>
        <td>:</td>
        <td style="background-color: #fff3cd; padding: 8px; border-radius: 4px;">{{ $student->konsumsiobatdesc ?? '-'}}</td>
      </tr>
      @endif
      <tr>
        <td style="padding-top: 15px;">Penyakit Selama Kehamilan<br><em style="font-size: 10pt;">Diseases During Pregnancy</em></td>
        <td style="padding-top: 15px;">:</td>
        <td style="padding-top: 15px;">{{ Str::ucfirst($student->pregnanDisease ?? '-') }}</td>
      </tr>
      @if($student->pregnanDisease == 'ya')
      <tr>
        <td>Penjelasan<br><em style="font-size: 10pt;">Description</em></td>
        <td>:</td>
        <td style="background-color: #fff3cd; padding: 8px; border-radius: 4px;">{{ $student->penyakitkehamilandesc ?? '-'}}</td>
      </tr>
      @endif
    </table>
  </div>
  <div style="page-break-before: always;"></div>
  <div class="kop" style="text-align: center">
    <img src="{{ public_path('assets2/images/CIS_Branding_Logo.png') }}" alt="Logo" style="height:40px;">
    <br><br>
  </div>
  <!-- Riwayat Kelahiran -->
  <div class="section-header">
    <h5 style="margin: 0; color: #2c3e50;">Riwayat Kelahiran<br><em style="font-size: 10pt;">Birth History</em></h5>
  </div>
  
  <div class="info-table">
    <table class="table table-borderless" style="width: 100%; font-size: 12pt;">
      <tr>
        <td style="width: 40%;">Usia Kehamilan pada saat persalinan<br><em style="font-size: 10pt;">Gestational age at delivery</em></td>
        <td style="width: 3%;">:</td>
        <td style="width: 57%;">{{ Str::ucfirst($student->usiakehamilan ?? '-') }}</td>
      </tr>
      <tr>
        <td>Proses Persalinan<br><em style="font-size: 10pt;">Delivery Process</em></td>
        <td>:</td>
        <td>{{ Str::ucfirst($student->prosespersalinan ?? '-') }}</td>
      </tr>
      <tr>
        <td style="vertical-align: top; padding-top: 15px;">Kondisi Bayi Setelah Lahir<br><em style="font-size: 10pt;">Baby Condition After Birth</em></td>
        <td style="vertical-align: top; padding-top: 15px;">:</td>
        <td style="padding-top: 15px;">
          <div style="display: flex; gap: 20px;">
            <span>Berat: {{ $student->beratlahir ?? '-'}} kg<br><em style="font-size: 10pt;">Weight</em></span><br>
            <span>Panjang: {{ $student->panjanglahir ?? '-'}} cm<br><em style="font-size: 10pt;">Length</em></span>
          </div>
        </td>
      </tr>
      <tr>
        <td style="padding-top: 15px;">Apakah ada obat-obatan yang secara rutin dikonsumsi oleh ananda?<br><em style="font-size: 10pt;">Are there any medications that your child takes regularly?</em></td>
        <td style="padding-top: 15px;">:</td>
        <td style="padding-top: 15px;">{{ Str::ucfirst($student->studentMedicine ?? '-') }}</td>
      </tr>
      @if($student->studentMedicine == 'ya')
      <tr>
        <td>Penjelasan<br><em style="font-size: 10pt;">Description</em></td>
        <td>:</td>
        <td style="background-color: #fff3cd; padding: 8px; border-radius: 4px;">{{ $student->student_medicinedesc ?? '-'}}</td>
      </tr>
      @endif
    </table>
  </div>
  <!-- Riwayat Penyakit Dahulu -->
  <div class="section-header">
    <h5 style="margin: 0; color: #2c3e50;">Riwayat Penyakit Dahulu<br><em style="font-size: 10pt;">Previous Medical History</em></h5>
  </div>
  
  <div class="info-table">
    <table class="table table-borderless" style="width: 100%; font-size: 12pt;">
      <tr>
        <td style="width: 40%;">Pernahkan Ananda Di Operasi<br><em style="font-size: 10pt;">Has your child ever had surgery</em></td>
        <td style="width: 3%;">:</td>
        <td style="width: 57%;">{{ Str::ucfirst($student->sugery ?? '-') }}</td>
      </tr>
      @if($student->sugery == 'ya')
      <tr>
        <td>Penjelasan<br><em style="font-size: 10pt;">Description</em></td>
        <td>:</td>
        <td style="background-color: #fff3cd; padding: 8px; border-radius: 4px;">{{ $student->operasidesc ?? '-'}}</td>
      </tr>
      @endif
      <tr>
        <td style="padding-top: 15px;">Pernahkan Ananda Dirawat di Rumah Sakit<br><em style="font-size: 10pt;">Has your child ever been hospitalized</em></td>
        <td style="padding-top: 15px;">:</td>
        <td style="padding-top: 15px;">{{ Str::ucfirst($student->hospitalized ?? '-') }}</td>
      </tr>
      @if($student->hospitalized == 'ya')
      <tr>
        <td>Penjelasan<br><em style="font-size: 10pt;">Description</em></td>
        <td>:</td>
        <td style="background-color: #fff3cd; padding: 8px; border-radius: 4px;">{{ $student->rawat_inapdesc ?? '-'}}</td>
      </tr>
      @endif
      <tr>
        <td style="padding-top: 15px;">Penyakit yang pernah diderita oleh Ananda sebelumnya<br><em style="font-size: 10pt;">Previous diseases suffered by your child</em></td>
        <td style="padding-top: 15px;">:</td>
        <td style="padding-top: 15px;">{{ Str::ucfirst($student->previousDisease ?? '-') }}</td>
      </tr>
      @if($student->previousDisease == 'ya')
      <tr>
        <td>Penjelasan<br><em style="font-size: 10pt;">Description</em></td>
        <td>:</td>
        <td style="background-color: #fff3cd; padding: 8px; border-radius: 4px;">{{ $student->penyakitanandadesc ?? '-'}}</td>
      </tr>
      @endif
      <tr>
        <td style="padding-top: 15px;">Riwayat Penyakit Keluarga<br><em style="font-size: 10pt;">Family Medical History</em></td>
        <td style="padding-top: 15px;">:</td>
        <td style="padding-top: 15px;">{{ Str::ucfirst($student->penyakitkeluarga ?? '-') }}</td>
      </tr>
    </table>
  </div>
  <div style="page-break-before: always;"></div>
  <div class="kop" style="text-align: center">
    <img src="{{ public_path('assets2/images/CIS_Branding_Logo.png') }}" alt="Logo" style="height:40px;">
    <br><br>
  </div>
  <!-- Pernyataan -->
  <div class="section-header">
    <h5 style="margin: 0; color: #2c3e50;">PERNYATAAN<br><em style="font-size: 10pt;">STATEMENT</em></h5>
  </div>
  
  <p style="font-size: 12pt; text-align: justify; line-height: 1.8; margin-bottom: 30px;">
    Kami sebagai orang tua/wali murid <strong>{{ $student->nama_siswa}}</strong> memberi
    kuasa kepada sekolah untuk memberikan pertolongan pertama apabila
    terjadi keadaan gawat darurat atau kecelakaan pada anak kami di sekolah,
    yang memerlukan penanganan (perawatan) secepatnya.
    Demikian data kesehatan ini kami isi dengan benar agar dapat
    dipergunakan semestinya untuk kepentingan anak kami selama dalam
    proses pendidikan di Chalidana Islamic School.
  </p>
  
  <div style="margin-top: 40px;">
    <table style="width: 100%;">
      <tr>
        <td style="width: 50%;"></td>
        <td style="width: 50%; text-align: center;">
          @php
              $title = $student->title;
              $city = 'Kota Tidak Diketahui';

              if (Str::contains($title, 'Menganti')) {
                  $city = 'Gresik';
              } elseif (Str::contains($title, 'Juanda')) {
                  $city = 'Sidoarjo';
              } elseif (Str::contains($title, 'Malang')) {
                  $city = 'Malang';
              }
          @endphp
          <p>{{ $city }}, {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('d F Y') }}</p>
          <p style="margin-bottom: 15px;">Yang Menyetujui,<br><em style="font-size: 10pt;">Approved by,</em></p>
          
          <!-- Area untuk Materai -->
          <div style="display: inline-block; border: 2px dashed #999; width: 80px; height: 80px; margin-bottom: 15px; position: relative; background-color: #fafafa;">
            <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); font-size: 8pt; color: #999; text-align: center; line-height: 1.2;">
              MATERAI
            </div>
          </div>
          
          <br><br>
          <p style="border-bottom: 1px solid #000; padding-bottom: 2px; display: inline-block; min-width: 200px;">
            <strong>{{ $student->father_name ?? $student->nama_wali ?? '..............................' }}</strong>
          </p>
          <p><em style="font-size: 10pt;">Parent/Guardian Signature</em></p>
        </td>
      </tr>
    </table>
  </div>
</div>

</body>
</html>
