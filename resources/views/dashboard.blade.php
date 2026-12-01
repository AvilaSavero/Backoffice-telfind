@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<h1 class="greet">Hello, {{ session('admin.nama') }}!</h1>
<p class="sub">Ringkasan data Tel-Find.</p>

<div class="stats">
    <div class="stat">
        <span>Total Laporan</span>
        <strong>{{ $stats['laporan'] }}</strong>
        <small>Barang hilang dan temuan</small>
    </div>
    <div class="stat">
        <span>Total Kategori</span>
        <strong>{{ $stats['kategori'] }}</strong>
        <small>Kategori barang</small>
    </div>
    <div class="stat">
        <span>Total Klaim</span>
        <strong>{{ $stats['klaim'] }}</strong>
        <small>Klaim barang</small>
    </div>
    <div class="stat">
        <span>Total Pengguna</span>
        <strong>{{ $stats['pengguna'] }}</strong>
        <small>Akun terdaftar</small>
    </div>
</div>

<div class="card" style="margin-top: 24px;">
    <h2>Laporan Terbaru</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Barang</th>
                <th>Jenis</th>
                <th>Lokasi</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($laporanTerbaru as $l)
                <tr>
                    <td>{{ $l->id_laporan ?? '-' }}</td>
                    <td>{{ $l->nama_barang ?? '-' }}</td>
                    <td>{{ $l->jenis_laporan ?? '-' }}</td>
                    <td>{{ $l->lokasi ?? '-' }}</td>
                    <td>{{ $l->status ?? '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="5">Belum ada laporan.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection