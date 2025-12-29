@extends('layouts.app')

@section('content')
<h4>Verifikasi Pendaftaran Pendakian</h4>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Ketua</th>
            <th>User</th>
            <th>Tanggal</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($data as $item)
        <tr>
            <td>{{ $item->nama_ketua }}</td>
            <td>{{ $item->user->email }}</td>
            <td>{{ $item->tanggal_mulai }} s/d {{ $item->tanggal_selesai }}</td>
            <td>
                <span class="badge bg-{{
                    $item->status == 'approved' ? 'success' :
                    ($item->status == 'rejected' ? 'danger' : 'warning') }}">
                    {{ strtoupper($item->status) }}
                </span>
            </td>
            <td>
                <a href="{{ route('admin.pendakian.show', $item->id) }}" class="btn btn-sm btn-primary">
                    Detail
                </a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
