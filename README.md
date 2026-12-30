<div align="center">

# Absensi Kampus

**Absen kuliah cukup sekali scan QR.**

Dosen membuka sesi dan menampilkan QR, mahasiswa memindainya dari ponsel, kehadiran langsung tercatat.

![Laravel 10](https://img.shields.io/badge/Laravel-10-3E54A0?style=flat-square&logo=laravel&logoColor=white)
![PHP 8.1+](https://img.shields.io/badge/PHP-8.1+-3E54A0?style=flat-square&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-3E54A0?style=flat-square&logo=mysql&logoColor=white)
![Bootstrap 5.3](https://img.shields.io/badge/Bootstrap-5.3-3E54A0?style=flat-square&logo=bootstrap&logoColor=white)

[Tampilan](#tampilan) · [Fitur](#fitur) · [Instalasi](#instalasi) · [Akun demo](#akun-demo) · [Cara pakai](#cara-pakai) · [Deploy](#deploy-ke-vercel) · [Bantuan](#bantuan)

<img src="docs/screenshots/beranda.webp" alt="Halaman beranda Absensi Kampus dengan model 3D tangan memegang ponsel" width="100%">

</div>

## Tampilan

### Admin

Ringkasan kehadiran, jadwal hari ini, dan sesi terbaru dalam satu layar. Gambar di bawah mengikuti tema GitHub kamu, terang atau gelap.

<picture>
  <source media="(prefers-color-scheme: dark)" srcset="docs/screenshots/admin-dashboard-gelap.webp">
  <img src="docs/screenshots/admin-dashboard.webp" alt="Dashboard admin" width="100%">
</picture>

### Dosen

<table>
  <tr>
    <td width="50%"><img src="docs/screenshots/dosen-dashboard.webp" alt="Dashboard dosen"></td>
    <td width="50%"><img src="docs/screenshots/dosen-qr.webp" alt="Sesi absensi QR dengan daftar mahasiswa yang sudah hadir"></td>
  </tr>
  <tr>
    <td align="center">Kelas yang diampu dan rata-rata kehadirannya</td>
    <td align="center">QR berganti otomatis, daftar hadir ikut diperbarui</td>
  </tr>
</table>

### Mahasiswa

<table align="center">
  <tr>
    <td><img src="docs/screenshots/mahasiswa-hp.webp" alt="Dashboard mahasiswa di ponsel" width="300"></td>
    <td><img src="docs/screenshots/mahasiswa-statistik-hp.webp" alt="Statistik kehadiran di ponsel" width="300"></td>
  </tr>
  <tr>
    <td align="center">Beranda di ponsel</td>
    <td align="center">Statistik kehadiran</td>
  </tr>
</table>

<sub>Semua nama dan angka pada gambar adalah data contoh.</sub>

## Fitur

| Admin | Dosen | Mahasiswa |
|:--|:--|:--|
| Kelola fakultas, prodi, dosen, mahasiswa | Buka dan tutup sesi absensi QR | Scan QR dari kamera ponsel |
| Kelola mata kuliah dan jadwal | Absensi manual dan koreksi status | Ketik kode sesi bila kamera bermasalah |
| Pantau dan ubah data absensi | Setujui atau tolak pengajuan izin | Ajukan atau batalkan izin dan sakit |
| Laporan kehadiran siap cetak | Laporan kehadiran siap cetak | Riwayat, statistik, dan cetak laporan |
| Atur lokasi kampus dan data akademik | Lihat jadwal, kelas, dan mahasiswa | Lihat jadwal dan mata kuliah |

Semua peran punya halaman login sendiri, foto profil, serta mode terang dan gelap.

### Pemeriksaan saat scan

```mermaid
flowchart LR
    A[Dosen membuka sesi] --> B[QR tampil dan berganti otomatis]
    B --> C[Mahasiswa scan]
    C --> D{Token berlaku, sesi dibuka,<br/>prodi sesuai, belum absen?}
    D -- Ya --> E[Tercatat hadir]
    D -- Tidak --> F[Ditolak dengan alasannya]
```

QR berganti tiap 60 detik, jadi foto QR lama tidak bisa dipakai lagi.

> [!NOTE]
> Lokasi kampus dan radius sudah bisa diatur admin, dan mahasiswa bisa mengecek jaraknya di dashboard. Namun absen **belum ditolak** bila mahasiswa berada di luar radius.

## Instalasi

Kebutuhan: PHP 8.1 ke atas, Composer 2, dan MySQL 5.7 ke atas. Koneksi internet diperlukan karena gambar QR dan pustaka tampilan dimuat dari luar.

**1. Ambil kode dan pasang dependensi**

```bash
git clone https://github.com/fkhri96/absensi.git
cd absensi
composer install
```

**2. Siapkan konfigurasi**

```bash
cp .env.example .env
php artisan key:generate
```

Buat database kosong bernama `absensi`, lalu sesuaikan `.env`:

```env
APP_NAME="Absensi Kampus"

DB_DATABASE=absensi
DB_USERNAME=root
DB_PASSWORD=
```

**3. Buat tabel dan akun demo**

```bash
php artisan migrate
php artisan db:seed --class=DemoUsersSeeder
php artisan storage:link
```

**4. Jalankan**

```bash
php artisan serve
```

Buka <http://127.0.0.1:8000>.

## Akun demo

| Peran | Halaman login | Email | Password |
|:--|:--|:--|:--|
| Admin | `/admin/login` | `admin@kampus.ac.id` | `admin12345` |
| Dosen | `/dosen/login` | `dosen@kampus.ac.id` | `dosen12345` |
| Mahasiswa | `/mahasiswa/login` | `mahasiswa@kampus.ac.id` | `mahasiswa12345` |

Akun dosen dan mahasiswa di atas hanya untuk melihat tampilan, karena belum terhubung ke data NIDN dan NIM. Untuk mencoba absen sampai selesai, tambahkan dosen dan mahasiswa baru lewat menu admin.

> [!WARNING]
> Ganti atau hapus akun demo sebelum aplikasi dipakai sungguhan.

## Cara pakai

**Admin**
1. Isi data berurutan: Fakultas, Program Studi, Dosen, Mahasiswa, Mata Kuliah, Jadwal.
2. Tentukan titik dan radius kampus di **Pengaturan QR**.
3. Atur tahun akademik dan batas minimal kehadiran di **Pengaturan Sistem**.

**Dosen**
1. Buka **Sesi Absensi QR**, lalu buat sesi untuk kelas yang sedang diajar.
2. Tampilkan QR di layar kelas. Daftar mahasiswa yang hadir bertambah sendiri.
3. Tutup sesi setelah selesai. Mahasiswa yang gagal scan bisa dicatat di **Absensi Manual**.

**Mahasiswa**
1. Ketuk **Scan** dan izinkan akses kamera.
2. Arahkan ke QR di layar dosen. Kehadiran tersimpan begitu QR terbaca.
3. Berhalangan hadir? Ajukan izin atau sakit. Pengajuan bisa dibatalkan selama belum diproses.

## Deploy ke Vercel

Repo ini sudah berisi `vercel.json` dan `api/index.php`. Impor repo ke [Vercel](https://vercel.com), lalu isi Environment Variables:

| Variabel | Nilai |
|:--|:--|
| `APP_KEY` | hasil `php artisan key:generate --show` |
| `APP_URL` | alamat situs di Vercel, diawali `https://` |
| `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` | data MySQL online |

Tabel dibuat dengan menjalankan `php artisan migrate` dari laptop yang tersambung ke database online tersebut.

> [!IMPORTANT]
> Penyimpanan file di Vercel tidak permanen. Foto profil dan bukti izin butuh penyimpanan terpisah seperti S3 agar tidak hilang.

## Bantuan

<details>
<summary><b>Kamera tidak terbuka saat scan</b></summary>

Browser hanya mengizinkan kamera di `https://` atau `localhost`. Membuka lewat IP lokal seperti `http://192.168.x.x:8000` akan diblokir. Pakai alamat Vercel atau tunnel seperti ngrok, atau ketik kode sesi secara manual.
</details>

<details>
<summary><b>Muncul pesan "Halaman sudah kedaluwarsa"</b></summary>

Halaman terlalu lama dibiarkan terbuka atau kamu sudah login ulang di tab lain. Kirim sekali lagi, isian selain password dan file tetap tersimpan.
</details>

<details>
<summary><b>Tidak bisa login dengan akun demo</b></summary>

```bash
php artisan db:seed --class=DemoUsersSeeder
```
</details>

<details>
<summary><b>Foto profil tidak muncul</b></summary>

```bash
php artisan storage:link
```
</details>

<details>
<summary><b>Perubahan .env tidak berpengaruh</b></summary>

```bash
php artisan optimize:clear
```
</details>

## Teknologi

Laravel 10, Blade, Bootstrap 5.3, dan MySQL. Pemindai QR memakai jsQR, gambar QR dari goqr.me, model 3D di beranda memakai Three.js, dialog memakai SweetAlert2, dan pemotong foto memakai Cropper.js.

```
app/Http/Controllers/   Admin, Dosen, Mahasiswa, login, dan profil
app/Services/           Rekap kehadiran, jadwal harian, pengaturan sistem
database/               Migrasi dan akun demo
resources/views/        Tampilan per peran dan komponen bersama
resources/3d/           Berkas Blender untuk model di beranda
routes/web.php          Semua rute
```

## Rencana

- [ ] Tolak absen di luar radius kampus
- [ ] Ekspor laporan ke Excel
- [ ] Notifikasi lewat email atau WhatsApp

## Pembuat

Dibuat oleh **Alhady Fakhri Algayansyah** ([@fkhri96](https://github.com/fkhri96)). Lisensi [MIT](https://opensource.org/licenses/MIT).
