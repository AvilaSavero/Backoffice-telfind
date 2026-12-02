@extends('layouts.app')

@section('title', 'Kelola Laporan')

@section('content')
<h1 class="page-title">Kelola Laporan</h1>
<p class="page-description">Pantau dan kelola laporan barang hilang dan barang <strong>temuan</strong>.</p>

<div class="card">
    <form method="GET" action="{{ route('laporan.index') }}" class="toolbar">
        <input type="text" name="q" value="{{ $q }}" placeholder="Cari nama barang... (tekan Enter)">
        <select name="jenis" onchange="this.form.submit()">
            <option value="">Semua jenis</option>
            @foreach ($jenisList as $j)
                <option value="{{ $j }}" @selected($jenis === $j)>{{ ucfirst($j) }}</option>
            @endforeach
        </select>
        <a href="{{ route('laporan.create') }}" class="btn btn-primary">+ Tambah Laporan</a>
    </form>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>BARANG</th>
                    <th>JENIS</th>
                    <th>KATEGORI</th>
                    <th>TANGGAL</th>
                    <th>STATUS</th>
                    <th>PELAPOR</th>
                    <th>AKSI</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($laporan as $l)
                    <tr>
                        <td>
                            <strong>{{ $l->nama_barang }}</strong><br>
                            <span class="muted">{{ $l->lokasi ?? '-' }}</span>
                        </td>
                        <td><span class="chip">{{ $l->jenis_laporan }}</span></td>
                        <td>{{ $l->kategori->nama_kategori ?? '-' }}</td>
                        <td>{{ \Illuminate\Support\Carbon::parse($l->tanggal_kejadian)->format('d M Y') }}</td>
                        <td><span class="badge badge-{{ $l->status }}">{{ $l->status }}</span></td>
                        <td>{{ $l->pelapor->nama ?? '-' }}</td>
                        <td class="actions">
                            <a href="{{ route('laporan.edit', $l->id_laporan) }}" class="btn btn-warning">Ubah</a>
                            <form action="{{ route('laporan.destroy', $l->id_laporan) }}" method="POST"
                                  onsubmit="return confirm('Hapus laporan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="empty-state">Laporan tidak ditemukan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection