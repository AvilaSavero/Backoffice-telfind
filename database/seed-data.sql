-- ============================================================
-- Data contoh Backoffice Telfind (tabel fokus: kategori dan laporan_barang)
-- Jalankan di Supabase: SQL Editor -> New query -> tempel -> Run
-- Aman dijalankan ulang: data yang sudah ada tidak digandakan.
-- Struktur tabel TIDAK diubah, hanya menambah baris data.
-- ============================================================

-- 1. KATEGORI (hasil akhir minimal 10 baris)
insert into kategori (nama_kategori, deskripsi)
select v.nama, v.deskripsi
from (values
  ('Elektronik',              'Perangkat elektronik pribadi seperti HP, earphone, dan charger'),
  ('Alat Tulis',              'Pulpen, pensil, penggaris, dan kotak pensil'),
  ('Buku dan Dokumen',        'Buku pelajaran, buku catatan, dan berkas sekolah'),
  ('Pakaian',                 'Jaket, hoodie, topi, dan seragam'),
  ('Tas dan Dompet',          'Tas, dompet, dan tempat kartu'),
  ('Botol dan Tempat Makan',  'Botol minum dan kotak makan'),
  ('Kunci dan Aksesori',      'Kunci motor, gantungan kunci, dan jam tangan'),
  ('Perlengkapan Olahraga',   'Sepatu olahraga dan perlengkapan olahraga lainnya'),
  ('Perlengkapan Praktik',    'Kalkulator ilmiah dan alat praktik jurusan'),
  ('Lainnya',                 'Barang yang tidak termasuk kategori lain')
) as v(nama, deskripsi)
where not exists (
  select 1 from kategori k where lower(k.nama_kategori) = lower(v.nama)
);

-- 2. LAPORAN_BARANG (menambah 10 baris; pelapor dipilih dari akun yang sudah ada di tabel users)
with u as (
  select array_agg(id_user order by id_user) as ids from users
)
insert into laporan_barang
  (id_user, id_kategori, jenis_laporan, nama_barang, deskripsi, lokasi, tanggal_kejadian, status)
select
  u.ids[1 + (v.no % cardinality(u.ids))],
  (select id_kategori from kategori where lower(nama_kategori) = lower(v.kategori) limit 1),
  v.jenis,
  v.barang,
  v.deskripsi,
  v.lokasi,
  v.tanggal::date,
  v.status
from u, (values
  (1,  'Elektronik',             'hilang',    'Earphone Bluetooth putih',  'Earphone TWS putih dengan casing pecah di salah satu sisi',          'Lab Komputer 2',   '2026-11-10', 'menunggu'),
  (2,  'Elektronik',             'ditemukan', 'Charger laptop hitam',      'Charger laptop 65W, kabel dililit selotip hitam',                     'Ruang Guru',       '2026-11-12', 'diverifikasi'),
  (3,  'Alat Tulis',             'hilang',    'Kotak pensil biru',         'Kotak pensil kain biru tua berisi dua pulpen dan satu penggaris',     'Ruang XI PPLG 4',  '2026-11-13', 'menunggu'),
  (4,  'Pakaian',               'ditemukan', 'Jaket denim biru',          'Jaket denim ukuran M ditemukan di bangku koridor',                    'Koridor Lantai 2', '2026-11-14', 'diverifikasi'),
  (5,  'Botol dan Tempat Makan', 'hilang',    'Botol minum hitam',         'Botol minum stainless warna hitam kapasitas 750 ml',                  'Kantin',           '2026-11-15', 'diklaim'),
  (6,  'Kunci dan Aksesori',     'ditemukan', 'Kunci motor gantungan merah','Kunci motor dengan gantungan kunci warna merah',                     'Parkiran Siswa',   '2026-11-17', 'selesai'),
  (7,  'Buku dan Dokumen',       'hilang',    'Buku catatan Basis Data',   'Buku tulis bersampul hijau berisi catatan materi basis data',         'Perpustakaan',     '2026-11-18', 'menunggu'),
  (8,  'Tas dan Dompet',         'ditemukan', 'Dompet kulit cokelat',      'Dompet kulit cokelat berisi kartu pelajar, sudah diserahkan ke piket','Lapangan Basket',  '2026-11-20', 'diklaim'),
  (9,  'Perlengkapan Praktik',   'hilang',    'Kalkulator ilmiah',         'Kalkulator ilmiah hitam dengan stiker nama di bagian belakang',       'Lab Jaringan',     '2026-11-24', 'menunggu'),
  (10, 'Perlengkapan Olahraga',  'ditemukan', 'Sepatu olahraga putih',     'Sepasang sepatu olahraga putih ukuran 42 di dekat ruang ganti',       'Aula',             '2026-11-26', 'selesai')
) as v(no, kategori, jenis, barang, deskripsi, lokasi, tanggal, status)
where not exists (
  select 1 from laporan_barang l where l.nama_barang = v.barang
);

-- 3. Cek hasil: masing-masing tabel fokus harus minimal 10 baris
select 'kategori' as tabel, count(*) as jumlah from kategori
union all
select 'laporan_barang', count(*) from laporan_barang;