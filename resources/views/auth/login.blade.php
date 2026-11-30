@extends('layouts.auth')

@section('content')
<style>
    body {
        background: #f5f8fc;
    }

    /* Neutralize the layout's mobile card wrapper so the new card is the only surface */
    .card-primary.card-outline {
        padding: 0;
        background: transparent;
        border: 0;
        box-shadow: none;
    }

    .gh-auth {
        font-family: 'Source Sans Pro', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        color: #22384f;
        padding: 8px 0 16px;
    }

    .gh-card {
        box-sizing: border-box;
        width: 100%;
        max-width: 420px;
        margin: 0 auto;
        padding: 34px 30px 26px;
        background: #ffffff;
        border: 1px solid #e9f0f8;
        border-radius: 18px;
        box-shadow: 0 30px 60px -30px rgba(34, 56, 79, .30),
                    0 8px 20px -12px rgba(34, 56, 79, .10);
    }

    /* Branding */
    .gh-brand {
        text-align: center;
        margin-bottom: 28px;
    }

    .gh-brand-mark {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 48px;
        height: 48px;
        margin-bottom: 14px;
        border-radius: 14px;
        background: linear-gradient(145deg, #eef5fc 0%, #dbe8f6 100%);
        border: 1px solid #e1ecf8;
        color: #5c7691;
        font-size: 20px;
        box-shadow: inset 0 1px 0 #ffffff;
    }

    .gh-title {
        margin: 0;
        font-size: 22px;
        font-weight: 700;
        letter-spacing: -.2px;
        color: #22384f;
    }

    .gh-title span {
        font-weight: 400;
        color: #7e90a4;
    }

    .gh-subtitle {
        margin: 6px 0 0;
        font-size: 13px;
        letter-spacing: .3px;
        color: #8a9bad;
    }

    /* Alerts */
    .gh-card .content {
        margin: 0 0 18px;
        padding: 0;
        background: transparent;
    }

    .gh-card .content .container-fluid,
    .gh-card .content .row,
    .gh-card .content .col-12 {
        margin: 0;
        padding: 0;
    }

    .gh-card .alert {
        margin: 0 0 8px;
        padding: 11px 36px 11px 14px;
        border: 0;
        border-radius: 10px;
        font-size: 13px;
        line-height: 1.45;
        background: #fdf2f2;
        color: #a33a37;
        list-style: none;
    }

    .gh-card .alert-success {
        background: #eef8f1;
        color: #2f6b47;
    }

    .gh-card .alert li {
        list-style: none;
        padding-left: 0;
    }

    .gh-card .alert a.close {
        color: inherit;
        opacity: .55;
        text-shadow: none;
    }

    /* Fields */
    .gh-field {
        margin-bottom: 18px;
    }

    .gh-label {
        display: block;
        margin-bottom: 7px;
        font-size: 12px;
        font-weight: 600;
        letter-spacing: .6px;
        text-transform: uppercase;
        color: #7e90a4;
    }

    .gh-input {
        position: relative;
    }

    .gh-input .gh-icon {
        position: absolute;
        top: 50%;
        left: 15px;
        transform: translateY(-50%);
        font-size: 13px;
        color: #9aabba;
        pointer-events: none;
        transition: color .18s ease;
    }

    .gh-input:focus-within .gh-icon {
        color: #5c7691;
    }

    .gh-control {
        width: 100%;
        height: 48px;
        padding: 0 16px 0 40px;
        font-size: 15px;
        color: #22384f;
        background: #f8fbfe;
        border: 1px solid #e2ebf5;
        border-radius: 11px;
        outline: none;
        transition: border-color .18s ease, box-shadow .18s ease, background .18s ease;
    }

    .gh-control::placeholder {
        color: #a9b7c4;
    }

    .gh-control:focus {
        background: #ffffff;
        border-color: #a9c4e0;
        box-shadow: 0 0 0 4px rgba(140, 170, 202, .16);
    }

    .gh-control.is-invalid {
        border-color: #e2a8a5;
        background: #fffafa;
    }

    .gh-auth .invalid-feedback {
        display: block;
        margin-top: 6px;
        font-size: 12px;
        color: #b4483f;
    }

    /* Options row */
    .gh-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 8px;
        margin: 4px 0 22px;
        font-size: 13px;
    }

    .gh-check {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin: 0;
        font-weight: 400;
        color: #5f7286;
        cursor: pointer;
        user-select: none;
    }

    .gh-check input[type="checkbox"] {
        width: 16px;
        height: 16px;
        margin: 0;
        border: 1px solid #cddced;
        border-radius: 5px;
        background: #f8fbfe;
        accent-color: #6f8aa6;
        cursor: pointer;
    }

    .gh-link {
        color: #5c7691;
        font-weight: 600;
        text-decoration: none;
        transition: color .18s ease;
    }

    .gh-link:hover,
    .gh-link:focus {
        color: #3f5973;
        text-decoration: none;
    }

    /* Button */
    .gh-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        width: 100%;
        height: 48px;
        border: 0;
        border-radius: 11px;
        font-size: 15px;
        font-weight: 600;
        letter-spacing: .3px;
        color: #ffffff;
        background: linear-gradient(135deg, #7f9ab5 0%, #5c7691 100%);
        box-shadow: 0 14px 26px -14px rgba(92, 118, 145, .80);
        cursor: pointer;
        transition: transform .18s ease, box-shadow .18s ease, filter .18s ease;
    }

    .gh-btn:hover,
    .gh-btn:focus {
        color: #ffffff;
        filter: brightness(1.04);
        transform: translateY(-1px);
        box-shadow: 0 18px 30px -14px rgba(92, 118, 145, .85);
    }

    .gh-btn:active {
        transform: translateY(0);
        box-shadow: 0 10px 20px -14px rgba(92, 118, 145, .85);
    }

    .gh-btn i {
        font-size: 12px;
        opacity: .9;
    }

    .gh-foot {
        margin: 22px 0 0;
        text-align: center;
        font-size: 12px;
        letter-spacing: .2px;
        color: #a3b1bf;
    }

    @media (max-width: 991.98px) {
        .gh-card {
            padding: 28px 22px 22px;
        }
    }

    @media (max-width: 575.98px) {
        .gh-auth {
            padding: 16px 14px 28px;
        }

        .gh-card {
            padding: 28px 22px 22px;
            border-radius: 16px;
            box-shadow: 0 22px 44px -28px rgba(34, 56, 79, .35),
                        0 6px 16px -10px rgba(34, 56, 79, .10);
        }
    }
</style>

<div class="gh-auth">
    <div class="gh-card">
        <!-- Session Message Section Start -->
        @include('layouts.partials.error-message')
        <!-- Session Message Section End -->

        <!-- Branding Start -->
        <div class="gh-brand">
            <span class="gh-brand-mark"><i class="fas fa-layer-group"></i></span>
            <h1 class="gh-title">GleamHRM <span>Portal</span></h1>
            <p class="gh-subtitle">Human Resource Management System</p>
        </div>
        <!-- Branding End -->

        <!-- Login Form Start -->
        <form id="loginForm" method="POST" action="{{ route('login') }}">
            {{ csrf_field() }}

            <div class="gh-field">
                <label class="gh-label" for="email">E-Mail Address</label>
                <div class="gh-input">
                    <span class="gh-icon"><i class="fas fa-envelope"></i></span>
                    <input class="gh-control" type="email" name="official_email" id="email"
                           value="{{ old('official_email') }}" placeholder="you@company.com"
                           autocomplete="email" autofocus>
                </div>
            </div>

            <div class="gh-field">
                <label class="gh-label" for="password">Password</label>
                <div class="gh-input">
                    <span class="gh-icon"><i class="fas fa-lock"></i></span>
                    <input class="gh-control" name="password" id="password" type="password"
                           placeholder="Enter your password" autocomplete="current-password">
                </div>
            </div>

            <div class="gh-row">
                <label class="gh-check" for="remember">
                    <input type="checkbox" id="remember" name="remember">
                    <span>Remember me</span>
                </label>
                <a class="gh-link" href="{{ route('password.request') }}">Forgot password?</a>
            </div>

            <button type="submit" class="gh-btn">
                Login <i class="fas fa-arrow-right"></i>
            </button>
        </form>
        <!-- Login Form End -->

        <p class="gh-foot">&copy; {{ date('Y') }} GleamHRM &middot; Secure access to your HR workspace</p>
    </div>
</div>

<script>
    $(function () {
        $('#loginForm').validate({
            rules: {
                official_email: {
                    required: true,
                },
                password: {
                    required: true
                }
            },
            messages: {
                official_email: "Official email is required.",
                password: "Password is required."
            },
            errorElement: 'span',
            errorPlacement: function (error, element) {
                error.addClass('invalid-feedback');
                element.closest('.gh-field').append(error);
            },
            highlight: function (element, errorClass, validClass) {
                $(element).addClass('is-invalid');
            },
            unhighlight: function (element, errorClass, validClass) {
                $(element).removeClass('is-invalid');
            }
        });
    });
</script>
@stop
