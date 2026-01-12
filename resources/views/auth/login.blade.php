<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta content="width=device-width, initial-scale=1.0" name="viewport">

        <title>Login</title>
        <meta content="Halaman login" name="description">
        <meta content="login, unpam" name="keywords">

        <link href="{{ asset('assets/img/bc-removebg-preview.png') }}" rel="icon">
        <link href="{{ asset('assets/img/apple-touch-icon.png') }}" rel="apple-touch-icon">

        <link href="https://fonts.gstatic.com" rel="preconnect">
        <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

        <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
        <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
        <link href="{{ asset('assets/vendor/boxicons/css/boxicons.min.css') }}" rel="stylesheet">
        <link href="{{ asset('assets/vendor/quill/quill.snow.css') }}" rel="stylesheet">
        <link href="{{ asset('assets/vendor/quill/quill.bubble.css') }}" rel="stylesheet">
        <link href="{{ asset('assets/vendor/remixicon/remixicon.css') }}" rel="stylesheet">
        <link href="{{ asset('assets/vendor/simple-datatables/style.css') }}" rel="stylesheet">

        <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">

        <style>
            body {
                background: linear-gradient(135deg, #007bff 0%, #00d4ff 100%);
            }

            .card {
                border-radius: 15px;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
                border: none;
            }

            /* Penyesuaian Logo UNPAM (DIBESARKAN) */
            .logo-container {
                display: flex;
                justify-content: center;
                align-items: center;
                /* DITINGKATKAN: Menaikkan max-width untuk membuat logo jauh lebih besar */
                max-width: 350px;
                /* Meningkatkan margin bawah agar jaraknya lebih jelas dari card */
                margin: 0 auto 0 auto;
                padding: 1rem 0;
            }

            .logo-img {
                /* Mengatur logo agar memiliki ukuran lebih dominan */
                width: 100%;
                height: auto;
                /* Meningkatkan max-height agar logo lebih terlihat jika gambarnya vertikal */
                max-height: 500px;
                object-fit: contain;
                transition: transform 0.3s ease;
            }

            .logo-img:hover {
                transform: scale(1.03);
            }

            /* Penyesuaian Judul */
            .card-title {
                color: #344767;
                font-weight: 700;
                margin-bottom: 0.5rem;
                font-size: 1.5rem !important;
            }

            .btn-primary {
                background-color: #007bff;
                border-color: #007bff;
                border-radius: 8px;
                padding: 10px 0;
                font-weight: 600;
                transition: background-color 0.3s ease, transform 0.1s ease;
            }
            .btn-primary:hover {
                background-color: #0056b3;
                border-color: #0056b3;
                transform: translateY(-1px);
            }

            .form-control {
                border-radius: 8px;
                padding: 10px 15px;
            }
            .input-group-text {
                border-top-right-radius: 8px;
                border-bottom-right-radius: 8px;
            }

            #togglePassword {
                border-top-left-radius: 0;
                border-bottom-left-radius: 0;
            }

            .small {
                color: #6c757d;
            }
            .invalid-feedback.d-block {
                display: block !important;
            }
        </style>
    </head>

    <body>
        <main>
            <div class="container">
                <section class="section register min-vh-100 d-flex flex-column align-items-center justify-content-center py-4">
                    <div class="container">
                        <div class="row justify-content-center">
                            <div class="col-lg-4 col-md-6">

                                {{-- Logo UNPAM - Ditempatkan di sini --}}
                                <div class="logo-container">
                                    <a href="{{ route('login') }}" class="logo d-flex align-items-center">
                                        <img src="{{ asset('assets/img/bc-removebg-preview.png') }}" alt="Logo Fibernet / Unpam" style="max-height: 250px;" class="logo-img">
                                    </a>
                                </div>

                                <div class="card mb-3">
                                    <div class="card-body">
                                        <div class="pt-4 pb-2">
                                            <h5 class="card-title text-center pb-0">Login Basecamp Backpacker</h5>
                                            <p class="text-center small">Masukkan <strong>username</strong> dan <strong>password</strong> Anda untuk melanjutkan</p>
                                        </div>

                                        <form method="POST" action="{{ route('login') }}" class="row g-3 needs-validation" novalidate>
                                            @csrf
                                            <div class="col-12">
                                                <label for="yourUsername" class="form-label">👤 Username</label>
                                                <div class="input-group has-validation">
                                                    <span class="input-group-text" id="inputGroupPrepend">@</span>
                                                    <input type="text" name="username" class="form-control @error('username') is-invalid @enderror"
                                                         id="yourUsername" value="{{ old('username') }}" required autofocus>
                                                    @error('username')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="col-12">
                                                <label for="yourPassword" class="form-label">🔒 Password</label>
                                                <div class="input-group">
                                                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                                                         id="yourPassword" required>
                                                    <button type="button" class="btn btn-outline-secondary" id="togglePassword" title="Tampilkan/Sembunyikan Password">
                                                         <i class="bi bi-eye-slash" id="eyeIcon"></i>
                                                    </button>
                                                </div>
                                                @error('password')
                                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="col-12 mt-4">
                                                <button class="btn btn-primary w-100" type="submit">Masuk ke Sistem</button>
                                            </div>

                                            <div class="col-12 mt-3">
                                                <p class="text-center small">
                                                    Belum punya akun?
                                                    <a href="{{ route('register') }}" class="fw-bold text-primary">
                                                        Daftar di sini
                                                    </a>
                                                </p>
                                            </div>

                                            <div class="col-12 mt-3">
                                                <p class="text-center small text-muted">&copy; 2025 Basecamp Backpaker - UNPAM.</p>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </main><a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

        <script src="{{ asset('assets/vendor/apexcharts/apexcharts.min.js') }}"></script>
        <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
        <script src="{{ asset('assets/vendor/chart.js/chart.umd.js') }}"></script>
        <script src="{{ asset('assets/vendor/echarts/echarts.min.js') }}"></script>
        <script src="{{ asset('assets/vendor/quill/quill.min.js') }}"></script>
        <script src="{{ asset('assets/vendor/simple-datatables/simple-datatables.js') }}"></script>
        <script src="{{ asset('assets/vendor/tinymce/tinymce.min.js') }}"></script>
        <script src="{{ asset('assets/vendor/php-email-form/validate.js') }}"></script>

        <script src="{{ asset('assets/js/main.js') }}"></script>

        {{-- sweatalert --}}
        <script src="{{ asset('assets/js/sweetalert2@11.js') }}"></script>

        <script>
            @if (session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: '{{ session('success') }}'
                });
            @elseif (session('error'))
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: '{{ session('error') }}'
                });
            @endif
        </script>

        <script>
            document.getElementById('togglePassword').addEventListener('click', function () {
                const passwordField = document.getElementById('yourPassword');
                const eyeIcon = document.getElementById('eyeIcon');

                if (passwordField.type === 'password') {
                    passwordField.type = 'text';
                    eyeIcon.classList.remove('bi-eye-slash');
                    eyeIcon.classList.add('bi-eye');
                } else {
                    passwordField.type = 'password';
                    eyeIcon.classList.remove('bi-eye');
                    eyeIcon.classList.add('bi-eye-slash');
                }
            });
        </script>
    </body>
</html>
