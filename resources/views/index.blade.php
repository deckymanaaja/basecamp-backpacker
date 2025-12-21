<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="Booking Online Pendakian Gunung" />
    <meta name="author" content="Basecamp Backpacker" />
    <title>Booking Online Pendakian Gunung</title>

    {{-- FAVICON --}}
    <link rel="icon" type="image/x-icon" href="{{ asset('assets/favicon.ico') }}" />

    {{-- FONT AWESOME --}}
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>

    {{-- GOOGLE FONTS --}}
    <link href="https://fonts.googleapis.com/css?family=Varela+Round" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,300,400,600,700,800,900" rel="stylesheet" />

    {{-- MAIN CSS --}}
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet" />

    <style>
        .alert-gunung-tutup {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            text-align: center;
            z-index: 1050;
            padding: 10px 0;
            margin-bottom: 0;
            color: white;
            background-color: #dc3545;
            font-weight: bold;
        }
    </style>
</head>

<body id="page-top">

{{-- ALERT GUNUNG TUTUP --}}
{{-- ubah display jadi block jika gunung tutup --}}
<div class="alert alert-gunung-tutup" role="alert" style="display: none;">
    ⚠️ <strong>PERINGATAN!</strong> Gunung saat ini <strong>TUTUP</strong>. Registrasi tidak dapat dilakukan.
</div>

{{-- NAVBAR --}}
<nav class="navbar navbar-expand-lg navbar-light fixed-top" id="mainNav">
    <div class="container px-4 px-lg-5">
        <a class="navbar-brand" href="#page-top">BOOKING PENDAKIAN</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarResponsive">
            Menu <i class="fas fa-bars"></i>
        </button>

        <div class="collapse navbar-collapse" id="navbarResponsive">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="#page-top">Homepage</a></li>
                <li class="nav-item"><a class="nav-link" href="#welcome">Selamat Datang</a></li>
                <li class="nav-item"><a class="nav-link" href="#profile">Profile</a></li>
                <li class="nav-item"><a class="nav-link" href="#gallery">Gallery</a></li>
                <li class="nav-item"><a class="nav-link" href="#info-contact">Info & Kontak</a></li>

                <li class="nav-item ms-lg-3">
                    @guest
                        <a href="{{ route('login') }}" class="btn btn-sm btn-primary mt-1 me-2">
                            Login
                        </a>
                        <a href="{{ route('pendakian.register') }}" class="btn btn-sm btn-primary mt-1">
                            Register
                        </a>
                    @endguest

                    @auth
                        <a href="{{ route('index') }}" class="btn btn-sm btn-success mt-1 me-2">
                            Dashboard
                        </a>

                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-danger mt-1">
                                Logout
                            </button>
                        </form>
                    @endauth
                </li>
            </ul>
        </div>
    </div>
</nav>

{{-- HEADER --}}
<header class="masthead">
    <div class="container px-4 px-lg-5 d-flex h-100 align-items-center justify-content-center">
        <div class="text-center">
            <h1 class="mx-auto my-0 text-uppercase">Basecamp Backpacker</h1>
            <h2 class="text-white-50 mx-auto mt-2 mb-5">
                Basecamp Pendakian Gunung Gede Pangrango via Putri
            </h2>
            <a class="btn btn-primary" href="{{ route('pendakian.register') }}">
                DAFTAR SEKARANG
            </a>
        </div>
    </div>
</header>

{{-- WELCOME --}}
<section class="about-section text-center" id="welcome">
    <div class="container px-3 px-lg-5">
        <h2 class="text-white mb-4">SELAMAT DATANG di Basecamp Backpacker</h2>
        <p class="text-white-50">
            Di sini kamu bisa melakukan pendaftaran dan pemesanan pendakian dengan mudah. Gunung memberikan cerita disetiap langkah perjalananmu. Siapkan diri dan mental, hormati alam, dan selamat berpetualang.
        </p>
    </div>
</section>

{{-- PROFILE --}}
<section class="projects-section bg-light" id="profile">
    <div class="container px-4 px-lg-5">
        <h2 class="text-center mb-5">👤 Profile</h2>
        <p class="text-center text-black-50">
            Basecamp Backpacker Gede Pangrango via Putri, tempat nyaman sebelum memulai petualangan.
        </p>
    </div>
</section>

{{-- GALLERY --}}
<section class="projects-section bg-light" id="gallery">
    <div class="container px-4 px-lg-5">
        <h2 class="text-center mb-5">📸 Gallery</h2>
        <p class="text-center text-black-50">
            Keindahan jalur pendakian dan momen terbaik para pendaki.
        </p>
    </div>
</section>

{{-- INFO & KONTAK --}}
<section class="signup-section" id="info-contact">
    <div class="container px-4 px-lg-5">
        <div class="text-center">
            <i class="far fa-paper-plane fa-2x mb-2 text-white"></i>
            <h2 class="text-white mb-5">ℹ️ Info & Kontak Kami</h2>
        </div>

        <div class="row gx-4 gx-lg-5 justify-content-center">
            <div class="col-md-4 mb-4">
                <div class="card py-4 h-100 text-center">
                    <i class="fas fa-map-marked-alt text-primary mb-2"></i>
                    <h4>Alamat</h4>
                    <hr />
                    <a href="https://maps.app.goo.gl/jtEiQQpHzvLpAQRr6" target="_blank">
                        Lokasi Homestay Backpacker
                    </a>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card py-4 h-100 text-center">
                    <i class="fab fa-instagram text-primary mb-2"></i>
                    <h4>Instagram</h4>
                    <hr />
                    <a href="https://www.instagram.com/basecamp.backpaker_" target="_blank">
                        @basecamp.backpaker_
                    </a>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card py-4 h-100 text-center">
                    <i class="fab fa-whatsapp text-primary mb-2"></i>
                    <h4>WhatsApp</h4>
                    <hr />
                    <a href="https://wa.me/6283817717889" target="_blank">
                        +62 838-1771-7889
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- FOOTER --}}
<footer class="footer bg-black small text-center text-white-50">
    <div class="container px-4 px-lg-5">
        Copyright © Basecamp Backpacker {{ date('Y') }}
    </div>
</footer>

{{-- JS --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('assets/js/script.js') }}"></script>

</body>
</html>
{{-- END OF FILE --}}