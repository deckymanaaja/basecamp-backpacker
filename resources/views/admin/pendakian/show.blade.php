@extends('layouts.app')

@section('content')
<h4>Detail Pendakian</h4>

<p><strong>Ketua:</strong> {{ $pendakian->nama_ketua }}</p>
<p><strong>Kontak:</strong> {{ $pendakian->kontak }}</p>
<p><strong>Status:</strong> {{ strtoupper($pendakian->status) }}</p>

<hr>

<h5>Anggota</h5>
<ul>
@foreach ($pendakian->anggota as $a)
    <li>{{ $a->nama }} ({{ $a->umur }} th)</li>
@endforeach
</ul>

<hr>

@if ($pendakian->status == 'pending')
<form method="POST" action="{{ route('admin.pendakian.approve', $pendakian->id) }}">
    @csrf
    <button class="btn btn-success">Approve</button>
</form>

<form method="POST" action="{{ route('admin.pendakian.reject', $pendakian->id) }}" class="mt-2">
    @csrf
    <textarea name="alasan" class="form-control mb-2" placeholder="Alasan penolakan" required></textarea>
    <button class="btn btn-danger">Reject</button>
</form>
@endif
@endsection
