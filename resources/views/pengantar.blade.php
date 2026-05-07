<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Surat Pengantar</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
  <style>
    body {
      font-size: 12pt;
      margin: 20px;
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
  <div class="kop d-flex align-items-center">
    <img src="{{ public_path('assets2/images/CIS_Branding_Logo.png') }}" alt="Logo" style="height:80px;">
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
  </div>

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
</div>

</body>
</html>
