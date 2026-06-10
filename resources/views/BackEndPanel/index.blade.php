<!DOCTYPE html>
<html lang="en" class="light-style layout-wide customizer-hide" dir="ltr" data-theme="theme-default" data-admin-assets-path="../admin-assets/" data-template="vertical-menu-template-free">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
  <title>Mohit Minerals Web : Administrator</title>
  <!-- Favicon -->
  <link rel="icon" type="image/x-icon" href="../admin-assets/img/favicon/favicon.png" />
  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="../admin-assets/vendor/fonts/boxicons.css" />
  <!-- Core CSS -->
  <link rel="stylesheet" href="../admin-assets/vendor/css/core.css" class="template-customizer-core-css" />
  <link rel="stylesheet" href="../admin-assets/vendor/css/theme-default.css" class="template-customizer-theme-css" />
  <link rel="stylesheet" href="../admin-assets/css/demo.css" />
  <!-- Vendors CSS -->
  <link rel="stylesheet" href="../admin-assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />
  <!-- Page CSS -->
  <link rel="stylesheet" href="../admin-assets/vendor/css/pages/page-auth.css" />
  <!-- Helpers -->
  <script src="../admin-assets/vendor/js/helpers.js"></script>
  <script src="../admin-assets/js/config.js"></script>
</head>
<body>
  <div class="container-xxl">
    <div class="authentication-wrapper authentication-basic container-p-y">
      <div class="authentication-inner">
        <div class="card">
          <div class="card-body">
            <div class="app-brand justify-content-center">
              <a href="javascript:void(0)" class="app-brand-link gap-2">
                <span class="app-brand-logo demo">
                  <img src="../admin-assets/img/favicon/logo.svg" alt="Avatar" />
                </span>
              </a>
            </div>
            <h4 class="mb-2">Welcome to Mohit Minerals ! 👋</h4>
            <p class="mb-4">Please sign-in to your account and start the adventure</p>
            <form id="LoginformValidation" class="mb-3" action="{{ url('/mohit-minerals-admin/login') }}" method="POST">
              @csrf
              <div class="mb-3">
                <label for="usename" class="form-label">Email or Username</label>
                <input type="text" class="form-control" id="username" name="username" placeholder="Enter username" value="{{old('username')}}" autofocus />
                @error('username')
                  <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                @enderror
              </div>
              <div class="mb-3 form-password-toggle">
                <div class="input-group input-group-merge">
                  <input type="password" id="password" class="form-control" name="password" placeholder="Enter password" aria-describedby="password" />
                  <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                </div>
                @error('password')
                  <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                @enderror
              </div>
              <div class="mb-3">
                <button class="btn btn-primary d-grid w-100" type="submit">Sign in</button>
                @if(session('fail'))
                  <span class="invalid-feedback" role="alert" style="display: block">{{ session('fail') }}</span>
                @endif
              </div>
            </form>
          </div>
          <footer class="content-footer footer bg-footer-theme">
            <div class="container-xxl d-flex flex-wrap justify-content-between py-2 flex-md-row flex-column">
              <div class="mb-2 mb-md-0">
                © <script>document.write(new Date().getFullYear());</script>,
                made with ❤️ by <a href="https://www.prettifycreative.com" target="_blank" class="footer-link fw-medium">Prettify Creative</a>
              </div>
            </div>
          </footer>
        </div>
      </div>
    </div>
  </div>
  <script src="../admin-assets/vendor/libs/jquery/jquery.js"></script>
  <script src="../admin-assets/vendor/libs/popper/popper.js"></script>
  <script src="../admin-assets/vendor/js/bootstrap.js"></script>
  <script src="../admin-assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>
  <script src="../admin-assets/vendor/js/menu.js"></script>
  <script src="../admin-assets/js/main.js"></script>
  <script async defer src="https://buttons.github.io/buttons.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>
  <script src="https://ajax.aspnetcdn.com/ajax/jquery.validate/1.11.1/jquery.validate.js"></script>
  <script type="text/javascript">
    $(function() {
      $("#LoginformValidation").validate({
        rules: {
          username: { required: true },
          password: { required: true }
        },
        messages: {
          username: { required: "Please enter username." },
          password: { required: "Please enter password." }
        }
      });
    });
  </script>
</body>
</html>
