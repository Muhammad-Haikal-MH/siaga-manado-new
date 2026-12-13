# API SiagaManado untuk Flutter

Route API berada di `routes/api.php` dan otomatis memakai prefix `/api`. Respons memakai JSON. Flutter menggunakan akun **masyarakat** yang sama dengan website; data laporan, catatan petugas, berita, mitigasi, feedback, dan foto profil tersimpan pada database yang sama.

Saat menguji Flutter di emulator atau ponsel, gunakan alamat server Laravel yang dapat dijangkau perangkat tersebut. `localhost` pada perangkat menunjuk ke perangkat itu sendiri. Jalankan Laravel pada antarmuka yang dapat diakses jaringan sesuai kebutuhan lingkungan pengujian.

## Autentikasi

| Metode | Endpoint | Fungsi |
| --- | --- | --- |
| POST | `/api/register` | Daftar akun masyarakat dan terima token |
| POST | `/api/login` | Masuk dan terima token |
| POST | `/api/logout` | Cabut token perangkat saat ini |
| GET | `/api/me` | Data akun yang sedang masuk |
| POST | `/api/me` | Ubah nama, telepon, dan foto profil |

Kirim JSON untuk login:

```json
{
  "email": "warga@siagamanado.id",
  "password": "password",
  "device_name": "Flutter Android"
}
```

Respons login berisi `token` dan `token_type: "Bearer"`. Simpan token secara aman di perangkat. Untuk endpoint yang memerlukan login, kirim header `Authorization: Bearer <token>` dan `Accept: application/json`. Token berlaku 30 hari atau sampai pengguna logout. Akun admin dan petugas tidak dapat masuk melalui endpoint login warga.

Registrasi menerima `name`, `email`, `password`, `password_confirmation`, `device_name`, dan `phone` (opsional). Peran akun selalu ditetapkan sebagai masyarakat.

## Konten publik

| Metode | Endpoint | Fungsi |
| --- | --- | --- |
| GET | `/api/jenis-bencana` | Pilihan jenis bencana untuk formulir |
| GET | `/api/berita` | Berita terbit, urutan terbaru; filter opsional `q` dan `kategori` |
| GET | `/api/berita/{slug}` | Detail berita terbit |
| GET | `/api/mitigasi` | Mitigasi terbit, urutan terbaru |
| GET | `/api/mitigasi/{slug}` | Detail mitigasi terbit |

Daftar dan detail dikembalikan pada properti `data`. Draft tidak ditampilkan.

## Fitur warga dengan token

| Metode | Endpoint | Fungsi |
| --- | --- | --- |
| GET | `/api/laporan` | Riwayat laporan milik akun |
| POST | `/api/laporan` | Kirim laporan baru |
| GET | `/api/laporan/{id}` | Detail laporan milik akun, termasuk `status`, `operatorNote`, dan `mediaList` |
| POST | `/api/feedback` | Kirim pesan feedback |

Kirim laporan sebagai `multipart/form-data` dengan field `phone`, `disaster_type`, `incident_date` (`YYYY-MM-DD`), `incident_time` (`HH:mm`), `location`, `latitude`, `longitude`, `description`, dan satu atau lebih file `photos[]`. Maksimal 10 foto, 5 MB per foto, total 30 MB. Foto dengan isi yang sama dalam satu laporan ditolak. ID laporan dalam respons, misalnya `RPT-000001`, dipakai untuk endpoint detail.

Kirim feedback sebagai JSON dengan field `message`. Untuk mengganti foto profil, kirim `POST /api/me` sebagai `multipart/form-data` dengan field `name`, `phone`, dan file `avatar` (opsional, maksimal 2 MB). Gunakan metode POST untuk unggah multipart karena PHP memproses file dari request POST.

Status sukses pendaftaran, laporan, dan feedback adalah `201`; validasi gagal `422`; token tidak valid `401`; akses peran salah `403`; data milik pengguna lain atau slug tak ditemukan `404`.
