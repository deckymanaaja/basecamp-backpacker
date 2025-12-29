@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="pagetitle">
    <h1>Dashboard Admin</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            <li class="breadcrumb-item active">Dashboard</li>
        </ol>
    </nav>
</div>
<!-- End Page Title -->

<section class="section dashboard">
    <div class="row">

        {{-- ===== INFO CARDS ===== --}}
        <div class="col-lg-12">
            <div class="row">

                <div class="col-xxl-3 col-md-6">
                    <div class="card info-card sales-card">
                        <div class="card-body">
                            <h5 class="card-title">Total Booking</h5>
                            <div class="d-flex align-items-center">
                                <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                    <i class="bi bi-journal-bookmark-fill"></i>
                                </div>
                                <div class="ps-3">
                                    <h6>{{ $totalBooking ?? 0 }}</h6>
                                    <span class="text-muted small pt-2">Semua data</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xxl-3 col-md-6">
                    <div class="card info-card warning-card">
                        <div class="card-body">
                            <h5 class="card-title">Pending</h5>
                            <div class="d-flex align-items-center">
                                <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                    <i class="bi bi-hourglass-split"></i>
                                </div>
                                <div class="ps-3">
                                    <h6>{{ $pendingBooking ?? 0 }}</h6>
                                    <span class="text-muted small pt-2">Menunggu verifikasi</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xxl-3 col-md-6">
                    <div class="card info-card success-card">
                        <div class="card-body">
                            <h5 class="card-title">Disetujui</h5>
                            <div class="d-flex align-items-center">
                                <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                    <i class="bi bi-check-circle-fill"></i>
                                </div>
                                <div class="ps-3">
                                    <h6>{{ $approvedBooking ?? 0 }}</h6>
                                    <span class="text-muted small pt-2">Booking aktif</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xxl-3 col-md-6">
                    <div class="card info-card danger-card">
                        <div class="card-body">
                            <h5 class="card-title">Ditolak</h5>
                            <div class="d-flex align-items-center">
                                <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                    <i class="bi bi-x-circle-fill"></i>
                                </div>
                                <div class="ps-3">
                                    <h6>{{ $rejectedBooking ?? 0 }}</h6>
                                    <span class="text-muted small pt-2">Tidak valid</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        {{-- ===== TABLE BOOKING TERBARU ===== --}}
        <div class="col-lg-12">
            <div class="card recent-sales overflow-auto">
                <div class="card-body">
                    <h5 class="card-title">Booking Terbaru</h5>

                    <table class="table table-borderless datatable">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Nama Pendaki</th>
                                <th>Gunung</th>
                                <th>Tanggal Naik</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($bookings ?? [] as $booking)
                                <tr>
                                    <th>{{ $loop->iteration }}</th>
                                    <td>{{ $booking->nama_pendaki }}</td>
                                    <td>{{ $booking->gunung }}</td>
                                    <td>{{ $booking->tanggal_naik }}</td>
                                    <td>
                                        @if($booking->status == 'pending')
                                            <span class="badge bg-warning">Pending</span>
                                        @elseif($booking->status == 'approved')
                                            <span class="badge bg-success">Approved</span>
                                        @else
                                            <span class="badge bg-danger">Rejected</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="#" class="btn btn-sm btn-success">
                                            <i class="bi bi-check"></i>
                                        </a>
                                        <a href="#" class="btn btn-sm btn-danger">
                                            <i class="bi bi-x"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">
                                        <div class="alert alert-warning">
                                            Belum ada data booking
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                </div>
            </div>
        </div>

    </div>
</section>
@endsection
