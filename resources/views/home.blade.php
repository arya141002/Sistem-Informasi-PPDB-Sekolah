@extends('layoutfront')

@section('content')

<section id="hero" class="hero section">

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row align-items-center">
          <div class="col-lg-6">
            <div class="hero-content" data-aos="fade-up" data-aos-delay="200">
              <div class="company-badge mb-4">
                <i class="bi bi-gear-fill me-2"></i>
                Confident • Innovative • Smart
              </div>

              <h1 class="mb-4">
                @if(app()->getLocale()=='en')
                Online New Student Admissions
                @else
                Penerimaan Peserta Didik Baru Online
                @endif
                <br>
                <span class="accent-text">Chalidana Islamic School</span>
              </h1>

              <p class="mb-4 mb-md-5">
                @if(app()->getLocale()=='en')
                A web-based system to manage the registration and admission of new students in Chalidana Islamic School.
                @else
                Sistem berbasis web untuk mengelola pendaftaran dan penerimaan peserta didik baru di Chalidana Islamic School.
                @endif
              </p>

              <div class="hero-buttons">
                <a href="#about" class="btn btn-primary me-0 me-sm-2 mx-1">
                  @if(app()->getLocale()=='en')
                  Register Now
                  @else
                  Daftar Sekarang
                  @endif
                </a>
              </div>
            </div>
          </div>

          <div class="col-lg-6">
            <div class="hero-image" data-aos="zoom-out" data-aos-delay="300">
              <img src="assets/img/bg12.png" alt="Hero Image" class="img-fluid">
            </div>
          </div>
        </div>
      </div>

    </section>

<style>
@keyframes float {
  0%, 100% {
    transform: translateY(0px);
  }
  50% {
    transform: translateY(-20px);
  }
}

.btn-hero-primary:hover {
  transform: translateY(-3px);
  box-shadow: 0 12px 35px rgba(238, 90, 36, 0.6);
}

.btn-hero-primary:hover .btn-overlay {
  opacity: 1;
}

.btn-hero-secondary:hover {
  background: rgba(255,255,255,0.2);
  border-color: rgba(255,255,255,0.4);
  transform: translateY(-2px);
}

.hero-title {
  animation: slideInUp 1s ease-out;
}

@keyframes slideInUp {
  from {
    opacity: 0;
    transform: translateY(30px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.floating-card {
  backdrop-filter: blur(10px);
  border: 1px solid rgba(255,255,255,0.2);
}

.image-container:hover {
  transform: perspective(1000px) rotateY(-2deg) rotateX(2deg) scale(1.02);
  transition: all 0.6s ease;
}

@media (max-width: 768px) {
  .hero-title {
    font-size: 2.5rem !important;
  }
  
  .floating-card {
    display: none;
  }
  
  .hero-buttons {
    flex-direction: column;
    align-items: stretch;
  }
  
  .btn-hero-primary,
  .btn-hero-secondary {
    text-align: center;
    margin-bottom: 15px;
  }
  
  .image-container {
    transform: none !important;
  }
}

@media (max-width: 576px) {
  .hero-stats .col-4 {
    text-align: center !important;
  }
}
</style>



<section id="features" class="py-5" style="background: white; position: relative; overflow: hidden;">

  <div class="position-absolute w-100 h-100" style="background: url('data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22%3E%3Cdefs%3E%3Cpattern id=%22grain%22 patternUnits=%22userSpaceOnUse%22 width=%22100%22 height=%22100%22%3E%3Ccircle cx=%2225%22 cy=%2225%22 r=%221%22 fill=%22white%22 opacity=%220.1%22/%3E%3Ccircle cx=%2275%22 cy=%2275%22 r=%221%22 fill=%22white%22 opacity=%220.1%22/%3E%3Ccircle cx=%2250%22 cy=%2210%22 r=%220.5%22 fill=%22white%22 opacity=%220.1%22/%3E%3Ccircle cx=%2290%22 cy=%2240%22 r=%220.5%22 fill=%22white%22 opacity=%220.1%22/%3E%3C/pattern%3E%3C/defs%3E%3Crect width=%22100%22 height=%22100%22 fill=%22url(%23grain)%22/%3E%3C/svg%3E'); opacity: 0.3;"></div>
  
  <div class="container position-relative">
    <div class="row justify-content-center mb-5">
      <div class="col-lg-8 text-center">
        <h2 class="display-4 fw-bold text-white mb-3" data-aos="fade-up">{{ __('general.registration_flow')}}</h2>
        <p class="lead text-white-50" data-aos="fade-up" data-aos-delay="100">
          @if(app()->getLocale()=='en')
            Follow these simple steps to complete your registration process
          @else
            Ikuti langkah-langkah sederhana berikut untuk menyelesaikan proses pendaftaran Anda
          @endif
        </p>
      </div>
    </div>

    <div class="row g-4">
      <!-- Step 1 -->
      <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
        <div class="card h-100 border-0 shadow-lg" style="backdrop-filter: blur(20px); background: rgba(255, 255, 255, 0.95); border-radius: 20px; transform: perspective(1000px) rotateY(0deg); transition: all 0.3s ease;">
          <div class="card-body p-4 text-center position-relative">
            <div class="step-number mb-3" style="width: 60px; height: 60px; background: linear-gradient(135deg, #ff6b6b, #ee5a24); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto; box-shadow: 0 10px 30px rgba(238, 90, 36, 0.3);">
              <span class="fw-bold text-white fs-4">1</span>
            </div>
            <h4 class="fw-bold mb-3" style="color: #2c3e50;">
              @if(app()->getLocale()=='en')Registration @else Pendaftaran @endif
            </h4>
            <p class="text-muted lh-lg">
              @if(app()->getLocale()=='en')
                Register at <a href="{{ route('register') }}" target="_blank" class="text-decoration-none fw-semibold" style="color: #667eea;">our registration portal</a>. The system will send a registration code to your email.
              @else
                Lakukan pendaftaran di <a href="{{ route('register') }}" target="_blank" class="text-decoration-none fw-semibold" style="color: #667eea;">portal pendaftaran kami</a>. Sistem akan mengirim kode registrasi ke email Anda.
              @endif
            </p>
            <div class="position-absolute bottom-0 start-50 translate-middle-x" style="width: 50px; height: 3px; background: linear-gradient(90deg, #ff6b6b, #ee5a24); border-radius: 2px;"></div>
          </div>
        </div>
      </div>

      <!-- Step 2 -->
      <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
        <div class="card h-100 border-0 shadow-lg" style="backdrop-filter: blur(20px); background: rgba(255, 255, 255, 0.95); border-radius: 20px;">
          <div class="card-body p-4 text-center position-relative">
            <div class="step-number mb-3" style="width: 60px; height: 60px; background: linear-gradient(135deg, #4834d4, #686de0); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto; box-shadow: 0 10px 30px rgba(72, 52, 212, 0.3);">
              <span class="fw-bold text-white fs-4">2</span>
            </div>
            <h4 class="fw-bold mb-3" style="color: #2c3e50;">
              @if(app()->getLocale()=='en')
                Email Verification
              @else
                Verifikasi Email
              @endif
            </h4>
            <p class="text-muted lh-lg">
              @if(app()->getLocale()=='en')
                Check your email and use the registration code sent by the system to login to your account.
              @else
                Periksa email Anda dan gunakan kode registrasi yang dikirim sistem untuk login ke akun Anda.
              @endif
            </p>
            <div class="position-absolute bottom-0 start-50 translate-middle-x" style="width: 50px; height: 3px; background: linear-gradient(90deg, #4834d4, #686de0); border-radius: 2px;"></div>
          </div>
        </div>
      </div>

      <!-- Step 3 -->
      <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
        <div class="card h-100 border-0 shadow-lg" style="backdrop-filter: blur(20px); background: rgba(255, 255, 255, 0.95); border-radius: 20px;">
          <div class="card-body p-4 text-center position-relative">
            <div class="step-number mb-3" style="width: 60px; height: 60px; background: linear-gradient(135deg, #00d2d3, #54a0ff); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto; box-shadow: 0 10px 30px rgba(0, 210, 211, 0.3);">
              <span class="fw-bold text-white fs-4">3</span>
            </div>
            <h4 class="fw-bold mb-3" style="color: #2c3e50;">
              @if(app()->getLocale()=='en')
                Complete Profile
              @else
                Lengkapi Profil
              @endif
            </h4>
            <p class="text-muted lh-lg">
              @if(app()->getLocale()=='en')
                After logging in, complete your personal data and health information in the system.
              @else
                Setelah login, lengkapi data diri dan informasi kesehatan Anda di sistem.
              @endif
            </p>
            <div class="position-absolute bottom-0 start-50 translate-middle-x" style="width: 50px; height: 3px; background: linear-gradient(90deg, #00d2d3, #54a0ff); border-radius: 2px;"></div>
          </div>
        </div>
      </div>

      <!-- Step 4 -->
      <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="400">
        <div class="card h-100 border-0 shadow-lg" style="backdrop-filter: blur(20px); background: rgba(255, 255, 255, 0.95); border-radius: 20px;">
          <div class="card-body p-4 text-center position-relative">
            <div class="step-number mb-3" style="width: 60px; height: 60px; background: linear-gradient(135deg, #ffa726, #ff7043); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto; box-shadow: 0 10px 30px rgba(255, 167, 38, 0.3);">
              <span class="fw-bold text-white fs-4">4</span>
            </div>
            <h4 class="fw-bold mb-3" style="color: #2c3e50;">
              @if(app()->getLocale()=='en')
                Assessment & Observation
              @else
                Penilaian & Observasi
              @endif
            </h4>
            <p class="text-muted lh-lg">
              @if(app()->getLocale()=='en')
                The Admission Officer will conduct an assessment and observation to evaluate the child's readiness for school.
              @else
                Admission Officer akan melakukan penilaian dan observasi untuk mengevaluasi kesiapan anak masuk sekolah.
              @endif
            </p>
            <div class="position-absolute bottom-0 start-50 translate-middle-x" style="width: 50px; height: 3px; background: linear-gradient(90deg, #ffa726, #ff7043); border-radius: 2px;"></div>
          </div>
        </div>
      </div>

      <!-- Step 5 -->
      <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="500">
        <div class="card h-100 border-0 shadow-lg" style="backdrop-filter: blur(20px); background: rgba(255, 255, 255, 0.95); border-radius: 20px;">
          <div class="card-body p-4 text-center position-relative">
            <div class="step-number mb-3" style="width: 60px; height: 60px; background: linear-gradient(135deg, #26de81, #20bf6b); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto; box-shadow: 0 10px 30px rgba(38, 222, 129, 0.3);">
              <span class="fw-bold text-white fs-4">5</span>
            </div>
            <h4 class="fw-bold mb-3" style="color: #2c3e50;">
              @if(app()->getLocale()=='en')
                Acceptance Result
              @else
                Hasil Penerimaan
              @endif
            </h4>
            <p class="text-muted lh-lg">
              @if(app()->getLocale()=='en')
                The Admission Officer will send the final registration result via email. If accepted, you will receive payment instructions.
              @else
                Admission Officer akan mengirim hasil akhir pendaftaran melalui email. Jika diterima, Anda akan menerima instruksi pembayaran.
              @endif
            </p>
            <div class="position-absolute bottom-0 start-50 translate-middle-x" style="width: 50px; height: 3px; background: linear-gradient(90deg, #26de81, #20bf6b); border-radius: 2px;"></div>
          </div>
        </div>
      </div>

      <!-- Step 6 -->
      <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="600">
        <div class="card h-100 border-0 shadow-lg" style="backdrop-filter: blur(20px); background: rgba(255, 255, 255, 0.95); border-radius: 20px;">
          <div class="card-body p-4 text-center position-relative">
            <div class="step-number mb-3" style="width: 60px; height: 60px; background: linear-gradient(135deg, #a55eea, #8854d0); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto; box-shadow: 0 10px 30px rgba(165, 94, 234, 0.3);">
              <span class="fw-bold text-white fs-4">6</span>
            </div>
            <h4 class="fw-bold mb-3" style="color: #2c3e50;">
              @if(app()->getLocale()=='en')
                Payment & Confirmation
              @else
                Pembayaran & Konfirmasi
              @endif
            </h4>
            <p class="text-muted lh-lg">
              @if(app()->getLocale()=='en')
                Make the payment according to the instructions and confirm your payment by contacting us via WhatsApp to secure your seat.
              @else
                Lakukan pembayaran sesuai instruksi dan konfirmasi pembayaran dengan menghubungi kami via WhatsApp untuk mengamankan tempat Anda.
              @endif
            </p>
            <div class="position-absolute bottom-0 start-50 translate-middle-x" style="width: 50px; height: 3px; background: linear-gradient(90deg, #a55eea, #8854d0); border-radius: 2px;"></div>
          </div>
        </div>
      </div>
    </div>

    <!-- Progress Timeline -->
    <div class="row mt-5">
      <div class="col-12">
        <div class="d-none d-lg-block">
          <div class="timeline-container position-relative" style="height: 60px;">
            <div class="timeline-line position-absolute top-50 start-0 translate-middle-y" style="width: 100%; height: 4px; background: linear-gradient(90deg, #ff6b6b, #4834d4, #00d2d3, #ffa726, #26de81, #a55eea); border-radius: 2px; opacity: 0.3;"></div>
            <div class="timeline-dots d-flex justify-content-between align-items-center position-absolute w-100 top-50 translate-middle-y">
              <div class="timeline-dot" style="width: 16px; height: 16px; background: #ff6b6b; border-radius: 50%; border: 3px solid white; box-shadow: 0 0 0 2px #ff6b6b;"></div>
              <div class="timeline-dot" style="width: 16px; height: 16px; background: #4834d4; border-radius: 50%; border: 3px solid white; box-shadow: 0 0 0 2px #4834d4;"></div>
              <div class="timeline-dot" style="width: 16px; height: 16px; background: #00d2d3; border-radius: 50%; border: 3px solid white; box-shadow: 0 0 0 2px #00d2d3;"></div>
              <div class="timeline-dot" style="width: 16px; height: 16px; background: #ffa726; border-radius: 50%; border: 3px solid white; box-shadow: 0 0 0 2px #ffa726;"></div>
              <div class="timeline-dot" style="width: 16px; height: 16px; background: #26de81; border-radius: 50%; border: 3px solid white; box-shadow: 0 0 0 2px #26de81;"></div>
              <div class="timeline-dot" style="width: 16px; height: 16px; background: #a55eea; border-radius: 50%; border: 3px solid white; box-shadow: 0 0 0 2px #a55eea;"></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<style>
.card:hover {
  transform: translateY(-10px) scale(1.02);
  box-shadow: 0 20px 40px rgba(0,0,0,0.15) !important;
}

.step-number {
  position: relative;
  overflow: hidden;
}

.step-number::before {
  content: '';
  position: absolute;
  top: 50%;
  left: 50%;
  width: 0;
  height: 0;
  background: rgba(255,255,255,0.3);
  border-radius: 50%;
  transform: translate(-50%, -50%);
  transition: all 0.3s ease;
}

.card:hover .step-number::before {
  width: 100%;
  height: 100%;
}

@media (max-width: 768px) {
  .timeline-container {
    display: none !important;
  }
}
</style>

<section id="fee" class="py-5" style="background: white;">
  <div class="container">
    <!-- Section Title -->
    <div class="row justify-content-center mb-5">
      <div class="col-lg-8 text-center">
        <h2 class="display-4 fw-bold mb-3" style="color: #2c3e50;" data-aos="fade-up">
          @if(app()->getLocale()=='en')
            School Admission Fee
          @else
            Biaya Pendaftaran Sekolah
          @endif
        </h2>
        <p class="lead text-muted" data-aos="fade-up" data-aos-delay="100">
          @if(app()->getLocale()=='en')
            Transparent fee structure for Primary School and Preschool
          @else
            Struktur biaya transparan untuk Sekolah Dasar dan Prasekolah
          @endif
        </p>
      </div>
    </div>

    <!-- Fee Card -->
    <div class="row justify-content-center">
      <div class="col-lg-10">
        <div class="card border-0 shadow-lg" style="border-radius: 20px; overflow: hidden;" data-aos="fade-up" data-aos-delay="200">
          <!-- Card Header -->
          <div class="card-header text-center py-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none;">
            <h3 class="text-white fw-bold mb-0">
              @if(app()->getLocale()=='en')
                Primary School / Preschool
              @else
                Sekolah Dasar / Prasekolah
              @endif
            </h3>
          </div>

          <!-- Card Body -->
          <div class="card-body p-5">
            <div class="row">
              <!-- Fee Components -->
              <div class="col-lg-6 mb-4">
                <h4 class="fw-bold mb-4" style="color: #2c3e50;">
                  @if(app()->getLocale()=='en')
                    Fee Components
                  @else
                    Komponen Biaya
                  @endif
                </h4>
                <div class="fee-list">
                  <div class="fee-item d-flex align-items-center mb-3 p-3" style="background: #f8f9fa; border-radius: 10px; border-left: 4px solid #667eea;">
                    <div class="fee-icon me-3" style="width: 40px; height: 40px; background: linear-gradient(135deg, #667eea, #764ba2); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                      <i class="bi bi-check2-all text-white"></i>
                    </div>
                    <span class="fw-semibold">
                      @if(app()->getLocale()=='en')Registration Fee @else Biaya Pendaftaran @endif
                    </span>
                  </div>
                  
                  <div class="fee-item d-flex align-items-center mb-3 p-3" style="background: #f8f9fa; border-radius: 10px; border-left: 4px solid #4834d4;">
                    <div class="fee-icon me-3" style="width: 40px; height: 40px; background: linear-gradient(135deg, #4834d4, #686de0); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                      <i class="bi bi-check2-all text-white"></i>
                    </div>
                    <span class="fw-semibold">
                      @if(app()->getLocale()=='en')Entrance Tuition Fee @else Biaya Masuk @endif
                    </span>
                  </div>
                  
                  <div class="fee-item d-flex align-items-center mb-3 p-3" style="background: #f8f9fa; border-radius: 10px; border-left: 4px solid #00d2d3;">
                    <div class="fee-icon me-3" style="width: 40px; height: 40px; background: linear-gradient(135deg, #00d2d3, #54a0ff); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                      <i class="bi bi-check2-all text-white"></i>
                    </div>
                    <span class="fw-semibold">
                      @if(app()->getLocale()=='en')School Fee / Month @else Biaya Sekolah / Bulan @endif
                    </span>
                  </div>
                  
                  <div class="fee-item d-flex align-items-center mb-3 p-3" style="background: #f8f9fa; border-radius: 10px; border-left: 4px solid #ffa726;">
                    <div class="fee-icon me-3" style="width: 40px; height: 40px; background: linear-gradient(135deg, #ffa726, #ff7043); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                      <i class="bi bi-check2-all text-white"></i>
                    </div>
                    <span class="fw-semibold">
                      @if(app()->getLocale()=='en')Activity Fee / Year @else Biaya Kegiatan / Tahun @endif
                    </span>
                  </div>
                  
                  <div class="fee-item d-flex align-items-center p-3" style="background: #f8f9fa; border-radius: 10px; border-left: 4px solid #26de81;">
                    <div class="fee-icon me-3" style="width: 40px; height: 40px; background: linear-gradient(135deg, #26de81, #20bf6b); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                      <i class="bi bi-check2-all text-white"></i>
                    </div>
                    <span class="fw-semibold">
                      @if(app()->getLocale()=='en')POMG / Year @else POMG / Tahun @endif
                    </span>
                  </div>
                </div>
              </div>

              <!-- Important Information -->
              <div class="col-lg-6">
                <div class="info-section">
                  <!-- Note Card -->
                  <div class="info-card mb-4 p-4" style="background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%); border-radius: 15px; border-left: 5px solid #2196f3;">
                    <div class="d-flex align-items-start">
                      <div class="info-icon me-3 mt-1" style="width: 30px; height: 30px; background: #2196f3; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                        <i class="bi bi-info-lg text-white" style="font-size: 14px;"></i>
                      </div>
                      <div>
                        <h6 class="fw-bold mb-2" style="color: #1976d2;">
                          @if(app()->getLocale()=='en')Note: @else Catatan: @endif
                        </h6>
                        <p class="mb-0" style="color: #1565c0; font-size: 14px;">
                          @if(app()->getLocale()=='en')
                            The fee components are subject to change.
                          @else
                            Komponen biaya dapat berubah sewaktu-waktu.
                          @endif
                        </p>
                      </div>
                    </div>
                  </div>

                  <!-- Exclusion Card -->
                  <div class="info-card p-4" style="background: linear-gradient(135deg, #fff3e0 0%, #ffe0b2 100%); border-radius: 15px; border-left: 5px solid #ff9800;">
                    <div class="d-flex align-items-start">
                      <div class="info-icon me-3 mt-1" style="width: 30px; height: 30px; background: #ff9800; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                        <i class="bi bi-exclamation-triangle text-white" style="font-size: 14px;"></i>
                      </div>
                      <div>
                        <h6 class="fw-bold mb-3" style="color: #f57c00;">
                          @if(app()->getLocale()=='en')Exclusions: @else Pengecualian: @endif
                        </h6>
                        <div class="exclusion-list">
                          @if(app()->getLocale()=='en')
                            <div class="exclusion-item d-flex align-items-center mb-2">
                              <div class="exclusion-dot me-2" style="width: 8px; height: 8px; background: #ff9800; border-radius: 50%;"></div>
                              <span style="color: #ef6c00; font-size: 14px;">Uniform</span>
                            </div>
                            <div class="exclusion-item d-flex align-items-center mb-2">
                              <div class="exclusion-dot me-2" style="width: 8px; height: 8px; background: #ff9800; border-radius: 50%;"></div>
                              <span style="color: #ef6c00; font-size: 14px;">Textbooks</span>
                            </div>
                            <div class="exclusion-item d-flex align-items-center">
                              <div class="exclusion-dot me-2" style="width: 8px; height: 8px; background: #ff9800; border-radius: 50%;"></div>
                              <span style="color: #ef6c00; font-size: 14px;">Extracurricular</span>
                            </div>
                          @else
                            <div class="exclusion-item d-flex align-items-center mb-2">
                              <div class="exclusion-dot me-2" style="width: 8px; height: 8px; background: #ff9800; border-radius: 50%;"></div>
                              <span style="color: #ef6c00; font-size: 14px;">Seragam</span>
                            </div>
                            <div class="exclusion-item d-flex align-items-center mb-2">
                              <div class="exclusion-dot me-2" style="width: 8px; height: 8px; background: #ff9800; border-radius: 50%;"></div>
                              <span style="color: #ef6c00; font-size: 14px;">Buku Pelajaran</span>
                            </div>
                            <div class="exclusion-item d-flex align-items-center">
                              <div class="exclusion-dot me-2" style="width: 8px; height: 8px; background: #ff9800; border-radius: 50%;"></div>
                              <span style="color: #ef6c00; font-size: 14px;">Kegiatan Ekstrakurikuler</span>
                            </div>
                          @endif
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<style>
.fee-item:hover {
  transform: translateX(5px);
  transition: all 0.3s ease;
}

.info-card:hover {
  transform: translateY(-5px);
  transition: all 0.3s ease;
  box-shadow: 0 10px 30px rgba(0,0,0,0.1);
}

.fee-icon {
  transition: all 0.3s ease;
}

.fee-item:hover .fee-icon {
  transform: scale(1.1);
}
</style>
@endsection