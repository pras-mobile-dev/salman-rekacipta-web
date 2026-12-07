# Prompt Recraft — Logo PT. SALMAN SOLUSI REKACIPTA

**Tool:** Recraft (recraft.ai) — model **Recraft V3 Vector** atau **V4 Vector**
**Output:** SVG vektor asli, bisa langsung diedit

> Recraft jauh lebih tepat daripada Stitch untuk logo, karena memang
> menghasilkan **vektor SVG**, bukan gambar raster yang harus di-trace.

---

## ⚠️ Baca dulu — 4 hal penting

### 1. Recraft menangani HURUF jauh lebih baik dari Stitch
Recraft punya kemampuan tipografi yang bagus — ini keunggulan utamanya.
**Tapi tetap wajib dicek ejaannya** sebelum dipakai. Jangan asumsikan benar.

### 2. Gaya prompt Recraft berbeda dari Stitch
Recraft lebih suka **prosa deskriptif** yang mengalir, bukan daftar perintah
berpoin. Prompt di bawah sudah disusun dengan gaya itu.

### 3. Pilih model Vector, bukan raster
Di Recraft, pilih:
- **Model:** `Recraft V3 Vector` atau `Recraft V4 Vector`
- **Bukan** model image/raster biasa

Kalau salah pilih model, hasilnya PNG — dan harus di-trace ulang.

### 4. Jangan taruh teks di dalam gambar
**Ini kesalahan paling umum.** AI sering salah menulis huruf, terutama pada
kata panjang. **Strategi terbaik:**
- Minta Recraft membuat **mark/ikon saja** (tanpa teks)
- **Pasang wordmark "SALMAN" manual** di Inkscape/Figma pakai font asli

Ini memberi hasil paling bersih dan menghindari huruf rusak.

---

## 1. Prompt Utama — Mark saja (paling direkomendasikan)

> Salin blok di bawah ke Recraft. Model: **V3 Vector**.

```
A minimalist geometric logo mark for an oil and gas engineering consultancy,
flat vector style, centered in composition with generous white space around it.

The symbol is an abstract constructed letterform suggesting the letter S,
assembled from three or four solid angular planes that meet at precise
45-degree and 90-degree angles. The planes overlap and interlock like folded
sheet steel or structural steel plate, creating a bold, confident, engineered
form. Sharp mitred corners, consistent visual weight throughout, no thin
strokes, no rounded corners. The negative space carved through the form is
deliberate and clean, giving the mark a technical, machined quality.

Two colors only: deep navy blue #0A1A2F for the solid form, on a plain white
background. Absolutely flat — no gradients, no shading, no highlights, no drop
shadow, no bevel, no 3D effect, no outline stroke, no texture.

The overall impression is industrial, precise, corporate and established,
like signage for a heavy engineering or energy company. Swiss graphic design
sensibility. The mark must remain clearly readable when scaled down to a
32 by 32 pixel favicon.

No text, no letters other than the abstract S form, no words, no typography.
No oil derricks, no pipelines, no oil drops, no flames, no globes, no gears,
no handshakes. Plain white background, nothing else in the frame.
```

---

## 2. Prompt Alternatif — Mark abstrak (kalau "S" tidak cocok)

```
A minimalist abstract geometric logo mark for an oil and gas engineering
consultancy, flat vector style, centered with generous white space.

The symbol is built from three or four solid angular planes meeting at exact
45-degree and 90-degree angles, arranged in a compact near-square proportion.
The composition suggests directional flow, convergence, or a structural node
under load, but remains purely abstract — it must not resemble a letter, an
arrow, a chevron, a paper plane, or a play button. Bold solid shapes with
confident carved negative space, sharp corners, even visual weight.

Two colors only: deep navy blue #0A1A2F on a plain white background. Completely
flat — no gradients, no shading, no drop shadow, no bevel, no 3D, no outline
strokes, no texture.

Industrial, technical, corporate, precise. Swiss design sensibility. Must stay
legible at 32 by 32 pixels.

No text or typography of any kind. No oil derricks, pipelines, oil drops,
flames, globes, gears. Plain white background.
```

---

## 3. Prompt — Wordmark (kalau mau coba teksnya sekalian)

> ⚠️ **Cek ejaan dengan teliti.** Kalau salah, pakai pendekatan §1 + pasang
> teks manual.

```
A clean corporate wordmark for an engineering company, flat vector style,
centered on a plain white background with generous margin.

The word "SALMAN" set in a bold geometric sans-serif typeface, all uppercase,
with tight letter spacing, in deep navy blue #0A1A2F. Directly beneath it, a
thin horizontal rule in a muted slate grey, spanning exactly the width of the
wordmark. Below the rule, the words "ENGINEERING & CONSULTING" in a much
smaller uppercase sans-serif with wide letter spacing, in muted grey.

Typography only, no symbol or icon. Completely flat — no gradients, no shadows,
no 3D, no texture, no decorative flourishes. Serif and script fonts are not
allowed. The letterforms must be perfectly formed and correctly spelled.

Corporate, technical, precise, established. Swiss typographic sensibility.
```

---

## 4. Prompt — Ikon aplikasi / favicon

```
A single square app icon, flat vector style. A bold geometric letter S
constructed from solid angular planes meeting at 45 and 90 degree angles,
rendered in pure white, centered inside a solid deep navy blue #0A1A2F square
with sharp 4 pixel corners. Completely flat, no gradient, no shadow, no bevel,
no 3D. The S must be crisp and clearly legible at 32 by 32 pixels, centered
with even margin on all sides. Nothing else in the frame, no text.
```

---

## 5. Setelah dapat hasil dari Recraft

| # | Langkah | Kenapa |
|---|---|---|
| 1 | Unduh **SVG** (bukan PNG) | Recraft bisa ekspor SVG asli |
| 2 | Buka di Inkscape, cek jumlah node | Hasil AI sering punya node berlebih |
| 3 | Rapikan: hapus node tak perlu, luruskan sudut | SVG bersih = file kecil & tajam |
| 4 | **Pasang wordmark manual** (Manrope/Inter) | Hindari huruf rusak dari AI |
| 5 | Uji di 32px + header navy | Konteks nyata |
| 6 | Ekspor set lengkap | Lihat tabel bawah |

### Set file akhir
| File | Format | Untuk |
|---|---|---|
| `logo-primary.svg` | SVG | Header website |
| `logo-reversed.svg` | SVG | Footer / band navy |
| `logo-icon.svg` | SVG | Favicon, ikon |
| `logo-mono-black.svg` | SVG | Dokumen, stempel |
| `logo-primary.png` | PNG @2x transparan | Email, sosial media |
| `favicon.ico` | 32×32 | Browser |

---

## 6. Tips pakai Recraft

**Iterasi, jangan puas dengan hasil pertama.**
Recraft punya tombol regenerate. Jalankan prompt yang sama 4–6 kali, lalu pilih
yang terbaik. Hasil pertama biasanya belum yang terbaik.

**Pakai fitur "Recraft Styles" untuk konsistensi.**
Kalau sudah dapat satu mark yang bagus, buat **custom style** dari gambar itu,
lalu generate varian lain (ikon, reversed) memakai style yang sama — supaya
semua konsisten.

**Manfaatkan "Vectorize".**
Kalau ada referensi raster yang bagus, Recraft bisa men-vektorkan.

**Prompt bahasa Inggris lebih akurat** daripada bahasa Indonesia.

---

## 7. Checklist sebelum dipakai

- [ ] Bentuknya benar-benar terbaca sebagai "S" (atau mark yang jelas)
- [ ] Terbaca di 32×32 px
- [ ] Hanya navy + putih — tanpa warna lain
- [ ] Tanpa gradien, shadow, 3D, outline stroke
- [ ] Sudut tajam, bukan bulat penuh
- [ ] **Ejaan "SALMAN" benar** (kalau pakai teks)
- [ ] Sudah jadi **SVG vektor**, bukan PNG
- [ ] Sudut benar-benar 90°/45° (cek di Inkscape)
- [ ] Bekerja di atas navy **dan** putih
- [ ] **Klien sudah approve**

---

## 8. Konteks untuk Anda

**Ini percobaan lanjutan.** Sebelumnya 28 percobaan lewat Stitch + manual
belum berhasil. Recraft dipilih karena menghasilkan SVG asli dan lebih baik
dalam menangani bentuk huruf.

**Kalau Recraft juga belum memuaskan**, opsi yang tersisa:
desainer logo profesional (Rp150–500rb) — lihat `logo-rekomendasi-desainer.md`.

**Konteks brand:**
- Nama: **PT. SALMAN SOLUSI REKACIPTA** (brand: SALMAN)
- Bidang: oil & gas engineering design, petrochemical, industrial plant
- Tagline: "We deliver our expertise for helping"
- Warna website: navy `#0A1A2F`, amber `#F59E0B` (amber khusus tombol CTA saja)
- Font website: Manrope (heading) + Inter (body)
