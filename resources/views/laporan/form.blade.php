@extends('layouts.app')

@section('title', $laporan ? 'Ubah Laporan' : 'Tambah Laporan')

@section('content')
<h1 class="page-title">{{ $laporan ? 'Ubah Laporan' : 'Tambah Laporan' }}</h1>
<p class="page-description">Lengkapi data laporan barang, lalu simpan.</p>

<div class="card" style="max-width: 720px;">
    <form action="{{ $laporan ? route('laporan.update', $laporan->id_laporan) : route('laporan.store') }}" method="POST">
        @csrf
        @if ($laporan)
            @method('PUT')
        @endif

        <label for="nama_barang">Nama barang</label>
        <input type="text" id="nama_barang" name="nama_barang"
               value="{{ old('nama_barang', $laporan->nama_barang ?? '') }}">
        @error('nama_barang') <div class="error-text">{{ $message }}</div> @enderror

        <div class="row2">
            <div>
                <label for="jenis_laporan">Jenis laporan</label>
                <select id="jenis_laporan" name="jenis_laporan">
                    <option value="">Pilih jenis</option>
                    @foreach ($jenisList as $j)
                        <option value="{{ $j }}" @selected(old('jenis_laporan', $laporan->jenis_laporan ?? '') === $j)>{{ ucfirst($j) }}</option>
                    @endforeach
                </select>
                @error('jenis_laporan') <div class="error-text">{{ $message }}</div> @enderror
            </div>
            <div>
                <label for="id_kategori">Kategori</label>
                <select id="id_kategori" name="id_kategori">
                    <option value="">Pilih kategori</option>
                    @foreach ($kategori as $k)
                        <option value="{{ $k->id_kategori }}" @selected((string) old('id_kategori', $laporan->id_kategori ?? '') === (string) $k->id_kategori)>{{ $k->nama_kategori }}</option>
                    @endforeach
                </select>
                @error('id_kategori') <div class="error-text">{{ $message }}</div> @enderror
            </div>
        </div>

        <label for="deskripsi">Deskripsi</label>
        <textarea id="deskripsi" name="deskripsi" rows="3">{{ old('deskripsi', $laporan->deskripsi ?? '') }}</textarea>
        @error('deskripsi') <div class="error-text">{{ $message }}</div> @enderror

        <div class="row2">
            <div>
                <label for="lokasi">Lokasi</label>
                <input type="text" id="lokasi" name="lokasi" value="{{ old('lokasi', $laporan->lokasi ?? '') }}">
                @error('lokasi') <div class="error-text">{{ $message }}</div> @enderror
            </div>
            <div>
                <label for="tanggal_kejadian">Tanggal kejadian</label>
                <input type="date" id="tanggal_kejadian" name="tanggal_kejadian"
                       value="{{ old('tanggal_kejadian', $laporan->tanggal_kejadian ?? '') }}">
                @error('tanggal_kejadian') <div class="error-text">{{ $message }}</div> @enderror
            </div>
        </div>

        <label for="status">Status</label>
        <select id="status" name="status">
            @foreach ($statusList as $s)
                <option value="{{ $s }}" @selected(old('status', $laporan->status ?? 'menunggu') === $s)>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
        @error('status') <div class="error-text">{{ $message }}</div> @enderror

        <div class="actions" style="margin-top: 22px;">
            <button type="submit" class="btn btn-primary">{{ $laporan ? 'Simpan perubahan' : 'Tambah laporan' }}</button>
            <a href="{{ route('laporan.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection