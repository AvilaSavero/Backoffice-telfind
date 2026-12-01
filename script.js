
import { supabase } from "./supabase.js";

// MENAMPILKAN KATEGORI
async function tampilkanKategori() {
    const { data, error } = await supabase
        .from("kategori")
        .select("*")
        .order("id_kategori");

    if (error) {
        console.error(error.message);
        return;
    }

    document.getElementById("daftar-kategori").innerHTML =
        data.map(k => `
            <div class="kategori-item">
                <h3>${k.nama_kategori}</h3>
                <p>${k.deskripsi ?? "-"}</p>
            </div>
        `).join("");
}

// MENAMPILKAN LAPORAN

async function tampilkanLaporan() {
    const container = document.getElementById("daftar-laporan");

    const { data, error } = await supabase
        .from("laporan_barang")
        .select(`
            id_laporan,
            jenis_laporan,
            nama_barang,
            deskripsi,
            lokasi,
            tanggal_kejadian,
            status,
            kategori(nama_kategori)
        `)
        .order("tanggal_lapor", { ascending: false });

    if (error) {
        console.error("Gagal mengambil laporan:", error.message);
        container.innerHTML = "Gagal memuat laporan.";
        return;
    }

    if (data.length === 0) {
        container.innerHTML = "Belum ada laporan barang.";
        return;
    }

    container.innerHTML = data.map(l => `
        <div class="laporan-item">
            <h3>${l.nama_barang}</h3>
            <p>Jenis: ${l.jenis_laporan}</p>
            <p>Kategori: ${l.kategori?.nama_kategori ?? "-"}</p>
            <p>Deskripsi: ${l.deskripsi ?? "-"}</p>
            <p>Lokasi: ${l.lokasi ?? "-"}</p>
            <p>Tanggal: ${l.tanggal_kejadian}</p>
            <p>Status: ${l.status}</p>
        </div>
    `).join("");
}


// JALANKAN
tampilkanKategori();
tampilkanLaporan();
