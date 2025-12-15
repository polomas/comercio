<!doctype html>
<html lang="en">
<!--begin::Head-->

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>AdminLTE 4 | Login Page v2</title>
    <!--begin::Primary Meta Tags-->
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="title" content="AdminLTE 4 | Login Page v2" />
    <meta name="author" content="ColorlibHQ" />
    <meta name="description"
        content="AdminLTE is a Free Bootstrap 5 Admin Dashboard, 30 example pages using Vanilla JS." />
    <meta name="keywords"
        content="bootstrap 5, bootstrap, bootstrap 5 admin dashboard, bootstrap 5 dashboard, bootstrap 5 charts, bootstrap 5 calendar, bootstrap 5 datepicker, bootstrap 5 tables, bootstrap 5 datatable, vanilla js datatable, colorlibhq, colorlibhq dashboard, colorlibhq admin dashboard" />
    <!--end::Primary Meta Tags-->
    <!--begin::Fonts-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css"
        integrity="sha256-tXJfXfp6Ewt1ilPzLDtQnJV4hclT9XuaZUKyUvmyr+Q=" crossorigin="anonymous" />
    <!--end::Fonts-->
    <!--begin::Third Party Plugin(OverlayScrollbars)-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.10.1/styles/overlayscrollbars.min.css"
        integrity="sha256-tZHrRjVqNSRyWg2wbppGnT833E/Ys0DHWGwT04GiqQg=" crossorigin="anonymous" />
    <!--end::Third Party Plugin(OverlayScrollbars)-->
    <!--begin::Third Party Plugin(Bootstrap Icons)-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        integrity="sha256-9kPW/n5nn53j4WMRYAxe9c1rCY96Oogo/MKSVdKzPmI=" crossorigin="anonymous" />
    <!--end::Third Party Plugin(Bootstrap Icons)-->
    <!--begin::Required Plugin(AdminLTE)-->
    <link rel="stylesheet" href="{{ asset('admin/css/adminlte.css') }}" />
    <style>
        .form-control::placeholder {
            color: #ccc !important;
        }

        .btn-primary {
            background: linear-gradient(135deg, #DAA520, #FFD700, #B8860B) !important;
            color: #2F1B14 !important;
            font-weight: bold;
            border: 2px solid rgba(218, 165, 32, 0.5) !important;
            box-shadow: 0 4px 15px rgba(218, 165, 32, 0.3);
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #FFD700, #FFF8DC, #DAA520) !important;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(218, 165, 32, 0.4);
        }

        .btn-primary:active {
            transform: scale(0.98) translateY(-2px);
            box-shadow: 0 2px 10px rgba(218, 165, 32, 0.5);
        }
    </style>
</head>
<!--end::Head-->
<!--begin::Body-->

<body class="login-page bg-body-secondary"
    style="background: linear-gradient(135deg, #2F1B14 0%, #5D4E37 50%, #8B7355 100%); background-size: cover; background-position: center; background-attachment: fixed;">

    <div class="login-box">
        <div class="card card-outline card-primary">
            <style>
                .card.card-outline.card-primary,
                .login-card-body {
                    background: linear-gradient(135deg, rgba(139, 69, 19, 0.9), rgba(160, 82, 45, 0.8), rgba(205, 133, 63, 0.7)) !important;
                    backdrop-filter: blur(20px);
                    border-radius: 15px;
                    box-shadow: 0 8px 32px rgba(139, 69, 19, 0.4), inset 0 1px 0 rgba(255, 215, 0, 0.1);
                    border: 2px solid rgba(218, 165, 32, 0.3);
                    color: #F5F5DC !important;
                }

                .card-header h1,
                .login-box-msg,
                label {
                    color: #FFD700 !important;
                    text-shadow: 0 1px 2px rgba(0, 0, 0, 0.5);
                }

                .form-control {
                    background-color: rgba(255, 245, 238, 0.1) !important;
                    color: #F5F5DC !important;
                    border: 1px solid rgba(218, 165, 32, 0.4) !important;
                    box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.2) !important;
                }

                .form-control:focus {
                    background-color: rgba(255, 245, 238, 0.15) !important;
                    color: #FFFFFF !important;
                    outline: none !important;
                    box-shadow: 0 0 0 3px rgba(218, 165, 32, 0.3), inset 0 1px 3px rgba(0, 0, 0, 0.2);
                    border-color: #DAA520 !important;
                }

                .form-control::placeholder {
                    color: rgba(245, 245, 220, 0.7) !important;
                    font-weight: 400;
                }

                .input-wrapper {
                    position: relative;
                }

                .input-wrapper .form-control {
                    padding: 1rem 0.75rem;
                    padding-right: 3rem;
                    height: calc(3.5rem + var(--bs-border-width) * 2);
                    background-color: rgba(255, 245, 238, 0.1);
                    color: #F5F5DC;
                    border: 1px solid rgba(218, 165, 32, 0.4);
                    box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.2);
                }

                .input-wrapper .form-control:focus {
                    background-color: rgba(255, 245, 238, 0.15);
                    box-shadow: 0 0 0 3px rgba(218, 165, 32, 0.3), inset 0 1px 3px rgba(0, 0, 0, 0.2);
                    outline: none;
                    border-color: #DAA520;
                }

                .input-wrapper .field-icon {
                    position: absolute;
                    right: 0.75rem;
                    top: 50%;
                    transform: translateY(-50%);
                    color: #FFD700;
                    font-size: 1.2rem;
                    pointer-events: none;
                }

                .btn-primary {
                    background: linear-gradient(135deg, #DAA520, #FFD700, #B8860B) !important;
                    color: #2F1B14 !important;
                    font-weight: bold;
                    border: 2px solid rgba(218, 165, 32, 0.5) !important;
                    box-shadow: 0 4px 15px rgba(218, 165, 32, 0.3);
                    transition: all 0.3s ease;
                }

                .btn-primary:hover {
                    background: linear-gradient(135deg, #FFD700, #FFF8DC, #DAA520) !important;
                    transform: translateY(-2px);
                    box-shadow: 0 6px 20px rgba(218, 165, 32, 0.4);
                }

                .btn-primary:active {
                    transform: scale(0.98) translateY(-2px);
                    box-shadow: 0 2px 10px rgba(218, 165, 32, 0.5);
                }

                .card-header {
                    background: linear-gradient(135deg, rgba(47, 27, 20, 0.9), rgba(93, 78, 55, 0.8)) !important;
                    border-bottom: 2px solid rgba(218, 165, 32, 0.4) !important;
                    border-radius: 13px 13px 0 0 !important;
                }

                .text-center a {
                    color: #FFD700 !important;
                    text-decoration: none;
                }

                .text-center a:hover {
                    color: #FFF8DC !important;
                    text-shadow: 0 0 8px rgba(255, 215, 0, 0.5);
                }

                .login-box-msg {
                    color: #E8D5B7 !important;
                    font-weight: 500;
                }

                /* Links adicionales */
                .text-center a:not(.link-dark) {
                    color: #DAA520 !important;
                }

                .text-center a:not(.link-dark):hover {
                    color: #FFD700 !important;
                }

                /* Botón Sign In */
                .btn-success {
                    background: linear-gradient(135deg, #8B4513, #A0522D, #CD853F) !important;
                    color: #F5F5DC !important;
                    font-weight: bold;
                    border: 2px solid rgba(139, 69, 19, 0.5) !important;
                    box-shadow: 0 4px 15px rgba(139, 69, 19, 0.3);
                    transition: all 0.3s ease;
                }

                .btn-success:hover {
                    background: linear-gradient(135deg, #A0522D, #CD853F, #DAA520) !important;
                    transform: translateY(-2px);
                    box-shadow: 0 6px 20px rgba(139, 69, 19, 0.4);
                    color: #FFFFFF !important;
                }

                .btn-success:active {
                    transform: scale(0.98) translateY(-2px);
                    box-shadow: 0 2px 10px rgba(139, 69, 19, 0.5);
                }

                /* Checkbox */
                .form-check-input {
                    background-color: rgba(255, 245, 238, 0.1) !important;
                    border: 1px solid rgba(218, 165, 32, 0.4) !important;
                }

                .form-check-input:checked {
                    background-color: #DAA520 !important;
                    border-color: #DAA520 !important;
                }

                .form-check-label {
                    color: #E8D5B7 !important;
                    font-weight: 500;
                }

                /* Alert messages */
                .alert-danger {
                    background: linear-gradient(135deg, rgba(139, 69, 19, 0.8), rgba(160, 82, 45, 0.7)) !important;
                    color: #F5F5DC !important;
                    border: 1px solid rgba(205, 133, 63, 0.5) !important;
                    border-radius: 8px;
                }

                .alert-danger .btn-close {
                    filter: invert(1);
                }
            </style>

            <div class="card-header">
                <a href="../index2.html"
                    class="text-center text-decoration-none d-block link-dark">
                    <h1 class="mb-0"><b>Makers</b>OSW</h1>
                </a>
            </div>
            <div class="card-body login-card-body">
                <p class="login-box-msg">Sign in to start your session</p>
                @if (Session::has('error_message'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong>Error</strong>
                        {{ Session::get('error_message') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @foreach ($errors->all() as $error)
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong>Error</strong>
                        {{ $error }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endforeach

                <form action="{{ route('admin.login.request') }}" method="post">@csrf
                    <div class="mb-3 position-relative input-wrapper">
                        <input id="loginEmail" name="email" type="email" class="form-control" placeholder="Email"
                            @if (isset($_COOKIE['email'])) value="{{ $_COOKIE['email'] }}" @endif />
                        <i class="bi bi-envelope field-icon"></i>
                    </div>

                    <div class="mb-3 position-relative input-wrapper">
                        <input id="loginPassword" name="password" type="password" class="form-control"
                            placeholder="Password"
                            @if (isset($_COOKIE['password'])) value="{{ $_COOKIE['password'] }}" @endif />
                        <i class="bi bi-lock-fill field-icon"></i>
                    </div>



                    <!--begin::Row-->
                    <div class="row">
                        <div class="col-8 d-inline-flex align-items-center">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="remember" name="remember"
                                    @if (isset($_COOKIE['email'])) checked="" @endif />
                                <label class="form-check-label" for="remember"> Remember Me </label>
                            </div>
                        </div>
                        <!-- /.col -->
                        <div class="col-4">
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-success btn-sm">Sign In</button>
                            </div>
                        </div>
                        <!-- /.col -->
                    </div>
                    <!--end::Row-->
                </form>
            </div>
            <!-- /.login-card-body -->
        </div>
    </div>
    <!-- /.login-box -->
    <!--begin::Third Party Plugin(OverlayScrollbars)-->
    <script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.10.1/browser/overlayscrollbars.browser.es6.min.js"
        integrity="sha256-dghWARbRe2eLlIJ56wNB+b760ywulqK3DzZYEpsg2fQ=" crossorigin="anonymous"></script>
    <!--end::Third Party Plugin(OverlayScrollbars)--><!--begin::Required Plugin(popperjs for Bootstrap 5)-->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous">
    </script>
    <!--end::Required Plugin(popperjs for Bootstrap 5)--><!--begin::Required Plugin(Bootstrap 5)-->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"
        integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous">
    </script>
    <!--end::Required Plugin(Bootstrap 5)--><!--begin::Required Plugin(AdminLTE)-->
    <script src="{{ asset('admin/js/adminlte.js') }}"></script>

    <!--end::Required Plugin(AdminLTE)--><!--begin::OverlayScrollbars Configure-->
    <script>
        const SELECTOR_SIDEBAR_WRAPPER = '.sidebar-wrapper';
        const Default = {
            scrollbarTheme: 'os-theme-light',
            scrollbarAutoHide: 'leave',
            scrollbarClickScroll: true,
        };
        document.addEventListener('DOMContentLoaded', function() {
            const sidebarWrapper = document.querySelector(SELECTOR_SIDEBAR_WRAPPER);
            if (sidebarWrapper && typeof OverlayScrollbarsGlobal?.OverlayScrollbars !== 'undefined') {
                OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, {
                    scrollbars: {
                        theme: Default.scrollbarTheme,
                        autoHide: Default.scrollbarAutoHide,
                        clickScroll: Default.scrollbarClickScroll,
                    },
                });
            }
        });
    </script>
    <!--end::OverlayScrollbars Configure-->
    <!--end::Script-->
</body>
<!--end::Body-->

</html>
