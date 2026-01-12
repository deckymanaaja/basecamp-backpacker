<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <title>Register</title>

    <link href="{{ asset('assets/img/bc-removebg-preview.png') }}" rel="icon">

    <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #007bff 0%, #00d4ff 100%);
        }
        .card {
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,.2);
            border: none;
        }
        .logo-container {
            max-width: 350px;
            margin: 0 auto;
            padding: 1rem 0;
            text-align: center;
        }
        .logo-img {
            width: 100%;
            max-height: 250px;
            object-fit: contain;
        }
        .btn-primary {
            border-radius: 8px;
            padding: 10px;
            font-weight: 600;
        }
        .form-control {
            border-radius: 8px;
            padding: 10px 15px;
        }
        .invalid-feedback.d-block {
            display: block;
        }
    </style>
</head>

<body>
<main>
    <div class="container">
        <section class="section register min-vh-100 d-flex align-items-center justify-content-center">
            <div class="row justify-content-center">
                <div class="col-lg-4 col-md-6">

                    <div class="logo-container">
                        <a href="{{ route('login') }}">
                            <img src="{{ asset('assets/img/bc-removebg-preview.png') }}" class="logo-img">
                        </a>
                    </div>

                    <div class="card">
                        <div class="card-body">

                            <div class="pt-3 pb-2 text-center">
                                <h5 class="card-title">Register Akun</h5>
                                <p class="small">Buat akun baru untuk masuk sistem</p>
                            </div>

                            <form method="POST" action="{{ route('register') }}" class="row g-3">
                                @csrf

                                {{-- Username --}}
                                <div class="col-12">
                                    <label class="form-label">👤 Username</label>
                                    <input type="text" name="username"
                                           class="form-control @error('username') is-invalid @enderror"
                                           value="{{ old('username') }}" required>
                                    @error('username')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Password --}}
                                <div class="col-12">
                                    <label class="form-label">🔒 Password</label>
                                    <input type="password" name="password"
                                           class="form-control @error('password') is-invalid @enderror"
                                           required>
                                    @error('password')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Konfirmasi --}}
                                <div class="col-12">
                                    <label class="form-label">🔒 Konfirmasi Password</label>
                                    <input type="password" name="password_confirmation"
                                           class="form-control" required>
                                </div>

                                <div class="col-12 mt-3">
                                    <button class="btn btn-primary w-100" type="submit">
                                        Daftar
                                    </button>
                                </div>

                                <div class="col-12 text-center mt-2">
                                    <small>Sudah punya akun?
                                        <a href="{{ route('login') }}">Login</a>
                                    </small>
                                </div>

                                <div class="col-12 text-center mt-3">
                                    <p class="small text-muted">&copy; 2025 Basecamp Backpacker - UNPAM</p>
                                </div>
                            </form>

                        </div>
                    </div>

                </div>
            </div>
        </section>
    </div>
</main>

<script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assets/js/sweetalert2@11.js') }}"></script>

<script>
@if (session('success'))
Swal.fire({ icon: 'success', title: 'Success', text: '{{ session('success') }}' });
@elseif (session('error'))
Swal.fire({ icon: 'error', title: 'Error', text: '{{ session('error') }}' });
@endif
</script>

</body>
</html>
