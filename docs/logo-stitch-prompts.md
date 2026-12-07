# Prompt Stitch — Logo Baru PT. SALMAN SOLUSI REKACIPTA

**Keputusan:** bikin logo **baru dari nol** (bukan redraw logo lama).
**Bentuk:** 3 opsi arah untuk dibandingkan.
**Warna:** navy `#0A1A2F` + putih — selaras dengan design system website.

**Acuan:** `design-tokens.md` (token warna) + `client-data.md` §9 (brand asli).

---

## ⚠️ Baca dulu — 4 hal

### 1. Kenapa navy + putih itu keputusan yang tepat
Website sudah dibangun dengan navy/amber di 15 halaman. Logo yang memakai navy
**langsung nyambung tanpa mengubah apa pun di situs**. Brand lama (teal + hijau)
tidak dipakai lagi di logo — tapi tetap ada di dokumen lama, jadi
**jangan klaim logo baru "menggantikan" identitas resmi** sampai klien setuju.

### 2. Stitch menghasilkan GAMBAR, bukan vektor
Output Stitch = PNG. **Untuk web, logo wajib di-trace jadi SVG** — kalau tidak,
akan pecah saat diperbesar. Ini langkah terpisah, lihat §5.

### 3. Ekspektasi realistis
Stitch itu alat desain UI, bukan alat branding. Untuk **bentuk geometris
sederhana** hasilnya biasanya cukup baik. Untuk **tipografi presisi** (letterform
custom), hasilnya hampir selalu perlu dirapikan manual. Anggap Stitch sebagai
**alat eksplorasi arah** — finishing tetap manual.

### 4. Teks di dalam gambar AI sering salah ejaan
Stitch/AI image generator **sering salah menulis huruf** — "SALMAN" bisa jadi
"SALMAN" dengan huruf aneh, atau "S" yang bentuknya tidak konsisten. **Jangan
pakai teks hasil generator apa adanya.** Pakai hasil Stitch untuk **bentuk
mark**, lalu **pasang tipografi asli** (Manrope) secara manual di Inkscape/
Illustrator. Ini praktik standar.

---

## 1. Prompt Utama — 3 opsi arah sekaligus

> Salin seluruh blok ini ke Stitch. Hasilnya 3 konsep untuk dibandingkan.

```
Design 3 different corporate logo concepts for an Indonesian oil & gas
engineering consultancy. Present all 3 clearly separated, each labelled.

COMPANY
Name: PT. SALMAN SOLUSI REKACIPTA
Short name: SALMAN
What they do: feasibility studies, front-end engineering design (FEED), and
detailed engineering for onshore and offshore oil & gas facilities.
Clients: national oil companies, EPC contractors, plant operators.
Tone: technically precise, credible, established, corporate.
This is NOT a startup. NOT playful. NOT consumer-facing.

--- CONCEPT 1 — Geometric "S" monogram ---
A bold letter "S" constructed entirely from straight lines and 45-degree angles.
It should look ENGINEERED, like folded metal or pipework — not hand-drawn and
not a normal typeface letter. Contained inside a square with sharp 4px corners.
Solid navy #0A1A2F square, white "S" inside. Heavy weight, high contrast.
Must stay legible at 32x32 pixels.

--- CONCEPT 2 — Abstract engineered mark ---
No letterform. A geometric symbol suggesting flow, connection, or structural
integrity — built from straight lines at 90 and 45 degrees. Could evoke
pipeline routing, process flow, or load paths in a structure.
Minimal, balanced, symmetrical or near-symmetrical. Navy #0A1A2F only.
Must be simple enough to read clearly at 32x32 pixels.

--- CONCEPT 3 — Wordmark-led, no symbol ---
Pure typography. "SALMAN" set in a bold geometric sans-serif, uppercase, tight
letter spacing (about -0.02em). Below it a thin horizontal rule, then
"ENGINEERING & CONSULTING" in a small uppercase sans-serif with wide letter
spacing (about +0.12em). Navy #0A1A2F text on light background.
Relies entirely on typographic craft and spacing.

--- CONSTRAINTS FOR ALL THREE ---
Colour: deep navy #0A1A2F and pure white #FFFFFF ONLY.
Do NOT use teal, cyan, green, amber, or any other colour.
Do NOT use gradients, bevels, glows, or drop shadows. Flat vector only.
Shape language: sharp, precise. 4px corner radius. NOT circles. NOT pills.
Style: flat, minimal, geometric, industrial, Swiss design sensibility.
Generous negative space. No photorealism. No 3D. No mockup scenes.

--- AVOID ---
Oil derricks. Oil drops. Flames. Globes. Gears. Handshakes. Puzzle pieces.
Lightning bolts. Thin hairline strokes. Serif fonts. Script fonts.
Decorative flourishes. Anything clip-art-like.

--- PRESENTATION ---
Show each concept on a plain #F8F9FF background, centred, with generous margin.
For each concept show two versions: (a) the mark with the "SALMAN" wordmark
beside it, and (b) the mark alone. Keep all type clean and correctly spelled.
```

---

## 2. Prompt lanjutan — perbaiki pemenang

Setelah pilih 1 konsep favorit, **jangan langsung pakai**. Jalankan prompt ini
untuk merapikannya:

```
Refine this logo concept. Keep the same overall shape and idea, but:

- Simplify it — remove any unnecessary detail
- Make all line weights consistent and deliberate
- Correct the geometry so angles are exactly 90 or 45 degrees
- Ensure the form is optically balanced and centred
- Make sure it is still clearly legible at 32x32 pixels
- Keep colours strictly navy #0A1A2F and white only
- Remove any gradient, shadow, or effect
- Fix any spelling in the text

Show the refined mark alone, large and centred, on a plain light background.
Then show it again small, at 32px, to prove it still reads clearly.
```

---

## 3. Prompt uji — apakah benar-benar bekerja di website?

**Jangan lewatkan langkah ini.** Logo yang bagus di kanvas belum tentu bagus di
header navy. Prompt ini menaruhnya di konteks nyata:

```
Create a website header bar for an oil & gas engineering company.

A solid deep navy #0A1A2F horizontal bar, 80px tall, full width edge to edge.
No shadow. No gradient.

LEFT: the logo — the white geometric mark followed by the wordmark "SALMAN"
in bold white uppercase geometric sans-serif with tight letter spacing.

RIGHT: horizontal navigation in white sans-serif, 14px, regular weight:
Home  |  Company  |  Services  |  Projects  |  Contact

FAR RIGHT: one rectangular button, sharp 4px corners, filled amber #F59E0B,
label "Get in touch" in dark navy text. This is the ONLY amber element.

Style: flat, corporate, technical, generous horizontal padding, 1px hairline
bottom border in #E2E8F0. No shadows anywhere.

Also show the identical header on a white background variant.
```

**Yang dinilai:**
- Mark terbaca jelas di atas navy?
- Proporsinya pas terhadap navigasi?
- Amber tetap jadi satu-satunya aksen menonjol?
- Masih jelas saat kecil?

---

## 4. Varian prompt untuk kebutuhan lain

### 4a. Favicon
```
A single app icon: a geometric white mark centred in a square with sharp 4px
corners filled with deep navy #0A1A2F. Bold, heavy, minimal. Flat vector,
no gradient, no shadow. Must be crisp and legible at 32x32 pixels.
Centred with even margin on all sides. Plain light background around the icon.
```

### 4b. Satu warna (dokumen, stempel, fax)
```
A single-colour version of this logo mark: solid black on white only.
Flat vector, no gradient, no shadow. Also provide the reversed version:
solid white on black.
```

### 4c. Lockup vertikal (kop surat, company profile)
```
A stacked logo lockup, centred: the geometric mark on top, then "SALMAN" in
bold uppercase geometric sans-serif below, then a thin amber #F59E0B hairline
rule, then "ENGINEERING & CONSULTING" in small uppercase widely-tracked
navy text at the bottom. Colours: navy #0A1A2F, white, one amber accent rule.
Flat vector, no gradient, no shadow, generous vertical spacing.
```

---

## 5. ⚠️ Setelah dapat hasil dari Stitch — langkah wajib

**Hasil Stitch BUKAN file siap pakai.** Urutan yang benar:

| # | Langkah | Kenapa |
|---|---|---|
| 1 | Pilih 1 kandidat terbaik | Stitch menghasilkan beberapa opsi |
| 2 | **Gambar ulang mark-nya jadi SVG** | Hasil AI biasanya bergerigi; web butuh vektor |
| 3 | **Pasang tipografi asli** (Manrope) manual | Teks hasil AI sering salah ejaan/bentuk |
| 4 | Rapikan grid, ketebalan garis, alignment | Hasil auto-trace biasanya masih kotor |
| 5 | Ekspor set lengkap | Lihat tabel di bawah |
| 6 | Uji di header navy + favicon 32px | Konteks nyata |
| 7 | **Kirim ke klien untuk approval** | Sebelum dipasang ke 15 halaman |

**Alat:** Inkscape (gratis, "Trace Bitmap"), Illustrator ("Image Trace"), atau
vectorizer.ai. Untuk bentuk geometris sederhana, **menggambar ulang manual di
Inkscape justru lebih rapi** daripada auto-trace — dan hasilnya jauh lebih bersih
untuk dipakai di web.

### Set file yang harus dihasilkan
| File | Format | Untuk |
|---|---|---|
| `logo-primary.svg` | SVG | Header website |
| `logo-reversed.svg` | SVG | Footer / band navy |
| `logo-icon.svg` | SVG | Favicon, ikon aplikasi |
| `logo-mono-black.svg` | SVG | Dokumen, stempel |
| `logo-primary.png` | PNG @2x transparan | Email signature, sosial media |
| `favicon.ico` / `favicon.png` | 32×32, 180×180 | Browser, iOS home screen |
| `logo-lockup-vertical.svg` | SVG | Kop surat, company profile |

### Ukuran minimum
- **Header web:** tinggi 40px (mark 32px)
- **Favicon:** 32×32 — **mark harus tetap terbaca di ukuran ini**
- **Cetak:** min. 15mm lebar

---

## 6. Checklist sebelum kirim ke klien

- [ ] Terbaca jelas di latar navy **dan** putih
- [ ] Mark masih jelas di ukuran 32px
- [ ] Tidak ada gradien, shadow, atau efek 3D
- [ ] Sudut tajam (4px), bukan bulat penuh
- [ ] Huruf pada wordmark **sudah benar ejaannya** (cek manual!)
- [ ] Hanya navy + putih (tanpa teal/hijau sisa brand lama)
- [ ] Sudah jadi **vektor (SVG)**, bukan hanya PNG
- [ ] Ada versi reversed (footer navy)
- [ ] Ada versi satu warna (dokumen)
- [ ] **Klien sudah approve**

---

## 7. Yang perlu dikonfirmasi ke klien

1. **Ini menggantikan logo lama, atau hanya untuk website?**
   Logo lama masih dipakai di company profile & dokumen. Kalau logo baru
   berbeda jauh, dokumen lama jadi tidak konsisten. **Klien harus tahu ini.**
2. **File vektor logo lama masih ada?** (kalau ada, jadi referensi arah)
3. **Klien mau lihat 3 opsi ini dulu, atau langsung pilih?**

> **Catatan biaya:** pembuatan logo & brand identity **di luar scope** proyek
> (`02-plan-proyek.md` butir 9). Desain baru dari nol ≈ **8–12 jam** — sekitar
> seperempat nilai proyek Rp1jt. Sesuaikan dengan kesepakatan Anda ke klien.
