<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SaranaPrasarana;

class SaranaPrasaranaSeeder extends Seeder
{
    public function run(): void
    {
        // Daftar data dummy yang realistis untuk Lab Komputer
        $data = [
            // Kondisi Baik (15 Data)
            ['nama' => 'PC Desktop Core i5', 'jenis' => 'Elektronik', 'kondisi' => 'Baik', 'lokasi' => 'Lab Komputer 1', 'catatan' => 'RAM 16GB, SSD 512GB'],
            ['nama' => 'Monitor LG 24 Inch', 'jenis' => 'Elektronik', 'kondisi' => 'Baik', 'lokasi' => 'Lab Komputer 1', 'catatan' => 'Layar normal, tidak ada dead pixel'],
            ['nama' => 'Keyboard Mechanical', 'jenis' => 'Aksesoris', 'kondisi' => 'Baik', 'lokasi' => 'Lab Komputer 1', 'catatan' => 'Semua tombol berfungsi'],
            ['nama' => 'Mouse Logitech', 'jenis' => 'Aksesoris', 'kondisi' => 'Baik', 'lokasi' => 'Lab Komputer 1', 'catatan' => 'Sensor optik responsif'],
            ['nama' => 'AC Daikin 1.5 PK', 'jenis' => 'Fasilitas', 'kondisi' => 'Baik', 'lokasi' => 'Lab Komputer 1', 'catatan' => 'Suhu dingin, rutin diservis'],
            ['nama' => 'Proyektor Epson', 'jenis' => 'Elektronik', 'kondisi' => 'Baik', 'lokasi' => 'Lab Komputer 1', 'catatan' => 'Lampu proyektor masih terang'],
            ['nama' => 'Switch Hub 24 Port', 'jenis' => 'Jaringan', 'kondisi' => 'Baik', 'lokasi' => 'Ruang Server', 'catatan' => 'Semua port berfungsi normal'],
            ['nama' => 'Router Mikrotik', 'jenis' => 'Jaringan', 'kondisi' => 'Baik', 'lokasi' => 'Ruang Server', 'catatan' => 'Konfigurasi stabil'],
            ['nama' => 'Meja Komputer Kayu', 'jenis' => 'Mebel', 'kondisi' => 'Baik', 'lokasi' => 'Lab Komputer 2', 'catatan' => 'Tidak ada goresan parah'],
            ['nama' => 'Kursi Ergonomis', 'jenis' => 'Mebel', 'kondisi' => 'Baik', 'lokasi' => 'Lab Komputer 2', 'catatan' => 'Busa masih empuk'],
            ['nama' => 'PC Desktop Core i7', 'jenis' => 'Elektronik', 'kondisi' => 'Baik', 'lokasi' => 'Lab Jaringan', 'catatan' => 'Digunakan untuk virtualisasi'],
            ['nama' => 'Monitor Samsung 27 Inch', 'jenis' => 'Elektronik', 'kondisi' => 'Baik', 'lokasi' => 'Lab Jaringan', 'catatan' => 'Resolusi 2K'],
            ['nama' => 'Whiteboard 120x240', 'jenis' => 'Fasilitas', 'kondisi' => 'Baik', 'lokasi' => 'Lab Komputer 1', 'catatan' => 'Papan tulis bersih'],
            ['nama' => 'Kabel UTP Cat6', 'jenis' => 'Jaringan', 'kondisi' => 'Baik', 'lokasi' => 'Lab Jaringan', 'catatan' => 'Tertata rapi di rack'],
            ['nama' => 'UPS APC 1200VA', 'jenis' => 'Elektronik', 'kondisi' => 'Baik', 'lokasi' => 'Ruang Server', 'catatan' => 'Baterai masih awet'],

            // Kondisi Rusak Ringan (6 Data)
            ['nama' => 'PC Desktop Core i3', 'jenis' => 'Elektronik', 'kondisi' => 'Rusak Ringan', 'lokasi' => 'Lab Komputer 2', 'catatan' => 'Kipas prosesor berisik'],
            ['nama' => 'Mouse Genius', 'jenis' => 'Aksesoris', 'kondisi' => 'Rusak Ringan', 'lokasi' => 'Lab Komputer 2', 'catatan' => 'Klik kiri agak macet'],
            ['nama' => 'Keyboard Standar', 'jenis' => 'Aksesoris', 'kondisi' => 'Rusak Ringan', 'lokasi' => 'Lab Komputer 1', 'catatan' => 'Tombol spasi kurang responsif'],
            ['nama' => 'Kursi Lipat', 'jenis' => 'Mebel', 'kondisi' => 'Rusak Ringan', 'lokasi' => 'Ruang Dosen', 'catatan' => 'Sandaran agak goyang'],
            ['nama' => 'Kabel HDMI', 'jenis' => 'Aksesoris', 'kondisi' => 'Rusak Ringan', 'lokasi' => 'Lab Komputer 1', 'catatan' => 'Kadang sinyal putus-putus'],
            ['nama' => 'Lampu Neon LED', 'jenis' => 'Fasilitas', 'kondisi' => 'Rusak Ringan', 'lokasi' => 'Lab Jaringan', 'catatan' => 'Kedap-kedip saat dinyalakan'],

            // Kondisi Rusak Berat (4 Data)
            ['nama' => 'Monitor Acer 19 Inch', 'jenis' => 'Elektronik', 'kondisi' => 'Rusak Berat', 'lokasi' => 'Gudang', 'catatan' => 'Layar pecah, mati total'],
            ['nama' => 'PC Desktop Pentium', 'jenis' => 'Elektronik', 'kondisi' => 'Rusak Berat', 'lokasi' => 'Gudang', 'catatan' => 'Motherboard mati, tidak mau booting'],
            ['nama' => 'AC Sharp 1 PK', 'jenis' => 'Fasilitas', 'kondisi' => 'Rusak Berat', 'lokasi' => 'Lab Komputer 2', 'catatan' => 'Kompresor mati, hanya keluar angin'],
            ['nama' => 'Proyektor BenQ Lama', 'jenis' => 'Elektronik', 'kondisi' => 'Rusak Berat', 'lokasi' => 'Gudang', 'catatan' => 'Lampu proyektor putus dan partus'],
        ];

        foreach ($data as $item) {
            SaranaPrasarana::create([
                'nama_sarana' => $item['nama'],
                'jenis' => $item['jenis'],
                'kondisi' => $item['kondisi'],
                'lokasi' => $item['lokasi'],
                'catatan' => $item['catatan'],
                'gambar' => null, // Dibuat null dulu (nanti admin bisa upload manual jika mau)
            ]);
        }
    }
}