
@extends('layoutfront')

@section('content')
  <section id="hero2" class="hero2 section">

    <div class="container" data-aos="fade-up" data-aos-delay="100">
      <!-- Language Switcher -->
      <div class="row justify-content-end mb-3">
        <div class="col-auto">
          <div class="btn-group" role="group">
            <button type="button" class="btn btn-outline-primary btn-sm" id="btnIndonesian" onclick="switchLanguage('id')">Bahasa Indonesia</button>
            <button type="button" class="btn btn-outline-primary btn-sm" id="btnEnglish" onclick="switchLanguage('en')">English</button>
          </div>
        </div>
      </div>

      <div class="row align-items-center justify-content-center">
        <div class="col-md-12">
          <div class="card shadow-lg rounded-3">
            <div class="card-body p-4">
              <h4 class="card-title mb-4 text-center" data-lang-id="Formulir Pendaftaran" data-lang-en="Registration Form">Formulir Pendaftaran</h4>

              <form id="formRegist">
                <div class="row align-items-center">
                  <!-- Nama -->
                  <div class="col-md-6 mb-3">
                    <label for="nama" class="form-label" data-lang-id="Nama Lengkap" data-lang-en="Full Name">Nama Lengkap</label>
                    <input type="text" class="form-control" id="nama" data-placeholder-id="Masukkan Nama Lengkap" data-placeholder-en="Enter Full Name" placeholder="Masukkan Nama Lengkap">
                  </div>

                  <div class="col-md-6 mb-3">
                    <label for="nama_ayah" class="form-label" data-lang-id="Nama Ayah" data-lang-en="Father's Name">Nama Ayah</label>
                    <input type="text" class="form-control" id="nama_ayah" data-placeholder-id="Masukkan Nama Ayah" data-placeholder-en="Enter Father's Name" placeholder="Masukkan Nama Ayah">
                  </div>

                  <div class="col-md-6 mb-3">
                    <label for="nama_panggilan" class="form-label" data-lang-id="Nama Panggilan" data-lang-en="Nickname">Nama Panggilan</label>
                    <input type="text" class="form-control" id="nama_panggilan" data-placeholder-id="Masukkan Nama Panggilan" data-placeholder-en="Enter Nickname" placeholder="Masukkan Nama Panggilan">
                  </div>

                  <div class="col-md-6 mb-3">
                    <label for="nama_ibu" class="form-label" data-lang-id="Nama Ibu" data-lang-en="Mother's Name">Nama Ibu</label>
                    <input type="text" class="form-control" id="nama_ibu" data-placeholder-id="Masukkan Nama Ibu" data-placeholder-en="Enter Mother's Name" placeholder="Masukkan Nama Ibu">
                  </div>

                  <div class="col-md-6 mb-3">
                    <label for="sekolah" class="form-label" data-lang-id="Sekolah" data-lang-en="School">Sekolah</label>
                    <select id="sekolah" class="form-select">
                      <option value="" data-lang-id="Pilih Sekolah" data-lang-en="Select School">Pilih Sekolah</option>
                      @if (isset($branches))
                        @foreach ($branches as $branch)
                          <option value="{{ $branch->id }}">{{ $branch->title }}</option>
                        @endforeach
                      @endif
                    </select>
                  </div>

                    <div class="col-md-6 mb-3">
                    <label class="form-label" data-lang-id="Tempat, Tanggal Lahir Ayah" data-lang-en="Father's Place, Date of Birth">Tempat, Tanggal Lahir Ayah</label>
                    <div class="row">
                      <div class="col-6">
                      <input type="text" class="form-control" id="tempat_lahir_ayah" data-placeholder-id="Masukkan Tempat Lahir Ayah" data-placeholder-en="Enter Father's Place of Birth" placeholder="Masukkan Tempat Lahir Ayah">
                      </div>
                      <div class="col-6">
                      <input type="date" class="form-control" id="tgl_lahir_ayah">
                      </div>
                    </div>
                    </div>
                  
                  <div class="col-md-6 mb-3">
                    <label for="tahun_ajaran" class="form-label" data-lang-id="Tahun Ajaran" data-lang-en="Academic Year">Tahun Ajaran</label>
                    <select id="tahun_ajaran" class="form-select">
                      <option value="" data-lang-id="Pilih Tahun Ajaran" data-lang-en="Select Academic Year">Pilih Tahun Ajaran</option>
                        @foreach ($school_year as $year)
                          <option value="{{ $year->id }}">{{ $year->year_start }} - {{ $year->year_end }}</option>
                        @endforeach
                    </select>
                  </div>

                    <div class="col-md-6 mb-3">
                    <label class="form-label" data-lang-id="Tempat, Tanggal Lahir Ibu" data-lang-en="Mother's Place, Date of Birth">Tempat, Tanggal Lahir Ibu</label>
                    <div class="row">
                      <div class="col-6">
                      <input type="text" class="form-control" id="tempat_lahir_ibu" data-placeholder-id="Masukkan Tempat Lahir Ibu" data-placeholder-en="Enter Mother's Place of Birth" placeholder="Masukkan Tempat Lahir Ibu">
                      </div>
                      <div class="col-6">
                      <input type="date" class="form-control" id="tgl_lahir_ibu">
                      </div>
                    </div>
                    </div>

                  <div class="col-md-6 mb-3">
                    <label for="tmpt_lahir" class="form-label" data-lang-id="Tempat Lahir" data-lang-en="Place of Birth">Tempat Lahir</label>
                    <input type="text" class="form-control" id="tmpt_lahir" data-placeholder-id="Masukkan Tempat Lahir" data-placeholder-en="Enter Place of Birth" placeholder="Masukkan Tempat Lahir">
                  </div>

                  
                  <div class="col-md-6 mb-3">
                    <label for="pekerjaan_ibu" class="form-label" data-lang-id="Pekerjaan Ibu" data-lang-en="Mother's Occupation">Pekerjaan Ibu</label>
                    <input type="text" class="form-control" id="pekerjaan_ibu" data-placeholder-id="Masukkan Pekerjaan Ibu" data-placeholder-en="Enter Mother's Occupation" placeholder="Masukkan Pekerjaan Ibu">
                  </div>

                  <div class="col-md-6 mb-3">
                    <label for="tgl_lahir" class="form-label" data-lang-id="Tanggal Lahir" data-lang-en="Date of Birth">Tanggal Lahir</label>
                    <input type="date" class="form-control" id="tgl_lahir">
                  </div>

                  <div class="col-md-6 mb-3">
                    <label for="pekerjaan_ayah" class="form-label" data-lang-id="Pekerjaan Ayah" data-lang-en="Father's Occupation">Pekerjaan Ayah</label>
                    <input type="text" class="form-control" id="pekerjaan_ayah" data-placeholder-id="Masukkan Pekerjaan Ayah" data-placeholder-en="Enter Father's Occupation" placeholder="Masukkan Pekerjaan Ayah">
                  </div>

                  <div class="col-md-6 mb-3">
                    <label for="agama" class="form-label" data-lang-id="Agama" data-lang-en="Religion">Agama</label>
                    <select id="agama" class="form-select">
                      <option value="" data-lang-id="Pilih Agama" data-lang-en="Select Religion">Pilih Agama</option>
                      <option value="islam" data-lang-id="Islam" data-lang-en="Islam">Islam</option>
                      <option value="kristen" data-lang-id="Kristen" data-lang-en="Christian">Kristen</option>
                      <option value="katolik" data-lang-id="Katolik" data-lang-en="Catholic">Katolik</option>
                      <option value="hindu" data-lang-id="Hindu" data-lang-en="Hindu">Hindu</option>
                      <option value="budha" data-lang-id="Budha" data-lang-en="Buddhist">Budha</option>
                      <option value="lainnya" data-lang-id="Lainnya" data-lang-en="Others">Lainnya</option>
                    </select>
                  </div>

                  <div class="col-md-6 mb-3">
                    <label for="penghasilan_ayah" class="form-label" data-lang-id="Penghasilan Ayah" data-lang-en="Father's Income">Penghasilan Ayah</label>
                    <input type="number" class="form-control" id="penghasilan_ayah" data-placeholder-id="Masukkan Penghasilan Ayah" data-placeholder-en="Enter Father's Income" placeholder="Masukkan Penghasilan Ayah">
                  </div>

                  <div class="col-md-6 mb-3">
                    <label for="alamat" class="form-label" data-lang-id="Alamat Tempat Tinggal" data-lang-en="Home Address">Alamat Tempat Tinggal</label>
                    <textarea class="form-control" id="alamat" rows="3" data-placeholder-id="Masukkan Alamat" data-placeholder-en="Enter Address" placeholder="Masukkan Alamat"></textarea>
                  </div>

                  <div class="col-md-6 mb-3">
                    <label for="penghasilan_ibu" class="form-label" data-lang-id="Penghasilan Ibu" data-lang-en="Mother's Income">Penghasilan Ibu</label>
                    <input type="number" class="form-control" id="penghasilan_ibu" data-placeholder-id="Masukkan Penghasilan Ibu" data-placeholder-en="Enter Mother's Income" placeholder="Masukkan Penghasilan Ibu">
                  </div>

                  <div class="col-md-6 mb-3">
                    <label for="jns_kelamin" class="form-label" data-lang-id="Jenis Kelamin" data-lang-en="Gender">Jenis Kelamin</label>
                    <select id="jns_kelamin" class="form-select">
                      <option value="" data-lang-id="Pilih Jenis Kelamin" data-lang-en="Select Gender">Pilih Jenis Kelamin</option>
                      <option value="laki-laki" data-lang-id="Laki-laki" data-lang-en="Male">Laki-laki</option>
                      <option value="perempuan" data-lang-id="Perempuan" data-lang-en="Female">Perempuan</option>
                    </select>
                  </div>
                  
                  <div class="col-md-6 mb-3">
                    <label for="ket_ayah" class="form-label" data-lang-id="Keterangan Ayah" data-lang-en="Father's Status">Keterangan Ayah</label>
                    <input type="text" class="form-control" id="ket_ayah" data-placeholder-id="Masih Ada/Meninggal Tahun" data-placeholder-en="Still Alive/Deceased Year" placeholder="Masih Ada/Meninggal Tahun">
                  </div>

                  <div class="col-md-6 mb-3">
                    <label for="asal_sekolah" class="form-label" data-lang-id="Asal Sekolah" data-lang-en="Previous School">Asal Sekolah</label>
                    <input type="text" class="form-control" id="asal_sekolah" data-placeholder-id="Masukkan Asal Sekolah" data-placeholder-en="Enter Previous School" placeholder="Masukkan Asal Sekolah">
                  </div>

                   <div class="col-md-6 mb-3">
                    <label for="ket_ibu" class="form-label" data-lang-id="Keterangan Ibu" data-lang-en="Mother's Status">Keterangan Ibu</label>
                    <input type="text" class="form-control" id="ket_ibu" data-placeholder-id="Masih Ada/Meninggal Tahun" data-placeholder-en="Still Alive/Deceased Year" placeholder="Masih Ada/Meninggal Tahun">
                  </div>

                  <div class="col-md-6 mb-3">
                    <label for="tinggal_dengan" class="form-label" data-lang-id="Tinggal Dengan" data-lang-en="Living With">Tinggal Dengan</label>
                    <input type="text" class="form-control" id="tinggal_dengan" data-placeholder-id="Orang Tua/Keluarga/Lain-lain" data-placeholder-en="Parents/Family/Others" placeholder="Orang Tua/Keluarga/Lain-lain">
                  </div>

                   <div class="col-md-6 mb-3">
                    <label for="telepon" class="form-label" data-lang-id="Nomor HP" data-lang-en="Phone Number">Nomor HP</label>
                    <input type="text" class="form-control" id="telepon" data-placeholder-id="Masukkan Nomor HP" data-placeholder-en="Enter Phone Number" placeholder="Masukkan Nomor HP">
                  </div>

                  <div class="col-md-6 mb-3">
                    <label for="jarak_sekolah" class="form-label" data-lang-id="Jarak ke Sekolah" data-lang-en="Distance to School">Jarak ke Sekolah</label>
                    <input type="text" class="form-control" id="jarak_sekolah" data-placeholder-id="Masukkan Jarak ke Sekolah" data-placeholder-en="Enter Distance to School" placeholder="Masukkan Jarak ke Sekolah">
                  </div>

                  <!-- Email -->
                  <div class="col-md-6 mb-3">
                    <label for="email" class="form-label" data-lang-id="Email" data-lang-en="Email">Email</label>
                    <input type="email" class="form-control" id="email" data-placeholder-id="Masukkan Email" data-placeholder-en="Enter Email" placeholder="Masukkan Email">
                  </div>

                  <!-- Checkbox Agreement -->
                  
                  <div class="col-12 mb-3">
                    <div class="form-check">
                      <input type="checkbox" class="form-check-input" id="setuju" required>
                      <label for="setuju" class="form-check-label" data-lang-id="Saya setuju dengan syarat dan ketentuan" data-lang-en="I agree to the terms and conditions">Saya setuju dengan syarat dan ketentuan</label>
                    </div>
                  </div>

                  <!-- Tombol Submit -->
                  <div class="col-12 text-center">
                    <button type="button" onclick="submitForm()" id="btnsubmit" class="btn btn-primary px-4">
                      <span id="btnText" data-lang-id="Kirim" data-lang-en="Submit">Kirim</span>
                      <span id="btnLoading" class="d-none">
                        <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                        <span data-lang-id="Mengirim..." data-lang-en="Submitting...">Mengirim...</span>
                      </span>
                    </button>
                  </div>
                </div>
              </form>

            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- Modal -->
    <div class="modal fade" id="modalKodeRegist" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 shadow-lg border-0 overflow-hidden">
          
          <!-- Header -->
          <div class="modal-header bg-gradient text-white position-relative" 
              style="background: linear-gradient(135deg, #28a745, #20c997); padding: 2rem 1.5rem;">
            <div class="text-center w-100">
              <div class="mb-3">
                <i class="bi bi-envelope-check-fill" style="font-size: 3rem; opacity: 0.9;"></i>
              </div>
              <h4 class="modal-title fw-bold mb-2">
                <span data-lang-id="Pendaftaran Berhasil!" data-lang-en="Registration Successful!">Pendaftaran Berhasil!</span>
              </h4>
              <p class="mb-0 opacity-90">
                <span data-lang-id="Kode registrasi telah dikirim" data-lang-en="Registration code has been sent">Kode registrasi telah dikirim</span>
              </p>
            </div>
            <button type="button" class="btn-close btn-close-white position-absolute" style="top: 1rem; right: 1rem;" data-bs-dismiss="modal"></button>
          </div>
          
          <!-- Body -->
          <div class="modal-body text-center p-4" style="background: linear-gradient(180deg, #f8f9fa, #ffffff);">
            <!-- Email Icon Animation -->
            <div class="mb-4">
              <div class="d-inline-block position-relative">
                <i class="bi bi-mailbox2" style="font-size: 4rem; color: #28a745;"></i>
                <div class="position-absolute top-0 start-100 translate-middle">
                  <span class="badge bg-success rounded-pill animate__animated animate__pulse animate__infinite">
                    <i class="bi bi-check-lg"></i>
                  </span>
                </div>
              </div>
            </div>
            
            <!-- Main Message -->
            <h5 class="text-dark fw-semibold mb-3">
              <span data-lang-id="Kode Registrasi Sudah Dikirim" data-lang-en="Registration Code Has Been Sent">Kode Registrasi Sudah Dikirim</span>
            </h5>
            
            <p class="text-muted mb-4 lh-base">
              <span data-lang-id="Silakan periksa kotak masuk email Anda untuk mendapatkan kode registrasi. Kode ini diperlukan untuk melanjutkan proses pendaftaran dan login ke sistem kami." 
                    data-lang-en="Please check your email inbox for the registration code. This code is required to continue the registration process and log into our system.">Silakan periksa kotak masuk email Anda untuk mendapatkan kode registrasi. Kode ini diperlukan untuk melanjutkan proses pendaftaran dan login ke sistem kami.</span>
            </p>
            
            <!-- Info Cards -->
            <div class="row g-3 mb-4">
              <div class="col-md-6">
                <div class="card border-0 bg-light h-100">
                  <div class="card-body p-3">
                    <i class="bi bi-clock-history text-primary mb-2" style="font-size: 1.5rem;"></i>
                    <h6 class="card-title mb-1">
                      <span data-lang-id="Waktu Pengiriman" data-lang-en="Delivery Time">Waktu Pengiriman</span>
                    </h6>
                    <small class="text-muted">
                      <span data-lang-id="1-3 menit" data-lang-en="1-3 minutes">1-3 menit</span>
                    </small>
                  </div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="card border-0 bg-light h-100">
                  <div class="card-body p-3">
                    <i class="bi bi-shield-check text-success mb-2" style="font-size: 1.5rem;"></i>
                    <h6 class="card-title mb-1">
                      <span data-lang-id="Keamanan" data-lang-en="Security">Keamanan</span>
                    </h6>
                    <small class="text-muted">
                      <span data-lang-id="Kode unik & aman" data-lang-en="Unique & secure code">Kode unik & aman</span>
                    </small>
                  </div>
                </div>
              </div>
            </div>
            
            <!-- Email Check Notice -->
            <div class="alert alert-info border-0 mb-0" style="background: rgba(13, 202, 240, 0.1);">
              <div class="d-flex align-items-center">
                <i class="bi bi-info-circle-fill text-info me-3" style="font-size: 1.2rem;"></i>
                <div class="text-start">
                  <small class="fw-semibold text-info mb-1 d-block">
                    <span data-lang-id="Tips:" data-lang-en="Tips:">Tips:</span>
                  </small>
                  <small class="text-muted">
                    <span data-lang-id="Jika tidak ada di kotak masuk, periksa folder Spam atau Junk Mail Anda." 
                          data-lang-en="If not in your inbox, please check your Spam or Junk Mail folder.">Jika tidak ada di kotak masuk, periksa folder Spam atau Junk Mail Anda.</span>
                  </small>
                </div>
              </div>
            </div>
          </div>
          
          <!-- Footer -->
          <div class="modal-footer border-0 bg-light justify-content-center p-4">
            <button type="button" class="btn btn-success btn-lg px-4 rounded-pill shadow-sm" data-bs-dismiss="modal">
              <i class="bi bi-check-lg me-2"></i>
              <span data-lang-id="Mengerti, Terima Kasih" data-lang-en="Understood, Thank You">Mengerti, Terima Kasih</span>
            </button>
          </div>
        </div>
      </div>
    </div>

  </section>
  <script>
    let currentLanguage = 'id';

    // Loading state functions
    function showLoading() {
      const btnText = document.getElementById('btnText');
      const btnLoading = document.getElementById('btnLoading');
      const btnSubmit = document.getElementById('btnsubmit');
      
      btnText.classList.add('d-none');
      btnLoading.classList.remove('d-none');
      btnSubmit.disabled = true;
    }

    function hideLoading() {
      const btnText = document.getElementById('btnText');
      const btnLoading = document.getElementById('btnLoading');
      const btnSubmit = document.getElementById('btnsubmit');
      
      btnText.classList.remove('d-none');
      btnLoading.classList.add('d-none');
      btnSubmit.disabled = false;
    }

    function switchLanguage(lang) {
      currentLanguage = lang;
      
      // Update button styles
      document.getElementById('btnIndonesian').classList.toggle('btn-primary', lang === 'id');
      document.getElementById('btnIndonesian').classList.toggle('btn-outline-primary', lang !== 'id');
      document.getElementById('btnEnglish').classList.toggle('btn-primary', lang === 'en');
      document.getElementById('btnEnglish').classList.toggle('btn-outline-primary', lang !== 'en');
      
      // Update all text elements
      const elements = document.querySelectorAll('[data-lang-id]');
      elements.forEach(element => {
        const text = element.getAttribute(`data-lang-${lang}`);
        if (text) {
          if (element.tagName === 'INPUT' || element.tagName === 'TEXTAREA') {
            element.placeholder = text;
          } else {
            element.textContent = text;
          }
        }
      });

      // Update select options
      updateSelectOptions(lang);
    }

    function updateSelectOptions(lang) {
      const selects = document.querySelectorAll('select option[data-lang-id]');
      selects.forEach(option => {
        const text = option.getAttribute(`data-lang-${lang}`);
        if (text) {
          option.textContent = text;
        }
      });
    }

    function kosong(){
      document.getElementById('formRegist').reset();
    }

    function submitForm() {
      // Show loading state immediately when function is called
      showLoading();
      
      // Ambil nilai dari setiap input
      const data = {
        nama: document.getElementById('nama').value,
        nama_panggilan: document.getElementById('nama_panggilan').value,
        jns_kelamin: document.getElementById('jns_kelamin').value,
        tmpt_lahir: document.getElementById('tmpt_lahir').value,
        tgl_lahir: document.getElementById('tgl_lahir').value,
        agama: document.getElementById('agama').value,
        alamat: document.getElementById('alamat').value,
        telepon: document.getElementById('telepon').value,
        email: document.getElementById('email').value,
        sekolah: document.getElementById('sekolah').value,
        tahun_ajaran: document.getElementById('tahun_ajaran').value,
        asal_sekolah: document.getElementById('asal_sekolah').value,
        jarak_sekolah: document.getElementById('jarak_sekolah').value,
        tinggal_dengan: document.getElementById('tinggal_dengan').value,
        nama_ayah: document.getElementById('nama_ayah').value,
        tempat_lahir_ayah: document.getElementById('tempat_lahir_ayah').value,
        tgl_lahir_ayah: document.getElementById('tgl_lahir_ayah').value,
        pekerjaan_ayah: document.getElementById('pekerjaan_ayah').value,
        ket_ayah: document.getElementById('ket_ayah').value,
        nama_ibu: document.getElementById('nama_ibu').value,
        tempat_lahir_ibu: document.getElementById('tempat_lahir_ibu').value,
        tgl_lahir_ibu: document.getElementById('tgl_lahir_ibu').value,
        pekerjaan_ibu: document.getElementById('pekerjaan_ibu').value,
        ket_ibu: document.getElementById('ket_ibu').value,
        penghasilan_ayah: document.getElementById('penghasilan_ayah').value,
        penghasilan_ibu: document.getElementById('penghasilan_ibu').value
      };
      
      // Validasi sederhana
      for (const key in data) {
        if (data[key] === '') {
          const fieldName = key.replace(/_/g, ' ');
          const message = currentLanguage === 'id' 
            ? `Field ${fieldName} harus diisi.`
            : `Field ${fieldName} must be filled.`;
          alert(message);
          hideLoading(); // Hide loading if validation fails
          return;
        }
      }

      

      $.ajax({
        url: "{{ route('register.post') }}",
        method: 'POST',
        headers: {
          'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        data: data,
        success: function(response) {
          hideLoading(); // Hide loading on success
          if(response.success == true){
            kosong();
            var myModal = new bootstrap.Modal(document.getElementById('modalKodeRegist'));
            myModal.show();
          } else {
            const message = currentLanguage === 'id' 
              ? 'Pendaftaran gagal: ' + response.message
              : 'Registration failed: ' + response.message;
            alert(message);
          }
        },
        error: function(xhr) {
          hideLoading(); // Hide loading on error
          const message = currentLanguage === 'id' 
            ? 'Terjadi kesalahan saat mengirim data.'
            : 'An error occurred while sending data.';
          alert(message);
        }
      });
    }

    // Initialize with Indonesian language
    document.addEventListener('DOMContentLoaded', function() {
      switchLanguage('id');
    });

  </script>
@endsection
