@extends('layout.app')

{{-- The one way in: Google. There is no sign-up form and no password
     (App\Http\Controllers\Auth\AuthController says why). A first sign-in
     makes a customer account; staff and admins use the same button. --}}
@section('content')
    <div class="min-vh-100 d-flex align-items-center justify-content-center py-5 pt-auth-mobile" style="background-color: #05111a;">
        <!-- Background Decor -->
        <div class="position-absolute top-0 start-0 w-100 h-100 overflow-hidden" style="pointer-events: none;">
            <div class="position-absolute top-0 start-50 translate-middle bg-primary bg-opacity-20 rounded-circle blur-3xl opacity-50 auth-bg-blur"
                style="width: 600px; height: 600px; filter: blur(100px);"></div>
        </div>

        <!-- Logo Top Left -->
        <a href="{{ route('landing') }}" class="position-absolute top-0 start-0 m-3 m-md-4 z-3 auth-logo-link">
            <img src="{{ asset('FABLAB-LOGO.png') }}" alt="FABLAB" class="auth-logo">
        </a>

        <div class="container position-relative z-1 px-3 px-sm-4">
            <div class="row justify-content-center">
                <div class="col-12 col-sm-10 col-md-8 col-lg-6 col-xl-5">
                    <div class="auth-card p-3 p-sm-4 p-md-5 rounded-4 shadow-lg border border-white border-opacity-10 backdrop-blur text-center"
                        style="background-color: rgba(255, 255, 255, 0.05);">

                        <!-- Header -->
                        <div class="mb-4">
                            <h4 class="fw-bold text-white">Welcome to FABLAB</h4>
                            <p class="text-white-50 small mb-0">Sign in with your Google account to continue.</p>
                        </div>

                        <!-- Google Button -->
                        <a href="{{ route('auth.google') }}" id="googleSignIn"
                            class="btn btn-light w-100 fw-bold py-2 d-flex align-items-center justify-content-center gap-2 mb-4 text-decoration-none">
                            <img src="{{ asset('img/google-g.svg') }}" alt="Google"
                                style="width: 20px; height: 20px;">
                            <span id="googleSignInText">Continue with Google</span>
                        </a>

                        <p class="text-white-50 small mb-0">
                            New here? The same button creates your account the first time you sign in.
                        </p>

                        {{-- The privacy note ICTU asked for, like the one on CSPC's
                             profiling system: said before anything is collected. --}}
                        <div class="privacy-note mt-4 pt-3 text-start">
                            <i class="bi bi-shield-lock text-accent"></i>
                            <p class="small mb-0">
                                By continuing, you agree that the CSPC FabLab collects and uses your name, email,
                                mobile number and orders to process your orders, as explained in our
                                <a href="{{ route('privacy') }}" target="_blank" rel="noopener">Privacy Policy</a>,
                                in line with the Data Privacy Act of 2012 (RA 10173).
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        /* Responsive logo */
        .auth-logo {
            height: 60px;
        }

        @media (max-width: 575.98px) {
            .auth-logo {
                height: 42px;
            }
            .auth-bg-blur {
                width: 360px !important;
                height: 360px !important;
            }
        }

        @media (max-width: 767.98px) {
            .pt-auth-mobile {
                padding-top: 5rem !important;
            }
            .auth-card h4 {
                font-size: 1.2rem;
            }
            .auth-card .btn {
                font-size: 0.9rem;
            }
        }

        /* Mobile: tighter typography, components, and spacing */
        @media (max-width: 575.98px) {
            .auth-card h4 {
                font-size: 1.1rem;
            }
            .auth-card p.small {
                font-size: 0.75rem;
            }
            .auth-card .btn {
                font-size: 0.82rem;
                padding: 0.45rem 0.75rem;
            }
            .auth-card .btn-light img {
                width: 16px !important;
                height: 16px !important;
            }
            .auth-card .mb-4 {
                margin-bottom: 1rem !important;
            }
        }

        .privacy-note {
            display: flex;
            gap: 10px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: rgba(255, 255, 255, 0.55);
        }
        .privacy-note .bi { font-size: 1rem; line-height: 1.3; }
        .privacy-note a { color: #ffc508; text-decoration: none; font-weight: 600; }
        .privacy-note a:hover { text-decoration: underline; }
        .text-accent { color: #ffc508 !important; }

        /* Keep the button readable while Google loads (see the script below). */
        #googleSignIn.disabled {
            opacity: 1 !important;
            cursor: progress;
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Google's page can take a moment to open. Show that the click
            // registered, so nobody clicks again and starts a second sign-in.
            const button = document.getElementById('googleSignIn');
            const label = document.getElementById('googleSignInText');

            if (button && label) {
                button.addEventListener('click', function () {
                    button.classList.add('disabled');
                    label.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Opening Google...';
                });

                // Coming back with the browser's Back button shows the page
                // from cache, still saying "Opening Google...". Reset it.
                window.addEventListener('pageshow', function (event) {
                    if (event.persisted) {
                        button.classList.remove('disabled');
                        label.textContent = 'Continue with Google';
                    }
                });
            }
        });
    </script>
@endsection
