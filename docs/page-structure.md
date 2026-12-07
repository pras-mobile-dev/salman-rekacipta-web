# Struktur Halaman — Kondisi Terkini

**Diperbarui:** 1 Desember 2026

## 16 halaman

```
/                                       Home
├── /company/                           Company profile
│   ├── /company/vision-mission/        Vision & Mission
│   └── /company/certifications/        Certifications & registration
├── /services/                          Services index (9 kartu)
│   ├── /services/feasibility-study/
│   ├── /services/pre-feed/
│   ├── /services/front-end-engineering-design/
│   ├── /services/detailed-engineering/
│   ├── /services/operation-support/
│   ├── /services/speciality-study/
│   ├── /services/field-engineering/
│   ├── /services/commissioning/
│   └── /services/oil-gas-expertise/
├── /projects/                          Projects
└── /contact/                           Contact + map
```

Semua URL terverifikasi mengembalikan **HTTP 200**.

## Perubahan dari rencana awal

Rencana di brief §6 punya 9 layanan termasuk PIMS, SIMS, Platform
Re-Qualification dan Risk Assessment. **Keempatnya dihapus** pada 1 Des 2026
karena tidak ada satu pun yang disebut di company profile klien.

Penggantinya diambil dari bagian "Our Expertise" di PDF klien:
Operation Support, Speciality Study, Field Engineering Support,
Pre-Commissioning & Commissioning Support.

Jumlah tetap 9, jadi struktur 15+1 halaman tidak berubah.

## Cara halaman dibangun

Semua halaman dibangun dari **block pattern** oleh satu script:

```
wp-content/themes/salman-engineering/tools/build-pages.php
```

Jalankan ulang kapan saja:

```bash
cd docker
docker compose run --rm wpcli wp eval-file /var/www/html/wp-content/themes/salman-engineering/tools/build-pages.php
```

Script ini **idempotent** — dijalankan berulang tidak membuat duplikat.
Sudah diuji dengan menjalankan dua kali berturut-turut.

> ⚠️ **Peringatan:** script ini **menimpa** konten halaman. Kalau klien sudah
> mengedit teks lewat WordPress, editannya akan hilang saat script dijalankan.
> Setelah serah terima, jangan jalankan lagi kecuali memang mau reset.

## Placeholder yang tersisa

Enam penanda `.ae-tbd` masih ada — semuanya **fakta yang belum diketahui**,
bukan placeholder instruksional:

| Lokasi | Field |
|---|---|
| Home, Company | Jumlah proyek yang sudah diselesaikan |
| Home, Company | Nama legal PT |
| Semua halaman service | Typical duration |
| Contact | Office hours |

Ini disengaja. Mengisinya berarti mengarang fakta tentang perusahaan klien.

## Yang belum ada

- **Logo** — klien akan membuat sendiri (dikerjakan pemilik proyek)
- **Foto proyek** — menunggu aset dari klien
- **Google Maps embed** — menunggu alamat dikonfirmasi
- **Daftar proyek** — menunggu izin NDA dari klien
