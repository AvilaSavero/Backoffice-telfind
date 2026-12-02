<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Laporan;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LaporanController extends Controller
{
    private const JENIS  = ['hilang', 'ditemukan'];
    private const STATUS = ['menunggu', 'diverifikasi', 'diklaim', 'selesai'];

    public function index(Request $request)
    {
        $q     = $request->query('q');
        $jenis = $request->query('jenis');

        $laporan = Laporan::with(['kategori', 'pelapor'])
            ->when($q, fn ($query) => $query->where('nama_barang', 'ilike', "%{$q}%"))
            ->when($jenis, fn ($query) => $query->where('jenis_laporan', $jenis))
            ->orderByDesc('id_laporan')
            ->get();

        return view('laporan.index', [
            'laporan'   => $laporan,
            'q'         => $q,
            'jenis'     => $jenis,
            'jenisList' => self::JENIS,
        ]);
    }

    public function create()
    {
        return view('laporan.form', $this->formData(null));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['id_user'] = session('admin.id_user');

        Laporan::create($data);

        return redirect()->route('laporan.index')
            ->with('success', 'Laporan berhasil ditambahkan.');
    }

    public function edit(Laporan $laporan)
    {
        return view('laporan.form', $this->formData($laporan));
    }

    public function update(Request $request, Laporan $laporan)
    {
        $laporan->update($this->validated($request));

        return redirect()->route('laporan.index')
            ->with('success', 'Laporan berhasil diperbarui.');
    }

    public function destroy(Laporan $laporan)
    {
        try {
            $laporan->delete();
        } catch (QueryException $e) {
            return redirect()->route('laporan.index')
                ->with('error', 'Laporan tidak bisa dihapus karena masih terhubung dengan data lain (klaim, foto, atau riwayat).');
        }

        return redirect()->route('laporan.index')
            ->with('success', 'Laporan berhasil dihapus.');
    }

    private function formData(?Laporan $laporan): array
    {
        return [
            'laporan'    => $laporan,
            'kategori'   => Kategori::orderBy('nama_kategori')->get(),
            'jenisList'  => self::JENIS,
            'statusList' => self::STATUS,
        ];
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'jenis_laporan'    => ['required', Rule::in(self::JENIS)],
            'id_kategori'      => ['required', 'integer', 'exists:kategori,id_kategori'],
            'nama_barang'      => ['required', 'string', 'max:255'],
            'deskripsi'        => ['nullable', 'string'],
            'lokasi'           => ['nullable', 'string', 'max:255'],
            'tanggal_kejadian' => ['required', 'date'],
            'status'           => ['required', Rule::in(self::STATUS)],
        ]);
    }
}