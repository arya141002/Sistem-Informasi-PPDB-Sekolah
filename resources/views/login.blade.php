<!DOCTYPE html>
<html lang="en">
<!-- [Head] start -->

<head>
  <title>Login | Mantis Bootstrap 5 Admin Template</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="description" content="Mantis is made using Bootstrap 5 design framework. Download the free admin template & use it for your project.">
  <meta name="keywords" content="Mantis, Dashboard UI Kit, Bootstrap 5, Admin Template, Admin Dashboard, CRM, CMS, Bootstrap Admin Template">
  <meta name="author" content="CodedThemes">

  <link rel="icon" href="{{ asset('assets/img/CIS_Logo.png') }}" type="image/x-icon"> <!-- [Google Font] Family -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700&display=swap" id="main-font-link">
  <link rel="stylesheet" href="{{ asset('assets2/fonts/tabler-icons.min.css') }}" >
  <link rel="stylesheet" href="{{ asset('assets2/fonts/feather.css') }}" >
  <link rel="stylesheet" href="{{ asset('assets2/fonts/fontawesome.css') }}" >
  <link rel="stylesheet" href="{{ asset('assets2/fonts/material.css') }}" >
  <link rel="stylesheet" href="{{ asset('assets2/css/style.css') }}" id="main-style-link" >
  <link rel="stylesheet" href="{{ asset('assets2/css/style-preset.css') }}" >
  <!-- Toastr CSS -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

</head>

<body>
  <!-- [ Pre-loader ] start -->
  <div class="loader-bg">
    <div class="loader-track">
      <div class="loader-fill"></div>
    </div>
  </div>
  <!-- [ Pre-loader ] End -->

  <div class="auth-main">
    <div class="auth-wrapper v3">
      <div class="auth-form">
        <div class="auth-header">
          <a href="#"><img src="{{ asset('assets/img/CIS_Logo.png') }}" alt="img" style="width: 5%"></a>
        </div>
        <div class="card my-5">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-end mb-4">
              <h3 class="mb-0"><b>{{ __('general.login') }}</b></h3>
            </div>
            <div class="form-group mb-3">
              <label class="form-label">@if(app()->getLocale() == 'en')Username @else Nama Pengguna @endif</label>
              <input type="email" class="form-control" id="username" placeholder="Email Address">
            </div>
            <div class="form-group mb-3">
              <label class="form-label">@if(app()->getLocale() == 'en')Password @else Kata Sandi @endif</label>
              <input type="password" class="form-control" id="password" placeholder="Password">
            </div>
            <div class="d-flex mt-1 justify-content-between">
              <h5 class="text-secondary f-w-400">@if(app()->getLocale() == 'en') <a href="#" class="text-primary">Forgot Password?</a> @else <a href="#" class="text-primary">Lupa Kata Sandi?</a> @endif</h5>
            </div>
            <div class="d-grid mt-4">
              <button type="button" class="btn btn-primary" onclick="login()" id="btnLogin">
                <span id="btnText">{{ __('general.login') }}</span>
                <span id="btnLoading" class="d-none">
                  <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                  @if(app()->getLocale() == 'en')
                    Logging in...
                  @else
                    Masuk...
                  @endif
                </span>
              </button>
            </div>
          </div>
        </div>
        <div class="auth-footer row">
          <!-- <div class=""> -->
            <div class="col my-1">
              <p class="m-0">Copyright © <a href="#">Chalidana Islamic School</a></p>
            </div>
            <div class="col-auto my-1">
              <ul class="list-inline footer-link mb-0">
                <li class="list-inline-item"><a href="#">Home</a></li>
                <li class="list-inline-item"><a href="#">Privacy Policy</a></li>
                <li class="list-inline-item"><a href="#">Contact us</a></li>
              </ul>
            </div>
          <!-- </div> -->
        </div>
      </div>
    </div>
  </div>
  <!-- [ Main Content ] end -->
  <!-- Required Js -->
  <script src="{{ asset('assets2/js/plugins/popper.min.js') }}"></script>
  <script src="{{ asset('assets2/js/plugins/simplebar.min.js') }}"></script>
  <script src="{{ asset('assets2/js/plugins/bootstrap.min.js') }}"></script>
  <script src="{{ asset('assets2/js/fonts/custom-font.js') }}"></script>
  <script src="{{ asset('assets2/js/pcoded.js') }}"></script>
  <script src="{{ asset('assets2/js/plugins/feather.min.js') }}"></script>
  <script src="{{ asset('assets/js/jquery-3.7.1.min.js')}}"></script>
  <!-- Toastr JS -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

  
  
  
  
  <script>layout_change('light');</script>
  
  
  
  
  <script>change_box_container('false');</script>
  
  
  
  <script>layout_rtl_change('false');</script>
  
  
  <script>preset_change("preset-1");</script>
  
  
  <script>font_change("Public-Sans");</script>
  <script>
    // Loading state functions
    function showLoading() {
      const btnText = document.getElementById('btnText');
      const btnLoading = document.getElementById('btnLoading');
      const btnLogin = document.getElementById('btnLogin');
      
      btnText.classList.add('d-none');
      btnLoading.classList.remove('d-none');
      btnLogin.disabled = true;
    }

    function hideLoading() {
      const btnText = document.getElementById('btnText');
      const btnLoading = document.getElementById('btnLoading');
      const btnLogin = document.getElementById('btnLogin');
      
      btnText.classList.remove('d-none');
      btnLoading.classList.add('d-none');
      btnLogin.disabled = false;
    }

    function login(){
      // Show loading state immediately when function is called
      showLoading();
      
      let username = document.getElementById('username').value;
      let password = document.getElementById('password').value;
      if(username == "" || password == ""){
        alert("Please fill in all fields.");
        hideLoading(); // Hide loading if validation fails
        return;
      }
      $.ajax({
        url: '{{ route('login') }}',
        type: 'POST',
        data: {
          username: username,
          password: password,
          _token: '{{ csrf_token() }}'
        },
        success: function(response) {
          hideLoading(); // Hide loading on success
          if(response.success){
            toastr.success('Login Success');
            setTimeout(() => {
              window.location.href = response.redirect_url; // Redirect to the specified URL
            }, 1500);
          } else {
            alert("Login failed! Please check your credentials.");
          }
        },
        error: function(xhr, status, error) {
          hideLoading(); // Hide loading on error
          toastr.error('Username or Password is incorrect');
        }
      });
    }
  </script>
  
    
 
</body>
<!-- [Body] end -->

</html>