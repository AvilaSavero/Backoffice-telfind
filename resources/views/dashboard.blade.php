
@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

    <!-- PAGE HEADING -->
    <div class="dashboard-heading">
        <div>
            <h1 class="page-title">
                Halo, {{ session('admin.nama', 'Admin') }}!
            </h1>

            <p class="page-description">
                Selamat datang di dashboard administrasi
                <strong>Tel-Find.</strong>
                Pantau aktivitas barang hilang dan ditemukan di sini.
            </p>
        </div>
    </div>


    <!-- STATISTICS -->
    <div class="stats">

        <!-- TOTAL LAPORAN -->
        <div class="stat">

            <div class="stat-top">
                <span class="stat-label">Total Laporan</span>

                <div class="stat-icon">
                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.8">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                        <path d="M14 2v6h6M8 13h8M8 17h8"/>
                    </svg>
                </div>
            </div>

            <strong>
                {{ number_format($stats['laporan'], 0, ',', '.') }}
            </strong>

            <small>Barang hilang dan ditemukan</small>

        </div>


        <!-- TOTAL KLAIM -->
        <div class="stat">

            <div class="stat-top">
                <span class="stat-label">Total Klaim</span>

                <div class="stat-icon">
                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.8">
                        <path d="M20 7h-9M14 3l-4 4 4 4"/>
                        <path d="M4 17h9M10 13l4 4-4 4"/>
                    </svg>
                </div>
            </div>

            <strong>
                {{ number_format($stats['klaim'], 0, ',', '.') }}
            </strong>

            <small>Klaim barang tercatat</small>

        </div>


        <!-- TOTAL KATEGORI -->
        <div class="stat">

            <div class="stat-top">
                <span class="stat-label">Total Kategori</span>

                <div class="stat-icon">
                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.8">
                        <path d="M4 5.5A1.5 1.5 0 0 1 5.5 4H11l9 9-7 7-9-9z"/>
                        <circle cx="8" cy="8" r="1"/>
                    </svg>
                </div>
            </div>

            <strong>
                {{ number_format($stats['kategori'], 0, ',', '.') }}
            </strong>

            <small>Kategori barang terdaftar</small>

        </div>


        <!-- TOTAL PENGGUNA -->
        <div class="stat">

            <div class="stat-top">
                <span class="stat-label">Total Pengguna</span>

                <div class="stat-icon">
                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.8">
                        <circle cx="9" cy="8" r="4"/>
                        <path d="M2 21v-2a7 7 0 0 1 14 0v2"/>
                        <path d="M16 4a4 4 0 0 1 0 8M19 15a6 6 0 0 1 3 5"/>
                    </svg>
                </div>
            </div>

            <strong>
                {{ number_format($stats['pengguna'], 0, ',', '.') }}
            </strong>

            <small>Akun pengguna terdaftar</small>

        </div>

    </div>


    <!-- RECENT REPORTS -->
    <section class="card">

        <div class="card-header">

            <div>
                <h2>Laporan Terbaru</h2>

                <p class="card-subtitle">
                    Daftar laporan barang yang terakhir masuk
                    ke sistem Tel-Find.
                </p>
            </div>

            <span class="status">
                {{ $laporanTerbaru->count() }} Laporan
            </span>

        </div>


        <div class="table-wrap">

            <table>

                <thead>
                    <tr>
                        <th>ID LAPORAN</th>
                        <th>NAMA BARANG</th>
                        <th>JENIS LAPORAN</th>
                        <th>LOKASI</th>
                        <th>STATUS</th>
                    </tr>
                </thead>


                <tbody>

                    @forelse($laporanTerbaru as $laporan)

                        <tr>

                            <td>
                                #{{ $laporan->id_laporan ?? '-' }}
                            </td>

                            <td>
                                <strong>
                                    {{ $laporan->nama_barang ?? '-' }}
                                </strong>
                            </td>

                            <td>
                                {{ $laporan->jenis_laporan ?? '-' }}
                            </td>

                            <td>
                                {{ $laporan->lokasi ?? '-' }}
                            </td>

                            <td>
                                <span class="status">
                                    {{ $laporan->status ?? 'Belum diketahui' }}
                                </span>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="empty-state">
                                Belum ada laporan barang yang masuk.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </section>


    <!-- FOOTNOTE -->
    <div style="
        margin-top: 22px;
        color: #999;
        font-size: 10px;
        text-align: right;
    ">
        Tel-Find Administration Dashboard
    </div>

@endsection
