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
      body {
        background: #f5f8fc;
      }

      .gh-auth-page {
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 100vh;
        margin: 0;
        padding: 32px;
      }

      .gh-auth-frame {
        display: grid;
        grid-template-columns: minmax(0, 1.3fr) minmax(0, 1fr);
        gap: 32px;
        align-items: stretch;
        width: 100%;
        max-width: 1120px;
      }

      /* Left brand panel */
      .gh-hero {
        position: relative;
        isolation: isolate;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: 24px;
        overflow: hidden;
        padding: 32px 36px 30px;
        border: 1px solid #e6eef7;
        border-radius: 24px;
        background: linear-gradient(160deg, #f4f9fd 0%, #e8f1fa 45%, #dbe7f4 100%);
        box-shadow: 0 30px 60px -32px rgba(34, 56, 79, .45),
                    0 12px 28px -18px rgba(34, 56, 79, .22);
        color: #22384f;
      }

      /* Soft decorative shapes */
      .gh-hero-deco {
        position: absolute;
        inset: 0;
        z-index: -1;
        overflow: hidden;
        pointer-events: none;
      }

      .gh-blob {
        position: absolute;
        border-radius: 50%;
      }

      .gh-blob-a {
        top: -120px;
        right: -110px;
        width: 340px;
        height: 340px;
        background: radial-gradient(circle at 32% 32%, rgba(255, 255, 255, .95), rgba(193, 214, 235, .50) 58%, rgba(193, 214, 235, 0) 72%);
      }

      .gh-blob-b {
        bottom: -100px;
        left: -80px;
        width: 280px;
        height: 280px;
        background: radial-gradient(circle at 60% 40%, rgba(255, 255, 255, .9), rgba(176, 201, 226, .45) 62%, rgba(176, 201, 226, 0) 76%);
      }

      .gh-blob-c {
        top: 34%;
        right: 14%;
        width: 150px;
        height: 150px;
        border: 1px solid rgba(92, 118, 145, .16);
      }

      .gh-hero-top {
        display: flex;
        align-items: center;
        gap: 12px;
      }

      .gh-hero-mark {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        border-radius: 12px;
        border: 1px solid #e1ecf8;
        background: linear-gradient(145deg, #ffffff 0%, #e3eef9 100%);
        box-shadow: 0 10px 18px -14px rgba(34, 56, 79, .55);
        color: #5c7691;
        font-size: 16px;
      }

      .gh-hero-brand {
        font-size: 14px;
        font-weight: 700;
        letter-spacing: .8px;
        text-transform: uppercase;
        color: #5c7691;
      }

      .gh-hero-copy {
        max-width: 390px;
      }

      .gh-hero-copy h2 {
        margin: 0 0 12px;
        font-size: 30px;
        font-weight: 700;
        line-height: 1.28;
        letter-spacing: -.4px;
        color: #1f3548;
      }

      .gh-hero-copy p {
        margin: 0;
        font-size: 14.5px;
        line-height: 1.65;
        color: #52687f;
      }

      /* Simple HR illustration (abstract directory rows) */
      .gh-illus {
        position: relative;
        width: 100%;
        max-width: 370px;
        margin: 4px 0 2px;
      }

      .gh-illus-card {
        padding: 18px 18px 8px;
        border: 1px solid rgba(255, 255, 255, .9);
        border-radius: 16px;
        background: rgba(255, 255, 255, .72);
        box-shadow: 0 20px 36px -26px rgba(34, 56, 79, .6);
      }

      .gh-illus-head {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 12px;
      }

      .gh-illus-head i:first-child {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #b9cde2;
      }

      .gh-illus-head i:last-child {
        width: 74px;
        height: 8px;
        border-radius: 4px;
        background: #e2ecf6;
      }

      .gh-illus-row {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 0;
        border-top: 1px solid rgba(92, 118, 145, .10);
      }

      .gh-illus-head + .gh-illus-row {
        border-top: 0;
      }

      .gh-ava {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 32px;
        width: 32px;
        height: 32px;
        border: 1px solid #e4eef8;
        border-radius: 50%;
        background: linear-gradient(145deg, #eaf3fb 0%, #d3e3f2 100%);
        color: #7b94ac;
        font-size: 12px;
      }

      .gh-illus-lines {
        display: flex;
        flex: 1 1 auto;
        flex-direction: column;
        gap: 6px;
        min-width: 0;
      }

      .gh-illus-lines i {
        display: block;
        height: 7px;
        border-radius: 4px;
        background: #e2ecf6;
      }

      .gh-illus-tag {
        flex: 0 0 auto;
        padding: 3px 8px;
        border-radius: 6px;
        background: #eef5fc;
        color: #5c7691;
        font-size: 10px;
        font-weight: 600;
        letter-spacing: .4px;
        text-transform: uppercase;
      }

      .gh-float {
        position: absolute;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 44px;
        height: 44px;
        border: 1px solid #eaf2fa;
        border-radius: 13px;
        background: #ffffff;
        box-shadow: 0 16px 28px -18px rgba(34, 56, 79, .6);
        color: #5c7691;
        font-size: 15px;
        z-index: 1;
      }

      .gh-float-cal {
        top: -16px;
        right: -14px;
      }

      .gh-float-clock {
        bottom: 28px;
        left: -16px;
      }

      .gh-hero-feats {
        display: flex;
        flex-wrap: wrap;
        gap: 10px 22px;
        margin: 0;
        padding: 16px 0 0;
        border-top: 1px solid rgba(92, 118, 145, .14);
        list-style: none;
      }

      .gh-hero-feats li {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 12.5px;
        letter-spacing: .2px;
        color: #52687f;
      }

      .gh-hero-feats i {
        font-size: 12px;
        color: #7b94ac;
      }

      /* Right form column */
      .gh-auth-form {
        display: flex;
        flex-direction: column;
        justify-content: center;
      }

      .gh-auth-form > * {
        width: 100%;
      }

      @media (max-width: 991.98px) {
        .gh-auth-page {
          padding: 24px 20px;
        }

        .gh-auth-frame {
          grid-template-columns: minmax(0, 1fr);
        }

        .gh-hero {
          display: none;
        }
      }

      @media (max-width: 575.98px) {
        .gh-auth-page {
          padding: 20px 14px 28px;
        }
      }
    </style>
  </head>
  <body>
    <main class="gh-auth-page">
      <div class="gh-auth-frame">
        <aside class="gh-hero">
          <div class="gh-hero-deco" aria-hidden="true">
            <span class="gh-blob gh-blob-a"></span>
            <span class="gh-blob gh-blob-b"></span>
            <span class="gh-blob gh-blob-c"></span>
          </div>

          <div class="gh-hero-top">
            <span class="gh-hero-mark"><i class="fas fa-layer-group"></i></span>
            <span class="gh-hero-brand">GleamHRM</span>
          </div>

          <div class="gh-hero-copy">
            <h2>Manage your people, simply.</h2>
            <p>Attendance, leave, payroll and employee records &mdash; one calm workspace for your whole team.</p>
          </div>

          <div class="gh-illus" aria-hidden="true">
            <div class="gh-illus-card">
              <div class="gh-illus-head"><i></i><i></i></div>
              <div class="gh-illus-row">
                <span class="gh-ava"><i class="fas fa-user"></i></span>
                <span class="gh-illus-lines"><i style="width: 76%"></i><i style="width: 48%"></i></span>
                <span class="gh-illus-tag">Present</span>
              </div>
              <div class="gh-illus-row">
                <span class="gh-ava"><i class="fas fa-user"></i></span>
                <span class="gh-illus-lines"><i style="width: 62%"></i><i style="width: 40%"></i></span>
                <span class="gh-illus-tag">On leave</span>
              </div>
              <div class="gh-illus-row">
                <span class="gh-ava"><i class="fas fa-user"></i></span>
                <span class="gh-illus-lines"><i style="width: 70%"></i><i style="width: 34%"></i></span>
                <span class="gh-illus-tag">Shift</span>
              </div>
            </div>
            <span class="gh-float gh-float-cal"><i class="fas fa-calendar-alt"></i></span>
            <span class="gh-float gh-float-clock"><i class="fas fa-clock"></i></span>
          </div>

          <ul class="gh-hero-feats">
            <li><i class="fas fa-users"></i> People</li>
            <li><i class="fas fa-calendar-check"></i> Leave</li>
            <li><i class="fas fa-clock"></i> Attendance</li>
            <li><i class="fas fa-id-card"></i> Records</li>
          </ul>
        </aside>

        <div class="gh-auth-form">
          @yield('content')
        </div>
      </div>
    </main>

    <!-- Bootstrap 4 -->
    <script src="{{ asset('assets/backend/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <!-- AdminLTE App -->
    <script src="{{ asset('assets/backend/dist/js/adminlte.min.js') }}"></script>
  </body>
</html>
