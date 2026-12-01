<label for="nama_kategori">Nama Kategori</label>
<input type="text" id="nama_kategori" name="nama_kategori"
       value="{{ old('nama_kategori', $kategori->nama_kategori ?? '') }}">
@error('nama_kategori')
    <div class="error-text">{{ $message }}</div>
@enderror

<label for="deskripsi">Deskripsi</label>
<textarea id="deskripsi" name="deskripsi" rows="4">{{ old('deskripsi', $kategori->deskripsi ?? '') }}</textarea>
@error('deskripsi')
    <div class="error-text">{{ $message }}</div>
@enderror

<div style="margin-top: 20px;">
    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="{{ route('kategori.index') }}" class="btn btn-secondary">Batal</a>
</div>