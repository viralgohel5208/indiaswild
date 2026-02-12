<!DOCTYPE html>
<html lang="en" data-layout="vertical" data-topbar="light" data-sidebar="dark" data-sidebar-size="lg" data-sidebar-image="none" data-preloader="disable">
    <head>
        <meta charset="utf-8" />
        <title>Sign In | India's Wild</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <meta content="India's-wild" name="description" />
        <meta content="India's-wild" name="author" />

        <link rel="shortcut icon" href="{{ asset('auth/images/favicon.ico') }}" />

        <script src="{{ asset('auth/js/layout.js') }}"></script>
        <link href="{{ asset('auth/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css" />
        <link href="{{ asset('auth/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
        <link href="{{ asset('auth/css/app.min.css') }}" rel="stylesheet" type="text/css" />
        <link href="{{ asset('auth/css/custom.min.css') }}" rel="stylesheet" type="text/css" />
        <style>
            .auth-one-bg .bg-overlay {
                opacity: .6;
            }
        </style>
    </head>

    <body>
        <div class="auth-page-wrapper pt-5">
            <div class="auth-one-bg-position auth-one-bg" id="auth-particles">
                <div class="bg-overlay"></div>

                <div class="shape">
                    <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 1440 120">
                        <path d="M 0,36 C 144,53.6 432,123.2 720,124 C 1008,124.8 1296,56.8 1440,40L1440 140L0 140z"></path>
                    </svg>
                </div>
            </div>

            <div class="auth-page-content">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="text-center mt-sm-5 mb-4 text-white-50">
                                <p class="mt-3 fs-15 fw-medium" style="font-size: 25px!important;">India's-wild</p>
                            </div>
                        </div>
                    </div>

                    <div class="row justify-content-center">
                        <div class="col-md-8 col-lg-6 col-xl-5">
                            <div class="card mt-4">
                                <div class="card-body p-4">
                                    <x-auth-session-status class="mb-4 text-center" :status="session('status')" />
                                    <div class="text-center mt-2">
                                        <h5 class="text-primary">Welcome Back !</h5>
                                        <p class="text-muted">Sign in to continue to India's-wild.</p>
                                    </div>
                                    <div class="p-2 mt-4">
                                        <form action="{{ route('login') }}" method="POST">
                                            @csrf
                                            <div class="mb-3">
                                                <label for="email" class="form-label">Email address</label>
                                                <input type="email" class="form-control" id="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="Enter your email" />
                                                <x-input-error :messages="$errors->get('email')" class="mt-2" />
                                            </div>

                                            <div class="mb-3">
                                                <div class="float-end">
                                                    <a href="{{ route('password.request') }}" class="text-muted">Forgot password?</a>
                                                </div>
                                                <label class="form-label" for="password">Password</label>
                                                <div class="position-relative auth-pass-inputgroup mb-3">
                                                    <input type="password" class="form-control pe-5 password-input" placeholder="Enter your password" id="password" name="password" required autocomplete="current-password" />
                                                    <button class="btn btn-link position-absolute end-0 top-0 text-decoration-none text-muted password-addon" type="button" id="password-addon">
                                                        <i class="ri-eye-fill align-middle"></i>
                                                    </button>
                                                </div>
                                                <x-input-error :messages="$errors->get('password')" class="mt-2" />
                                            </div>

                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" value="" id="remember_me" name="remember"/>
                                                <label class="form-check-label" for="remember_me">Remember me</label>
                                            </div>

                                            <div class="mt-4">
                                                <button class="btn btn-success w-100" type="submit">Sign In</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <footer class="footer">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="text-center">
                                <p class="mb-0 text-muted">
                                    &copy;
                                    <script>
                                        document.write(new Date().getFullYear());
                                    </script>
                                    India's-wild
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </footer>
        </div>

        <script src="{{ asset('auth/js/bootstrap.bundle.min.js') }}"></script>
        <script src="{{ asset('auth/js/simplebar.min.js') }}"></script>
        <script src="{{ asset('auth/js/waves.min.js') }}"></script>
        <script src="{{ asset('auth/js/feather.min.js') }}"></script>
        <script src="{{ asset('auth/js/lord-icon-2.1.0.js') }}"></script>
        <script src="{{ asset('auth/js/plugins.js') }}"></script>
        <script src="{{ asset('auth/js/particles.js') }}"></script>
        <script src="{{ asset('auth/js/particles.app.js') }}"></script>
        <script src="{{ asset('auth/js/password-addon.init.js') }}"></script>
    </body>
</html>
