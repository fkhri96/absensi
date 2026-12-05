<p align="center">
  <img src="https://capsule-render.vercel.app/api?type=waving&color=0:0f2027,50:0e7490,100:06b6d4&height=160&section=header&text=Absensi%20Kampus&fontSize=44&fontColor=ffffff&fontAlignY=36&desc=Presensi%20kuliah%20dengan%20QR%20Code%20%2B%20GPS&descAlignY=58&descSize=16&animation=fadeIn" alt="Absensi Kampus" width="100%" />
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Laravel_10-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel 10" />
  <img src="https://img.shields.io/badge/PHP_8.1+-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP 8.1+" />
  <img src="https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL" />
  <img src="https://img.shields.io/badge/Bootstrap_5-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white" alt="Bootstrap 5" />
  <img src="https://img.shields.io/badge/Vercel-000000?style=for-the-badge&logo=vercel&logoColor=white" alt="Vercel" />
</p>

<p align="center">
  <img src="https://img.shields.io/github/license/fkhri96/absensi?style=flat-square&color=06b6d4" alt="License" />
  <img src="https://img.shields.io/github/last-commit/fkhri96/absensi?style=flat-square&color=0e7490" alt="Last commit" />
  <img src="https://img.shields.io/github/repo-size/fkhri96/absensi?style=flat-square&color=0f2027" alt="Repo size" />
  <img src="https://img.shields.io/github/stars/fkhri96/absensi?style=flat-square&color=f59e0b" alt="Stars" />
</p>

<h3 align="center">📲 Presensi perkuliahan tanpa kertas, tanpa titip absen.</h3>

<p align="center">
  Dosen membuka sesi dan menampilkan QR Code, mahasiswa scan dari HP,<br />
  lalu sistem memastikan mereka benar-benar berada di area kampus lewat GPS.
</p>

<p align="center">
  <a href="#-tentang-aplikasi">Tentang</a> •
  <a href="#-fitur">Fitur</a> •
  <a href="#-alur-absensi">Alur</a> •
  <a href="#-tampilan">Tampilan</a> •
  <a href="#-instalasi">Instalasi</a> •
  <a href="#-akun-demo">Akun Demo</a> •
  <a href="#-cara-menggunakan">Cara Pakai</a> •
  <a href="#-pemecahan-masalah">Bantuan</a>
</p>

<br />

## 📖 Tentang Aplikasi

Absensi dengan kertas tanda tangan rawan **titip absen**, memakan waktu kuliah, dan merepotkan saat direkap. **Absensi Kampus** menggantinya dengan presensi digital yang cepat dan sulit dicurangi.

<table>
  <tr>
    <td align="center" width="25%">🔳<br /><b>QR Dinamis</b><br /><sub>Token QR bisa diperbarui kapan saja</sub></td>
    <td align="center" width="25%">📍<br /><b>Validasi GPS</b><br /><sub>Absen hanya dari dalam radius kampus</sub></td>
    <td align="center" width="25%">⚡<br /><b>Cepat</b><br /><sub>Cukup scan, kehadiran langsung tercatat</sub></td>
    <td align="center" width="25%">🖨️<br /><b>Siap Cetak</b><br /><sub>Rekap otomatis, tinggal cetak</sub></td>
  </tr>
</table>

Aplikasi ini memiliki **3 role** dengan halaman login dan hak akses terpisah: **Admin**, **Dosen**, dan **Mahasiswa**.

<br />

## ✨ Fitur

<table>
  <tr>
    <th width="33%">🛡️ Admin</th>
    <th width="33%">👨‍🏫 Dosen</th>
    <th width="33%">👨‍🎓 Mahasiswa</th>
  </tr>
  <tr valign="top">
    <td>
      ✅ Dashboard statistik<br />
      ✅ Kelola mahasiswa &amp; dosen<br />
      ✅ Kelola fakultas &amp; prodi<br />
      ✅ Kelola mata kuliah<br />
      ✅ Kelola jadwal kuliah<br />
      ✅ Kelola sesi &amp; data absensi<br />
      ✅ Laporan absensi + cetak<br />
      ✅ Pengaturan QR &amp; lokasi kampus<br />
      ✅ Pengaturan sistem<br />
      ✅ Ganti password
    </td>
    <td>
      ✅ Dashboard &amp; notifikasi<br />
      ✅ Mata kuliah yang diampu<br />
      ✅ Jadwal mengajar<br />
      ✅ Buka/tutup sesi absensi QR<br />
      ✅ Refresh token QR<br />
      ✅ Absensi manual<br />
      ✅ Koreksi status presensi<br />
      ✅ Setujui/tolak surat izin<br />
      ✅ Daftar mahasiswa<br />
      ✅ Laporan + cetak
    </td>
    <td>
      ✅ Dashboard &amp; notifikasi<br />
      ✅ Mata kuliah &amp; jadwal<br />
      ✅ Scan QR untuk absen<br />
      ✅ Validasi lokasi GPS<br />
      ✅ Riwayat absensi<br />
      ✅ Statistik kehadiran<br />
      ✅ Ajukan &amp; batalkan izin/sakit<br />
      ✅ Cetak laporan PDF<br />
      ✅ Profil &amp; foto profil
    </td>
  </tr>
</table>

### 🔒 Keamanan Presensi

| Mekanisme | Cara Kerja |
|:--|:--|
| 🔁 **Token QR dinamis** | Dosen dapat memperbarui token kapan saja, sehingga foto QR lama tidak berlaku lagi. |
| 📍 **Validasi GPS** | Jarak mahasiswa ke titik kampus dihitung dan dicatat. Di luar radius, absen ditolak. |
| ⏯️ **Sesi buka/tutup** | Absen hanya diterima selama sesi berstatus **buka**. |
| 👥 **Role terpisah** | Setiap role memiliki halaman login dan hak akses sendiri. |

<br />

## 🔄 Alur Absensi

```mermaid
flowchart LR
    A["👨‍🏫 Dosen<br/>Buka sesi & tampilkan QR"] --> B["👨‍🎓 Mahasiswa<br/>Scan QR + izinkan GPS"]
    B --> C{"⚙️ Sistem<br/>Token, sesi & radius valid?"}
    C -- Ya --> D["✅ Tercatat Hadir"]
    C -- Tidak --> E["❌ Absen Ditolak"]
    D --> F["🖨️ Laporan siap dicetak"]
```

Status kehadiran: 🟢 **Hadir** · 🔵 **Izin** · 🟡 **Sakit** · 🔴 **Alpa**

<br />

## 🖼️ Tampilan

<table>
  <tr>
    <td align="center" width="50%"><img src="docs/screenshots/beranda.png" alt="Beranda" width="100%" /><br /><sub><b>Beranda</b></sub></td>
    <td align="center" width="50%"><img src="docs/screenshots/admin-dashboard.png" alt="Dashboard Admin" width="100%" /><br /><sub><b>Dashboard Admin</b></sub></td>
  </tr>
  <tr>
    <td align="center" width="50%"><img src="docs/screenshots/dosen-qr.png" alt="QR Sesi Dosen" width="100%" /><br /><sub><b>QR Sesi Absensi (Dosen)</b></sub></td>
    <td align="center" width="50%"><img src="docs/screenshots/mahasiswa-scan.png" alt="Scan QR Mahasiswa" width="100%" /><br /><sub><b>Scan QR (Mahasiswa)</b></sub></td>
  </tr>
</table>

<br />

## ⚙️ Kebutuhan Sistem

| Kebutuhan | Versi Minimal | Cek Versi |
|:--|:--|:--|
| <img src="https://cdn.simpleicons.org/php/777BB4" width="14" /> PHP | 8.1 | `php -v` |
| <img src="https://cdn.simpleicons.org/composer/885630" width="14" /> Composer | 2.x | `composer -V` |
| <img src="https://cdn.simpleicons.org/mysql/4479A1" width="14" /> MySQL / MariaDB | 5.7 / 10.3 | `mysql --version` |
| <img src="https://cdn.simpleicons.org/nodedotjs/5FA04E" width="14" /> Node.js | 16 | `node -v` |

<br />

## 🚀 Instalasi

**1️⃣ Clone repository**

```bash
git clone https://github.com/fkhri96/absensi.git
cd absensi
```

**2️⃣ Install dependensi**

```bash
composer install
npm install
```

**3️⃣ Siapkan file konfigurasi**

```bash
cp .env.example .env
php artisan key:generate
```

**4️⃣ Atur database**

Buat database bernama `absensi`, lalu sesuaikan `.env`:

```env
APP_NAME="Absensi Kampus"

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=absensi
DB_USERNAME=root
DB_PASSWORD=
```

**5️⃣ Migrasi, seeder & storage link**

```bash
php artisan migrate
php artisan db:seed --class=DemoUsersSeeder
php artisan storage:link
```

**6️⃣ Jalankan aplikasi**

```bash
npm run dev
php artisan serve
```

Buka **http://127.0.0.1:8000** dan aplikasi siap dipakai 🎉

<br />

## 🔑 Akun Demo

| Role | Halaman Login | Email | Password |
|:--|:--|:--|:--|
| 🛡️ Admin | `/admin/login` | `admin@kampus.ac.id` | `admin12345` |
| 👨‍🏫 Dosen | `/dosen/login` | `dosen@kampus.ac.id` | `dosen12345` |
| 👨‍🎓 Mahasiswa | `/mahasiswa/login` | `mahasiswa@kampus.ac.id` | `mahasiswa12345` |

<br />

## 🧭 Cara Menggunakan

<details open>
<summary><b>🛡️ Admin: menyiapkan data</b></summary>
<br />

1. Login di **`/admin/login`**.
2. Isi data master secara berurutan: **Fakultas → Prodi → Dosen → Mahasiswa → Mata Kuliah → Jadwal**.
3. Buka **Pengaturan QR**, tentukan titik lokasi kampus (latitude & longitude) beserta **radius** absen dalam meter.
4. Pantau sesi di menu **Absensi** dan rekap di menu **Laporan**, lalu klik **Cetak**.

</details>

<details>
<summary><b>👨‍🏫 Dosen: membuka sesi absensi</b></summary>
<br />

1. Login di **`/dosen/login`**.
2. Buka menu **Absensi** dan buat sesi baru untuk mata kuliah yang sedang diajar.
3. Tampilkan **QR Code** di layar atau proyektor kelas.
4. Klik **Refresh Token** untuk mengganti QR agar tidak bisa difoto dan dibagikan.
5. Setelah selesai, **tutup sesi**.
6. Gunakan **Absensi Manual** atau **Koreksi** untuk mahasiswa yang tidak bisa scan.
7. Periksa pengajuan di menu **Izin**, lalu **setujui** atau **tolak**.

</details>

<details>
<summary><b>👨‍🎓 Mahasiswa: absen dengan QR</b></summary>
<br />

1. Login di **`/mahasiswa/login`** dari HP.
2. Buka menu **Absensi** dan izinkan akses **kamera** serta **lokasi**.
3. Arahkan kamera ke QR Code dosen. Kehadiran tercatat otomatis jika berada dalam radius kampus.
4. Pantau kehadiran di menu **Riwayat** dan **Statistik**.
5. Ajukan **izin/sakit** di menu **Izin**. Pengajuan dapat dibatalkan selama belum diproses.
6. Unduh rekap kehadiran lewat **Cetak Laporan**.

</details>

<br />

## 📁 Struktur Folder

```
absensi/
├── api/index.php                  # Entry point Vercel
├── app/
│   ├── Http/Controllers/
│   │   ├── Admin/                 # 10 modul admin
│   │   ├── Dosen/                 # Absensi, izin, laporan
│   │   ├── Mahasiswa/             # Scan QR, riwayat, izin
│   │   ├── AuthController.php     # Login multi-role
│   │   └── ProfileController.php  # Profil & foto
│   └── Models/                    # Mahasiswa, Dosen, SesiAbsensi, Absensi, dll.
├── database/
│   ├── migrations/                # Struktur tabel
│   └── seeders/DemoUsersSeeder.php
├── resources/views/               # Blade: admin, dosen, mahasiswa
├── routes/web.php                 # Route per role
└── vercel.json                    # Konfigurasi Vercel
```

<br />

## ☁️ Deploy ke Vercel

Repo ini sudah dilengkapi `vercel.json` dan `api/index.php` untuk runtime **vercel-php**.

1. Import repository ke [Vercel](https://vercel.com).
2. Tambahkan Environment Variables:

   | Variabel | Nilai |
   |:--|:--|
   | `APP_KEY` | hasil `php artisan key:generate --show` |
   | `APP_URL` | URL project di Vercel |
   | `APP_DEBUG` | `false` |
   | `DB_*` | kredensial database MySQL online |

3. Klik **Deploy** 🚀

<br />

## 🩺 Pemecahan Masalah

<details>
<summary><b>📷 Kamera tidak terbuka saat scan QR</b></summary>
<br />

Browser hanya mengizinkan kamera dan GPS di **HTTPS** atau `localhost`. Akses lewat IP lokal (`http://192.168.x.x:8000`) akan diblokir. Gunakan HTTPS, misalnya lewat Vercel atau tunnel seperti ngrok.
</details>

<details>
<summary><b>📍 Absen ditolak karena "di luar radius"</b></summary>
<br />

Periksa titik lokasi dan **radius** di menu **Pengaturan QR** (admin). Pastikan GPS HP aktif dan akurasinya baik.
</details>

<details>
<summary><b>🔐 Tidak bisa login dengan akun demo</b></summary>
<br />

```bash
php artisan db:seed --class=DemoUsersSeeder
```
</details>

<details>
<summary><b>🖼️ Foto profil tidak muncul</b></summary>
<br />

```bash
php artisan storage:link
```
</details>

<details>
<summary><b>🗄️ "Unknown database" / perubahan .env tidak berpengaruh</b></summary>
<br />

Pastikan nama database sama dengan `DB_DATABASE`, lalu bersihkan cache:

```bash
php artisan optimize:clear
```
</details>

<br />

## 🛠️ Teknologi

<p align="center">
  <img src="https://skillicons.dev/icons?i=laravel,php,mysql,bootstrap,js,vite,vercel&theme=dark" alt="Tech stack" />
</p>

| Bagian | Teknologi |
|:--|:--|
| Backend | Laravel 10, PHP 8.1+ |
| Database | MySQL |
| Tampilan | Blade, Bootstrap 5, Bootstrap Icons |
| QR Code | qrcode.js (generate), jsQR (scan kamera) |
| Lainnya | SweetAlert2, Cropper.js, Vite |
| Deploy | Vercel (vercel-php) |

<br />

## 🗺️ Rencana Pengembangan

- [ ] Export laporan ke Excel
- [ ] Notifikasi via email / WhatsApp
- [ ] Mode gelap

<br />

## 👤 Pembuat

<table align="center">
  <tr>
    <td align="center">
      <a href="https://github.com/fkhri96">
        <img src="https://github.com/fkhri96.png" width="100" style="border-radius:50%" alt="fkhri96" /><br />
        <b>Alhady Fakhri Algayansyah</b>
      </a><br />
      <sub>Laravel &amp; PHP Enthusiast • Web Developer</sub><br /><br />
      <a href="https://github.com/fkhri96"><img src="https://img.shields.io/badge/GitHub-fkhri96-181717?style=flat-square&logo=github" alt="GitHub" /></a>
    </td>
  </tr>
</table>

<br />

## 📄 Lisensi

Dirilis di bawah lisensi [MIT](https://opensource.org/licenses/MIT).

<p align="center">
  <sub>Jika project ini bermanfaat, jangan lupa beri ⭐ di repository ini!</sub>
</p>

<p align="center">
  <img src="https://capsule-render.vercel.app/api?type=waving&color=0:06b6d4,50:0e7490,100:0f2027&height=110&section=footer" alt="footer" width="100%" />
</p>