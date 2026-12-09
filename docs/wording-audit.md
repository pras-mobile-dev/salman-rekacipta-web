# Audit Wording & Typo Website

**Tanggal:** 9 Desember 2026
**Cakupan:** Seluruh halaman publik di `dist/` beserta sumber pattern/builder di `wp-content/themes/salman-engineering/`.

---

## 1. Typo, Escape Rusak & Teks Internal (Prioritas Perbaikan)

| # | Masalah | Teks Saat Ini | Usulan Perbaikan | Referensi File (`dist/` & Source) |
|---|---|---|---|---|
| 1 | Escape Unicode `\u2019` rusak | `maintenance teamu2019s guideline` | `maintenance team's guideline` | [dist/services/operation-support/index.html#L250](file:///Users/mac/Work/Personal/abdul-rahman-web/dist/services/operation-support/index.html#L250)<br>[build-pages.php#L349](file:///Users/mac/Work/Personal/abdul-rahman-web/wp-content/themes/salman-engineering/tools/build-pages.php#L349) |
| 2 | Catatan internal developer/klien bocor ke halaman publik | `Only items confirmed by the client are listed — nothing here is claimed on the company’s behalf.` | Hapus kalimat kedua; cukup `Statutory registration and industry documents held by the company.` | [dist/company/certifications/index.html#L241](file:///Users/mac/Work/Personal/abdul-rahman-web/dist/company/certifications/index.html#L241)<br>[certifications-list.php#L25](file:///Users/mac/Work/Personal/abdul-rahman-web/wp-content/themes/salman-engineering/patterns/certifications-list.php#L25) |
| 3 | Singkatan tidak baku & judul campur bahasa Indonesia di halaman Inggris | `SK KemHumHAM`, `Akta Pendirian Perusahaan`, `Surat Izin Usaha (SIUP)`, `Izin Lokasi` | Seragamkan ke bahasa Inggris atau pakai singkatan baku `Kemenkumham` / `Ministry of Law & Human Rights Decree` | [dist/company/certifications/index.html#L280](file:///Users/mac/Work/Personal/abdul-rahman-web/dist/company/certifications/index.html#L280)<br>[certifications-list.php#L35](file:///Users/mac/Work/Personal/abdul-rahman-web/wp-content/themes/salman-engineering/patterns/certifications-list.php#L35) |
| 4 | Grammar kurang tepat pada label statistik | `Years engineer experience` | `Years of engineering experience` | [dist/index.html#L252](file:///Users/mac/Work/Personal/abdul-rahman-web/dist/index.html#L252)<br>[dist/company/index.html#L361](file:///Users/mac/Work/Personal/abdul-rahman-web/dist/company/index.html#L361)<br>[trust-bar.php#L30](file:///Users/mac/Work/Personal/abdul-rahman-web/wp-content/themes/salman-engineering/patterns/trust-bar.php#L30) |
| 5 | Istilah teknis kurang lazim | `Red-Marked Up Drawings` | `Red-Line Mark-Up Drawings` | [dist/services/operation-support/index.html#L330](file:///Users/mac/Work/Personal/abdul-rahman-web/dist/services/operation-support/index.html#L330)<br>[build-pages.php#L358](file:///Users/mac/Work/Personal/abdul-rahman-web/wp-content/themes/salman-engineering/tools/build-pages.php#L358) |

---

## 2. Wording / Klaim yang Perlu Konfirmasi Klien

| # | Bagian | Teks Saat Ini | Catatan | Referensi |
|---|---|---|---|---|
| 1 | Jumlah proyek pada statistik & CTA | `28 Profiled engagements` / `View full 28-project track record` | Angka `28` berasal dari jumlah proyek di PDF, bukan konfirmasi total proyek selesai ([todo.md#L29](file:///Users/mac/Work/Personal/abdul-rahman-web/docs/todo.md#L29)) | [trust-bar.php#L33](file:///Users/mac/Work/Personal/abdul-rahman-web/wp-content/themes/salman-engineering/patterns/trust-bar.php#L33)<br>[dist/index.html](file:///Users/mac/Work/Personal/abdul-rahman-web/dist/index.html) |
| 2 | Sektor `Residential Complex` | `Oil & Gas · Petrochemical · Industrial Plant · Residential Complex` | Tercantum di PDF ([client-data.md#L32](file:///Users/mac/Work/Personal/abdul-rahman-web/docs/client-data.md#L32)), namun terdengar janggal untuk profil oil & gas | [home-hero.php#L23](file:///Users/mac/Work/Personal/abdul-rahman-web/wp-content/themes/salman-engineering/patterns/home-hero.php#L23) |
| 3 | Terjemahan literal di Company Profile | `We have operated as one family since 2019.` | Terasa informal; halaman Home sudah memakai `Working together as one team since 2019` | [dist/company/index.html#L247](file:///Users/mac/Work/Personal/abdul-rahman-web/dist/company/index.html#L247)<br>[about-vision.php#L31](file:///Users/mac/Work/Personal/abdul-rahman-web/wp-content/themes/salman-engineering/patterns/about-vision.php#L31) |
| 4 | Label `Rev 01` & ejaan UK/US | `Rev 01`; campur `recognised`/`optimisation` (UK) vs `specialized` (US) | Putuskan apakah `Rev 01` dipertahankan sebagai gaya datasheet dan seragamkan ejaan UK atau US | [dist/company/index.html](file:///Users/mac/Work/Personal/abdul-rahman-web/dist/company/index.html)<br>[dist/services/](file:///Users/mac/Work/Personal/abdul-rahman-web/dist/services) |

---

## 3. Belum Diaudit Mendalam
- Seluruh 28 baris tabel proyek di [dist/projects/index.html](file:///Users/mac/Work/Personal/abdul-rahman-web/dist/projects/index.html).
- Seluruh detail sub-card `Scope 01–06` pada 9 halaman di [dist/services/](file:///Users/mac/Work/Personal/abdul-rahman-web/dist/services).
