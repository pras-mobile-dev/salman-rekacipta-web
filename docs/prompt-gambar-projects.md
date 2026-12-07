# Prompt Gambar untuk Halaman Projects

**Tujuan:** menghasilkan 6 foto yang dipakai di `/projects/` (slot `ae-project__media`)
dan hero, supaya halaman tidak lagi berisi placeholder abu-abu.

**Cara pakai:** copy salah satu blok di bawah ke AI pembuat gambar
(Midjourney / DALL·E / Firefly / Ideogram), lalu kirim hasilnya ke saya untuk
dipasang. Simpan hasil dengan nama file yang tertera di tiap blok.

---

## Aturan wajib — jangan dilanggar

Ini bukan selera, ini syarat dari brief proyek:

| # | Aturan | Alasan |
|---|---|---|
| 1 | **Tanpa logo perusahaan mana pun** | Aset brand pihak lain tidak boleh dipakai (§3 brief) |
| 2 | **Tanpa nama perusahaan yang terbaca** | Menyebut klien berisiko NDA |
| 3 | **Tanpa wajah orang yang jelas** | Masalah privasi & rilis model |
| 4 | **Tanpa teks yang terbaca** | Teks AI selalu salah eja dan terlihat murahan |
| 5 | **Tanpa bendera negara tertentu** | Menghindari klaim lokasi yang belum dikonfirmasi |
| 6 | **Orientasi landscape 4:3 atau 16:9** | Slot `ae-project__media` berbentuk landscape |

---

## Palet & mood

Situs ini memakai navy gelap + aksen amber, sudut tajam, tanpa gradien ramai.
Foto harus terasa **teknikal, presisi, industri** — bukan dramatis atau sinematik.

| Elemen | Nilai |
|---|---|
| Warna dominan | Navy gelap `#0A1A2F`, abu baja `#1E293B`, netral `#64748B` |
| Aksen (boleh sedikit) | Amber `#F59E0B`, hijau industri |
| Yang dihindari | Warna neon, HDR berlebihan, flare lensa, tone oranye-teal ala film |
| Waktu | Blue hour / sore / malam berbintang — bukan siang terik |
| Gaya | Dokumenter industri, tajam, sedikit butiran halus |

---

## 6 Gambar yang dibutuhkan

Blok berikut sudah lengkap: subjek, komposisi, dan nama file.

### 1. `project-01-feasibility.jpg` — Kilang gas onshore, aerial

```
Aerial photograph of a large onshore natural gas processing plant at blue hour,
taken from a drone at 45 degrees. Long rows of pressure vessels, pipe racks and
a flare tower recede into the distance. Warm industrial lighting glows against a
deep navy sky. No logos, no brand signage, no readable text, no people.
Photorealistic, sharp, documentary style, cool navy and steel grey palette with
small warm accent lights. Landscape 16:9.
```

### 2. `project-02-feed.jpg` — Piping rack close-up

```
Close-up industrial photograph of a refinery piping rack, showing insulated
pipework, flanges and valves in tight repetition receding toward a vanishing
point. Steel grey and navy tones, overcast diffuse light. Technical and precise
rather than dramatic. No logos, no signage, no readable text, no people.
Photorealistic, high detail. Landscape 4:3.
```

### 3. `project-03-detailed-engineering.jpg` — Pressure vessel / column

```
Photograph of a tall distillation column and pressure vessels in a petrochemical
plant, seen from ground level looking up, against a soft dusk sky. Symmetrical
composition. Muted navy, slate and steel colours. No logos, no brand marks, no
readable text, no people. Photorealistic, documentary industrial style.
Landscape 4:3.
```

### 4. `project-04-offshore.jpg` — Platform lepas pantai

```
Offshore oil and gas production platform seen from a distance at dusk, calm sea,
horizon line low in frame. The structure reads as a dark silhouette with small
warm lights. No logos, no flags, no readable text, no people. Photorealistic,
restrained colour, navy and grey with minimal warm accents. Landscape 16:9.
```

### 5. `project-05-residential.jpg` — Perumahan cluster (Residential Complex)

```
Architectural photograph of a modern low-rise residential housing cluster in
Indonesia — clean geometric facades, tropical landscaping, paved access road,
no people. Late afternoon soft light. Realistic architectural render quality,
NOT cartoon, NOT glossy CGI. Muted materials: concrete, glass, dark metal roofs.
No logos, no readable street signs or text. Landscape 16:9.
```

### 6. `project-06-jetty.jpg` — Jetty / marine terminal

```
Photograph of an industrial marine jetty with loading arms extending over calm
water toward a moored vessel at blue hour. Viewed from shore, wide composition.
Muted navy, steel and grey palette. No logos, no flag, no ship name, no readable
text. Photorealistic, documentary style. Landscape 16:9.
```

---

## Setelah selesai

Kirim file-nya ke saya (boleh zip), sebutkan mana yang untuk proyek mana.
Saya akan:

1. Potong padding kalau ada
2. Kompres ke ukuran web (target < 300 KB per gambar)
3. Isi ke slot `ae-project__media` di `projects-grid.php`
4. Rebuild halaman dan verifikasi tampilannya

---

## Catatan penting

**Gambar ini ilustrasi, bukan dokumentasi.** Karena itu nanti di halaman
Projects perlu keterangan jujur — misalnya *"Ilustrasi: fasilitas tipe ini"* —
supaya tidak terkesan foto proyek asli. Kalau Pak Abdul nanti punya foto asli,
gambar-gambar ini gampang diganti.

**Kenapa tidak pakai foto dari PDF saja?** Foto di PDF memang ada, tapi
sebagian besar berupa scan dokumen bertanda tangan yang menyebut nama klien
(Three60 Energy, Singgar Mulia, Jadestone, IMEC, Phoenix Manpower). Itu berisiko
NDA dan secara tampilan terlihat seperti arsip, bukan portofolio.
