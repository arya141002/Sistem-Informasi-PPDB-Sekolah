
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Surat Pernyataan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
  <style>
    @media print {
      @page {
        size: 210mm 330mm; /* F4 paper size */
        margin: 20mm;
      }
      
      .kop-header {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        height: 120px;
        background: white;
        z-index: 1000;
      }
      
      .content {
        margin-top: 140px;
      }
      
      .page-break {
        page-break-before: always;
      }
    }
    
    body {
      font-size: 12pt;
      margin: 20px;
      line-height: 1.5;
    }
    
    .kop {
      text-align: center;
      border-bottom: 2px solid #000;
      margin-bottom: 30px;
      padding-bottom: 10px;
    }
    
    .kop-header {
      text-align: center;
      border-bottom: 2px solid #000;
      margin-bottom: 30px;
      padding-bottom: 10px;
      background: white;
    }
    
    .kop img, .kop-header img {
      height: 80px;
      float: left;
      margin-right: 15px;
    }
    
    .kop h1, .kop h4, .kop p,
    .kop-header h1, .kop-header h4, .kop-header p {
      margin: 0;
    }
    
    .form-label {
      font-weight: 600;
    }
    
    .section-box {
      background-color: #f8f9fa;
      padding: 20px;
      border-radius: 8px;
      margin-bottom: 20px;
      border-left: 4px solid #007bff;
    }
    
    .highlight-text {
      background-color: #fff3cd;
      padding: 15px;
      border-radius: 6px;
      border-left: 3px solid #ffc107;
      margin: 15px 0;
    }

    .content {
      position: relative;
    }
  </style>
</head>
<body>

<!-- Fixed Header for Print -->

<div class="kop" style="text-align: center">
    <img src="{{ public_path('assets2/images/CIS_Branding_Logo.png') }}" alt="Logo" style="height:40px;">
    <br><br>
  </div>

<div class="container content">

  <div style="text-align: center; margin: 0;">
    <h4>SURAT PERNYATAAN PERSETUJUAN <br>
      <em style="font-size: 10pt;">PERNYATAAN PERSETUJUAN</em>
    </h4>
  </div>

  <div class="highlight-text">
    <p style="text-align: center; font-style: italic; margin: 0;">
      Mohon agar dibaca secara seksama sebelum ditandatangani<br>
      <em style="font-size: 10pt;">Please read carefully before signing</em>
    </p>
  </div>
  
  <p style="text-align: justify; font-size: 12pt; margin-bottom: 20px;">
    Dengan ini saya menyatakan <strong>menyetujui</strong> seluruh kebijakan:<br>
    <em style="font-size: 10pt;">I hereby state that I <strong>agree</strong> to all policies:</em>
  </p>

  <div class="section-box">
    <h5 style="margin-bottom: 15px; color: #2c3e50;">Kebijakan Pembayaran<br><em style="font-size: 10pt;">Payment Policies</em></h5>
    <ol style="font-size: 12pt; text-align: justify; line-height: 1.8;">
      <li>Uang Pangkal sesuai ketentuan Penerimaan Peserta Didik Baru (PPDB).<br><em style="font-size: 10pt;">Registration fee according to New Student Admission provisions.</em></li>
      <li>Uang Kegiatan sesuai ketentuan PPDB.<br><em style="font-size: 10pt;">Activity fee according to New Student Admission provisions.</em></li>
      <li>Uang Sekolah/SPP sesuai ketentuan PPDB.<br><em style="font-size: 10pt;">School fee/tuition according to New Student Admission provisions.</em></li>
      <li>Uang Ujian Cambridge Primary Checkpoint di Kelas 6 yang besarannya akan ditetapkan kurang lebih 3 bulan sebelum ujian akan dilaksanakan (Khusus SD).<br><em style="font-size: 10pt;">Cambridge Primary Checkpoint exam fee for Grade 6 to be determined approximately 3 months before the exam (Elementary only).</em></li>
      <li>Uang Buku pegangan siswa yang besarannya ditentukan sesuai kebijakan penerbit.<br><em style="font-size: 10pt;">Student handbook fee determined according to publisher's policy.</em></li>
      <li>Uang Ekstrakurikuler yang besarannya sesuai dengan cabang Ekstrakurikuler yang dipilih.<br><em style="font-size: 10pt;">Extracurricular fee according to the chosen extracurricular branch.</em></li>
      <li>Uang sekolah/School Fee/SPP yang akan saya bayarkan paling lambat setiap tanggal 10 bulan berjalan.<br><em style="font-size: 10pt;">School fee/tuition to be paid no later than the 10th of each month.</em></li>
      <li>Uang PTA/POMG sesuai ketentuan PPDB.<br><em style="font-size: 10pt;">PTA fee according to New Student Admission provisions.</em></li>
      <li>Uang Pangkal akan dibayarkan lunas sebelum Tahun Ajaran baru dimulai.<br><em style="font-size: 10pt;">Registration fee to be paid in full before the new academic year begins.</em></li>
    </ol>
  </div>

  <div class="page-break"></div>

  <p style="text-align: justify; font-size: 12pt; margin: 20px 0;">
    Selanjutnya, juga menyatakan <strong>menyetujui</strong> bahwa:<br>
    <em style="font-size: 10pt;">Furthermore, I also state that I <strong>agree</strong> that:</em>
  </p>
  
  <div class="section-box">
    <h5 style="margin-bottom: 15px; color: #2c3e50;">Ketentuan Tambahan<br><em style="font-size: 10pt;">Additional Terms</em></h5>
    <ol style="font-size: 12pt; text-align: justify; line-height: 1.8;">
      <li>Uang sekolah/School Fee/SPP kenaikannya akan ditinjau ulang setiap tahun.<br><em style="font-size: 10pt;">School fee/tuition increases will be reviewed annually.</em></li>
      <li>Saya belum dapat mengambil rapor siswa apabila kewajiban pembayaran saya belum dipenuhi.<br><em style="font-size: 10pt;">I cannot take the student's report card if my payment obligations have not been fulfilled.</em></li>
      <li>Uang Pangkal/Uang Sekolah/Uang Kegiatan yang sudah saya bayar tidak akan saya alihkan atau tarik kembali dengan alasan apapun.<br><em style="font-size: 10pt;">Registration fee/School fee/Activity fee that I have paid will not be transferred or withdrawn for any reason.</em></li>
      <li>Sekolah berhak sepenuhnya mengatur alokasi kebutuhan Uang Kegiatan tanpa meminta rincian pengeluaran tersebut.<br><em style="font-size: 10pt;">The school has full authority to allocate activity fee needs without requesting details of such expenditures.</em></li>
      <li>Sekolah berhak sepenuhnya menjalankan kegiatan siswa setiap tahun sesuai perencanaan tanpa mengintervensi.<br><em style="font-size: 10pt;">The school has full authority to conduct student activities annually according to plan without intervention.</em></li>
      <li>Sekolah dapat mempergunakan photo dan/atau video siswa yang berkaitan dengan kegiatan sekolah untuk kepentingan promosi/sosialisasi program sekolah.<br><em style="font-size: 10pt;">The school may use photos and/or videos of students related to school activities for school program promotion/socialization purposes.</em></li>
      <li>Dengan sepenuh hati, siap menerima dan menghadapi segala konsekuensi yang mungkin timbul apabila anak kami memiliki kebutuhan khusus (special needs).<br><em style="font-size: 10pt;">Wholeheartedly ready to accept and face all consequences that may arise if our child has special needs.</em></li>
    </ol>
  </div>

  <div class="highlight-text">
    <p style="text-align: justify; font-size: 12pt; margin: 0;">
      Demikian surat persetujuan biaya sekolah saya tanda tangani secara sadar dan tanpa ada tekanan dari pihak manapun.<br>
      <em style="font-size: 10pt;">Thus, I sign this school fee agreement letter consciously and without pressure from any party.</em>
    </p>
  </div>
  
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
          <p style="margin-bottom: 15px;">Yang Menyetujui,<br><em style="font-size: 10pt;">Agreed by,</em></p>
          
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
