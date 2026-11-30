<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @if(isset($platform->logo))
      <link rel="icon" type="image/png" sizes="16x16" href="{{asset($platform->logo)}}">
    @else
      <link rel="icon" type="image/png" sizes="16x16" href="{{asset('assets/images/company_logo.png')}}">
    @endif
    <title>GleamHRM Portal</title>

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ asset('assets/backend/plugins/fontawesome-free/css/all.min.css') }}">
    <!-- icheck bootstrap -->
    <link rel="stylesheet" href="{{ asset('assets/backend/plugins/icheck-bootstrap/icheck-bootstrap.min.css') }}">
    <!-- Theme style -->
    <link rel="stylesheet" href="{{ asset('assets/backend/dist/css/adminlte.min.css') }}">
    <!-- jQuery -->
    <script src="{{ asset('assets/backend/plugins/jquery/jquery.min.js') }}"></script>
    <!-- jquery-validation -->
    <script src="{{ asset('assets/backend/plugins/jquery-validation/jquery.validate.min.js') }}"></script>
    <script src="{{ asset('assets/backend/plugins/jquery-validation/additional-methods.min.js') }}"></script>

    <style>
      .gh-auth-shell {
        align-items: center;
        min-height: 100vh;
        margin: 0;
        padding: 28px 32px;
      }

      .gh-hero {
        position: relative;
        margin: 0;
        overflow: hidden;
        border-radius: 24px;
        border: 1px solid #e6eef7;
        background: #eef5fc;
        box-shadow: 0 30px 60px -32px rgba(34, 56, 79, .45),
                    0 12px 28px -18px rgba(34, 56, 79, .22);
      }

      .gh-hero img {
        display: block;
        width: 100%;
        height: min(78vh, 640px);
        object-fit: cover;
        object-position: center;
      }

      .gh-auth-form {
        display: flex;
        flex-direction: column;
        justify-content: center;
      }

      @media (max-width: 991.98px) {
        .gh-auth-shell {
          padding: 20px;
        }

        .gh-hero img {
          height: min(72vh, 560px);
        }
      }
    </style>
  </head>
  <body>
    <div class="row gh-auth-shell">
      <div class="col-md-7 d-none d-md-block">
        <figure class="gh-hero">
          <img src="{{ asset('assets/images/login-hero.jpg') }}" alt="Modern office workspace">
        </figure>
      </div>
      <div class="col-md-5 d-none d-md-block gh-auth-form">
        @yield('content')
      </div>
    </div>
    <div class="card-primary card-outline d-lg-none d-md-none d-sm-block mx-auto">
        @yield('content')
    </div>

    <!-- Bootstrap 4 -->
    <script src="{{ asset('assets/backend/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <!-- AdminLTE App -->
    <script src="{{ asset('assets/backend/dist/js/adminlte.min.js') }}"></script>
  </body>
</html>