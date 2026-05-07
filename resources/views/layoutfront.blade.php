<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale() ) }}">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Pendaftaran Siswa Baru</title>
  <meta name="description" content="">
  <meta name="keywords" content="">

  <!-- Favicons -->
  <link href="{{ asset('assets/img/CIS_Logo.png') }}" rel="icon">
  <link href="{{ asset('assets/img/CIS_Logo.png') }}" rel="apple-touch-icon">

  <link rel="stylesheet" href="{{ asset('assets/css/plugins/notifier.css')}}">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Inter:wght@100;200;300;400;500;600;700;800;900&family=Nunito:ital,wght@0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/aos/aos.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/glightbox/css/glightbox.min.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/swiper/swiper-bundle.min.css') }}" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.css" rel="stylesheet">
   <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/qrcodejs/qrcode.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
  <script src="{{ asset('assets/js/jquery-3.7.1.min.js')}}"></script>




  <!-- Main CSS File -->
  <link href="{{ asset('assets/css/main.css') }}" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('style.css') }}" >

</head>

<body class="index-page">

  <header id="header" class="header d-flex align-items-center fixed-top">
    <div class="header-container container-fluid container-xl position-relative d-flex align-items-center justify-content-between">

      <a href="index.html" class="logo d-flex align-items-center me-auto me-xl-0">
        <img src="{{ asset('assets/img/CIS_Branding_Logo.png') }}" alt="">
      </a>

      <nav id="navmenu" class="navmenu">
        <ul>
          <li><a href="/" class="active">{{ __('general.home') }}</a></li>
          @if (Request::is('/'))
            <li><a href="#features">{{ __('general.registration_flow') }}</a></li>
            <li><a href="#fee">{{ __('general.registration_fee') }}</a></li>
          @else
            <li><a href="{{ url('/#features') }}">{{ __('general.registration_flow') }}</a></li>
            <li><a href="{{ url('/#fee') }}">{{ __('general.registration_fee') }}</a></li>
          @endif
          <li><a href="{{ route('contact.us')}}">{{ __('general.faq') }}</a></li>
          <li class="d-xl-none">
             @if(session()->has('student_id'))
              <a href="#" class="text-decoration-none">{{ session('nama_siswa') }}</a>
              <a href="#" class="text-decoration-none">Kode Regist: {{ session('kode_regist') }}</a>
              <a href="{{ route('user.home') }}" class="text-decoration-none">{{ __('general.continue_data_entry') }}</a>
              <a class="text-danger" href="{{ route('logout') }}">
                Logout
              </a>
             @else
              <a class="dropdown-item" href="{{ route('login.student') }}">{{ __('general.login') }} New Student</a>
              <a class="dropdown-item" href="{{ route('login') }}">{{ __('general.login') }} Admin</a>
             @endif
          </li>
          {{-- Language dropdown untuk mobile --}}
          <li class="d-xl-none dropdown">
            <a class="dropdown-toggle" href="#" data-bs-toggle="dropdown">
              @if(app()->getLocale()=='en')
                🌐 EN
              @else
                🌐 ID
              @endif
            </a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="{{ url('locale/id') }}">Bahasa Indonesia</a></li>
              <li><a class="dropdown-item" href="{{ url('locale/en') }}">English</a></li>
            </ul>
          </li>
        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>

      {{-- Language dropdown hanya desktop --}}
      <div class="dropdown d-none d-xl-block">                            
        <a class="nav-link btn btn-warning dropdown-toggle m-1" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
          @if(app()->getLocale()=='en')
            <i class="fas fa-globe"></i> EN
          @else
            <i class="fas fa-globe"></i> ID
          @endif 
        </a>
        <ul class="dropdown-menu">
          <li><a class="dropdown-item" href="{{ url('locale/id') }}">BAHASA INDONESIA</a></li>
          <li><a class="dropdown-item" href="{{ url('locale/en') }}">ENGLISH</a></li>
        </ul>
      </div>

      {{-- Login dropdown hanya desktop --}}
      <div class="btn-group d-none d-xl-block">
        @if(session()->has('student_id'))
          <button type="button" class="btn btn-success dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
            {{ session('nama_siswa') }}
          </button>
          <ul class="dropdown-menu">
            <li>
              <span class="dropdown-item-text">
                <strong>Kode Regist:</strong> {{ session('kode_regist') }}
              </span>
            </li>
            <li><hr class="dropdown-divider"></li>
            <li>
              <a class="dropdown-item" href="{{ route('user.home') }}">
                {{ __('general.continue_data_entry') }}
              </a>
            </li>
            <li>
              <a class="dropdown-item text-danger" href="{{ route('logout') }}">
                Logout
              </a>
            </li>
          </ul>
        @else
          <button type="button" class="btn btn-primary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
            {{ __('general.login') }}
          </button>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="{{ route('login.student') }}">{{ __('general.login') }} New Student</a></li>
            <li><a class="dropdown-item" href="{{ route('login') }}">{{ __('general.login') }} Admin</a></li>
          </ul>
        @endif
      </div>

    </div>
  </header>

  <main class="main">

   @yield('content')


  </main>


  <footer id="footer" class="footer bg-dark text-light">
    <div class="container footer-top py-5">
      <!-- Logo and Tagline Section -->
      <div class="row gy-4 mb-5">
        <div class="col-lg-5 col-md-12 footer-logo">
          <a href="index.html" class="logo d-flex mb-3">
            <img src="{{ asset('assets/img/CIS_Branding_Logo.png')}}" alt="Logo" style="max-width: 280px; height: auto;">
          </a>
          <p class="footer-tagline" style="font-family: 'Inter', 'Nunito', 'Roboto', sans-serif; font-weight: 600; font-size: 1.3rem; color: #f8f9fa; line-height: 1.4;">
            @if(app()->getLocale()=='en')
              Where Confident, Innovative,<br>And Smart Future Leaders Grow!
            @else
              Tempat Berkembangnya Pemimpin Masa Depan yang Percaya Diri, Inovatif, dan Cerdas!
            @endif
          </p>
        </div>
        <div class="col-lg-7 col-md-12">
          <div class="row">
            <div class="col-md-6 mb-4">
              <h5 class="fw-bold mb-3" style="color: #ff9800; font-family: 'Inter', sans-serif; letter-spacing: 0.5px;">Contact Information</h5>
              <p><i class="bi bi-envelope-fill me-2" style="color: #ff9800;"></i><strong>Email:</strong> admission@chalidanaislamicschool.sch.id</p>
              <div class="social-links d-flex mt-3">
                <a href="https://www.youtube.com/@chalidanaschool" class="me-3 social-icon"><i class="bi bi-youtube fs-4"></i></a>
                <a href="https://www.instagram.com/chalidanaschool/" class="social-icon"><i class="bi bi-instagram fs-4"></i></a>
              </div>
            </div>
            <div class="col-md-6 mb-4">
              <h5 class="fw-bold mb-3" style="color: #ff9800; font-family: 'Inter', sans-serif; letter-spacing: 0.5px;">Quick Links</h5>
              <ul class="list-unstyled">
                <li class="mb-2"><a href="#" class="text-decoration-none footer-link">Home</a></li>
                <li class="mb-2"><a href="https://www.termsfeed.com/live/c84893f5-58d5-49aa-9325-da15bf0e6431" class="text-decoration-none footer-link">Privacy Policy</a></li>
                <li class="mb-2"><a href="#" class="text-decoration-none footer-link">Terms of Service</a></li>
              </ul>
            </div>
          </div>
        </div>
      </div>

      <!-- Campus Locations Section -->
      <div class="row gy-4 mb-4">
        <div class="col-12 mb-3">
          <h4 class="fw-bold text-center" style="color: #ff9800; font-family: 'Inter', sans-serif; letter-spacing: 1px;">Our Campus Locations</h4>
        </div>
        <div class="col-lg-4 col-md-6 mb-4">
          <div class="campus-card h-100 p-4 border-start border-warning border-3">
            <h5 class="fw-bold mb-3" style="color: #f8f9fa; font-family: 'Inter', sans-serif;">
              <i class="bi bi-geo-alt-fill me-2" style="color: #ff9800;"></i>CIS Malang
            </h5>
            <p class="mb-2" style="color: #dee2e6; font-family: 'Nunito', sans-serif;">de Cassablanca Residence</p>
            <p class="mb-3" style="color: #dee2e6; font-family: 'Nunito', sans-serif;">Malang, Jawa Timur</p>
            <p class="mb-0">
              <i class="bi bi-telephone-fill me-2" style="color: #ff9800;"></i>
              <a href="tel:+6282288999191" class="text-decoration-none" style="color: #f8f9fa; font-weight: 600;">+62 822 8899 9191</a>
            </p>
          </div>
        </div>
        <div class="col-lg-4 col-md-6 mb-4">
          <div class="campus-card h-100 p-4 border-start border-warning border-3">
            <h5 class="fw-bold mb-3" style="color: #f8f9fa; font-family: 'Inter', sans-serif;">
              <i class="bi bi-geo-alt-fill me-2" style="color: #ff9800;"></i>CIS Juanda
            </h5>
            <p class="mb-2" style="color: #dee2e6; font-family: 'Nunito', sans-serif;">Safira Juanda Resort</p>
            <p class="mb-3" style="color: #dee2e6; font-family: 'Nunito', sans-serif;">Sidoarjo, Jawa Timur</p>
            <p class="mb-0">
              <i class="bi bi-telephone-fill me-2" style="color: #ff9800;"></i>
              <a href="tel:+6281211124131" class="text-decoration-none" style="color: #f8f9fa; font-weight: 600;">+62 812 1112 4131</a>
            </p>
          </div>
        </div>
        <div class="col-lg-4 col-md-6 mb-4">
          <div class="campus-card h-100 p-4 border-start border-warning border-3">
            <h5 class="fw-bold mb-3" style="color: #f8f9fa; font-family: 'Inter', sans-serif;">
              <i class="bi bi-geo-alt-fill me-2" style="color: #ff9800;"></i>CIS Menganti
            </h5>
            <p class="mb-2" style="color: #dee2e6; font-family: 'Nunito', sans-serif;">Puri Safira Regency</p>
            <p class="mb-3" style="color: #dee2e6; font-family: 'Nunito', sans-serif;">Gresik, Jawa Timur</p>
            <p class="mb-0">
              <i class="bi bi-telephone-fill me-2" style="color: #ff9800;"></i>
              <a href="tel:+6281231113232" class="text-decoration-none" style="color: #f8f9fa; font-weight: 600;">+62 812 3111 3232</a>
            </p>
          </div>
        </div>
      </div>
    </div>

    <!-- Copyright Section -->
    <div class="border-top border-secondary">
      <div class="container py-4">
        <div class="row align-items-center">
          <div class="col-md-8">
            <p class="mb-0 text-center text-md-start" style="color: #adb5bd;">
              © <span>Copyright</span> <strong class="sitename" style="color: #ff9800;">Chalidana Islamic School</strong> 
              <span>All Rights Reserved</span>
            </p>
          </div>
          <div class="col-md-4 text-center text-md-end mt-2 mt-md-0">
            <small style="color: #6c757d;">Developed with ❤️ for Education</small>
          </div>
        </div>
      </div>
    </div>

    <style>
      .footer {
        background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
        position: relative;
      }
      
      .footer::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #ff9800 0%, #ffc107 100%);
      }
      
      .social-icon {
        color: #dee2e6;
        transition: all 0.3s ease;
        padding: 8px;
        border-radius: 50%;
        background: rgba(255, 152, 0, 0.1);
      }
      
      .social-icon:hover {
        color: #ff9800;
        background: rgba(255, 152, 0, 0.2);
        transform: translateY(-2px);
      }
      
      .footer-link {
        color: #dee2e6;
        transition: color 0.3s ease;
      }
      
      .footer-link:hover {
        color: #ff9800;
      }
      
      .campus-card {
        background: rgba(255, 255, 255, 0.05);
        border-radius: 8px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
      }
      
      .campus-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(255, 152, 0, 0.1);
      }
    </style>
  </footer>

  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Vendor JS Files -->
  <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('assets/vendor/php-email-form/validate.js') }}"></script>
  <script src="{{ asset('assets/vendor/aos/aos.js') }}"></script>
  <script src="{{ asset('assets/vendor/glightbox/js/glightbox.min.js') }}"></script>
  <script src="{{ asset('assets/vendor/swiper/swiper-bundle.min.js') }}"></script>
  <script src="{{ asset('assets/vendor/purecounter/purecounter_vanilla.js') }}"></script>

  <!-- Main JS File -->
  <script src="{{ asset('assets/js/main.js') }}"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="https://www.google.com/recaptcha/api.js" async defer></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>


</body>

</html>