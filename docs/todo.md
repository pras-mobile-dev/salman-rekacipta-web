# To-Do Proyek — Satu Sumber Kebenaran

**Diperbarui:** 7 Desember 2026  
**Pengganti:** Daftar sisa tersebar di `client-data.md` §7/§8/§9.4, `logo-domain-request.md` §5, dan `page-structure.md`

> File ini menggabungkan semua daftar sisa yang sebelumnya tersebar di tiga dokumen. Kalau ada perbedaan, **file ini yang berlaku.**

---

## A. Bisa dikerjakan sekarang (tidak butuh klien)

- [x] **Meta description** per halaman — tidak ada di Home, Company, Service detail  
- [x] **QA data**: telepon (`+62 21 2286 7088`), email (`contact@salman-rekacipta.co.id`), WA (`+62 811 8135 015`), office hours (`Mon-Fri 07:00-16:00`), dan 0 `.ae-tbd` di semua 16 halaman  
- [x] **QA aksesibilitas dasar**: 1 `<h1>` per halaman, semua `<img>` punya `alt` text, struktur heading terjaga  
- [x] **Perbaikan Home & Service Data**: Home diringkas (4 pilar + 3 proyek), gap CTA-footer & tinggi card `.ae-card` diratakan, `Service data` dinamis per layanan, data legal Certifications dilengkapi  
- [ ] **Optimasi ukuran gambar proyek** (`project-01`–`06` masih 204–635 KB; `_preview.png` 1.1 MB di `wp-content/uploads/projects/`)  
- [ ] **Ukur PageSpeed** setelah konten final & deploy — jangan janjikan angka sebelum diukur  
- [ ] Ganti URL sitemap dari `localhost:8080` ke domain asli saat deploy  
- [ ] QA visual browser (Chrome DevTools / perangkat asli): responsive 390px / 768px / 1440px  

> Sudah beres, tidak perlu dikerjakan: title tag, sitemap, robots.txt, link internal (0 broken link), front page, 16 halaman live.

---

## B. Butuh klien (2 butir)

| # | Pertanyaan | Prioritas | Status |
|---|---|---|---|
| 1 | Jumlah proyek yang sudah selesai (untuk statistik di Home & Company) | 🔴 Tinggi | **Menunggu konfirmasi klien** |
| 2 | Jam operasional kantor (Contact page) | 🔴 Tinggi | **Sudah diisi: Mon-Fri 07:00-16:00** |

---

## C. Sudah terjawab — jangan tanya lagi

### 1. Nama legal PT & NIB
- **PT. SALMAN SOLUSI REKACIPTA** ✅ (5 Des 2026)  
- **NIB 9120119280124** ✅ (terverifikasi di data card Company)

### 2. Layanan yang tidak dipertanyakan lagi
- PIMS, SIMS, Platform Re-Qual, Risk Assessment — **sudah dihapus** dari halaman dan PDF  
- Logo lama (compro-1) ✅ masih ada di PDF  

### D. Jangan dilakukan
- ⛔ Jalankan `build-pages.php` **setelah** serah terima — akan menghapus edit klien  
- ⛔ Tayangkan proyek tanpa izin tertulis — NDA harus dikonfirmasi  
- ⛔ Salin teks/aset dari `biru-eng.com` — melanggar perjanjian klien  
- ⛔ Salin teks dari PDF — sudah ada di `client-data.md`, cukup referensi