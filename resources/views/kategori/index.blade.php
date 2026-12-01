@extends('layouts.app')

@section('title', 'Kategori Barang')

@section('content')
<div class="card">
    <h2>Kategori Barang</h2>
    <a href="{{ route('kategori.create') }}" class="btn btn-primary">+ Tambah Kategori</a>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Kategori</th>
                <th>Deskripsi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($kategori as $k)
                <tr>
                    <td>{{ $k->id_kategori }}</td>
                    <td>{{ $k->nama_kategori }}</td>
                    <td>{{ $k->deskripsi ?? '-' }}</td>
                    <td class="actions">
                        <a href="{{ route('kategori.edit', $k->id_kategori) }}" class="btn btn-warning">Edit</a>
                        <form action="{{ route('kategori.destroy', $k->id_kategori) }}" method="POST"
                              onsubmit="return confirm('Hapus kategori ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4">Belum ada kategori.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection