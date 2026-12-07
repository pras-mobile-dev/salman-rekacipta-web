# Permintaan Klien — Logo Baru & Domain/Email `.id`

**Tanggal:** 1 Desember 2026
**Sumber:** WhatsApp dari Pak Abdul Rahman (via pengguna)

> [!29/11/26, 12.19.05] ~Abdul Rahman: Logo, sebenarnya kita sudah ada tapi
> sepertinya perlu di bikin lagi yang baru, bisa ga?
>
> [!29/11/26, 12.21.28] ~Abdul Rahman: Email, dulu pernah punya tapi hostingnya
> ga kita perpanjang, perlu dicarikan juga nih ...pake ya .id aja,, jangan .com

---

## Ringkasan

Dua permintaan, **keduanya di luar scope** yang sudah disepakati
(`02-plan-proyek.md` §Di luar scope, butir 9 dan 11).

| # | Permintaan | Status scope | Rekomendasi |
|---|---|---|---|
| 1 | Bikin logo baru | ❌ Di luar scope (butir 9: "Pembuatan logo & brand identity") | Kerjakan sebagai **add-on berbayar**, atau gratis dengan **trade-off** yang jelas |
| 2 | Carikan domain + email `.id` | ⚠️ Sebagian di luar scope (butir 11: "Domain & hosting tahunan") | **Riset gratis** (sudah dilakukan), pembelian & biaya tahunan = tanggungan klien |

---

## 1. Logo — konteks penting

Klien bilang **"sebenarnya kita sudah ada"**. Ini krusial dan mengubah
rekomendasi:

- **Logo lama kemungkinan masih ada di kedua PDF company profile.**
  `compro-1.pdf` dan `compro-2.pdf` keduanya memuat kop/identitas brand.
  Kalau logo lama masih terpakai di dokumen resmi, **membuat logo baru berarti
  mengganti identitas yang sudah dikenal** — bukan sekadar melengkapi.
- **Risiko:** kalau logo baru berbeda jauh, company profile PDF, kartu nama, dan
  dokumen legal jadi tidak konsisten. Itu merugikan klien.
- **Yang lebih murah dan sering lebih benar:** minta file logo lama (vektor),
  lalu **rapikan/redraw** — bukan bikin dari nol. Hasilnya konsisten dengan
  materi yang sudah beredar.

### Yang harus ditanyakan dulu
1. File logo lama masih ada? (`.ai` / `.svg` / `.eps` / `.png` besar)
2. Kenapa mau ganti — tidak suka desainnya, atau cuma tidak punya filenya?
3. Kalau bikin baru: harus tetap mirip yang lama, atau bebas?

> Kalau jawabannya "tidak punya filenya" → cukup **redraw dari PDF**, jauh lebih
> murah dan cepat daripada desain baru.

### Estimasi wajar (kalau memang bikin baru)
| Paket | Isi | Estimasi |
|---|---|---|
| A — Redraw | Vektorisasi logo lama dari PDF, rapikan, ekspor SVG/PNG | ± 2–3 jam |
| B — Refresh | Logo lama disederhanakan/dimodernkan, tetap dikenali | ± 4–6 jam |
| C — Baru | Konsep baru dari nol + 2 revisi + varian (horizontal, ikon, mono) | ± 8–12 jam |

**Catatan ekonomi:** proyek ini Rp1.000.000 untuk 15 halaman (≈ Rp9.600/jam).
Paket C sendiri bisa memakan seperempat nilai proyek. **Jangan diberikan gratis
tanpa trade-off.**

---

## 2. Domain & Email — hasil riset (verified via WHOIS)

### 🔴 Temuan: domain lama sudah benar-benar hilang

Dicek langsung lewat WHOIS pada 1 Desember 2026. Kontrol `google.co.id` dan
`pertamina.com` resolve normal, jadi tool-nya valid.

| Domain | Status WHOIS | Artinya |
|---|---|---|
| `salman-rekacipta.co.id` | **DOMAIN NOT FOUND** | ❌ Sudah tidak terdaftar — bebas |
| `salmanrekacipta.co.id` | **DOMAIN NOT FOUND** | ❌ Bebas |
| `salman-rekacipta.id` | **DOMAIN NOT FOUND** | ❌ Bebas |
| `salmanrekacipta.id` | **DOMAIN NOT FOUND** | ❌ Bebas |

**Kesimpulan:** cerita klien **terkonfirmasi**. Domain lama (`salman-rekacipta.co.id`
— persis yang tercetak di kedua PDF) sudah **lapse dan sekarang tersedia**.
Kabar baik: tidak ada orang lain yang mengambilnya.

> ⚠️ **Tapi ini juga peringatan:** domain pernah lapse = reputasi/backlink lama
> hilang, dan email lama (`contact@`, `Abdul.Rahman@`) mati. Kalau ada klien lama
> yang masih kirim ke alamat itu, **emailnya bounce dan tidak ada yang tahu.**

### Soal permintaan "pakai `.id` aja, jangan `.com`"

Ini masuk akal untuk perusahaan Indonesia, tapi perlu satu koreksi teknis:

| Pilihan | Contoh | Cocok untuk | Catatan |
|---|---|---|---|
| **`.co.id`** | `salman-rekacipta.co.id` | ✅ **Badan usaha (PT/CV)** | Butuh dokumen legal. **Paling kredibel** untuk klien korporat migas |
| `.id` | `salman-rekacipta.id` | Perorangan / komunitas | Lebih murah, **tanpa syarat dokumen** |
| `.com` | — | — | Klien sudah bilang tidak mau. Setuju |

**Rekomendasi: `.co.id`**, bukan `.id` polos — dengan alasan:

1. **Klien korporat migas (Pertamina, Medco, Jadestone) mengharapkan `.co.id`.**
   Untuk perusahaan yang menjual jasa teknik ke operator migas, `.co.id`
   menandakan badan usaha resmi. `.id` polos lebih sering dipakai
   perorangan/startup.
2. **Persis sama dengan domain lama** (`salman-rekacipta.co.id` yang tercetak di
   company profile). Jadi link lama, tanda tangan email lama, dan dokumen lama
   **tetap konsisten** — tidak perlu cetak ulang materi.
3. **Tidak bertentangan dengan permintaan klien.** Dia bilang "jangan `.com`" —
   `.co.id` tetap domain Indonesia, bukan `.com`.

> ⚠️ **Yang perlu dicek pengguna:** syarat `.co.id` butuh **dokumen legal
> (Akta Pendirian / NIB / SIUP)**. Di `client-data.md` §1, **nama legal PT/CV
> belum diketahui** — klien belum pernah menyebutkannya. Jadi pertanyaan domain
> ini nyambung dengan pertanyaan yang **memang sudah menggantung**: nama legal
> badan usahanya apa?

### Estimasi biaya (per tahun, indikatif — perlu dicek saat beli)

| Item | Estimasi | Keterangan |
|---|---|---|
| Domain `.co.id` | ± Rp200.000–300.000 / tahun | Harga registrar bervariasi |
| Domain `.id` | ± Rp150.000–250.000 / tahun | Tanpa syarat dokumen |
| **Email** — pakai hosting | Termasuk paket hosting | Paling murah kalau hosting sudah ada |
| **Email** — Google Workspace | ± Rp100.000 / user / bulan | Lebih profesional, tapi biaya berulang |
| **Email** — Zoho Mail | Gratis (1 domain, ≤5 user) | ✅ Opsi paling hemat — **perlu dicek syarat terbarunya** |

> ⚠️ Harga di atas **indikatif**. Harus diverifikasi di registrar saat pembelian.
> Jangan dikutip ke klien sebagai angka pasti.

### Penting: siapa yang pegang domain?

**Domain WAJIB didaftarkan atas nama & akun klien**, bukan akun pengguna.
Alasan: kalau suatu saat klien pindah vendor, dia tidak perlu bergantung pada
pengguna. Ini praktik standar dan melindungi kedua pihak.

Konsekuensinya: **pembelian butuh akses ke akun/email klien**, atau klien
mendaftar sendiri dengan panduan dari pengguna.

---

## 3. Posisi scope — yang harus disampaikan

Sesuai `02-plan-proyek.md`:

- Butir 9 — "Pembuatan logo & brand identity" → ❌ **di luar scope**
- Butir 11 — "Biaya domain & hosting tahunan" → ❌ **di luar scope**

Artinya:
- **Riset & rekomendasi** (dokumen ini) = ✅ gratis, ini bagian dari pelayanan
- **Eksekusi desain logo** = ❌ add-on, perlu kesepakatan biaya
- **Biaya domain & email tahunan** = ❌ tanggungan klien
- **Setup teknis** (pointing DNS, pasang email di hosting) = tergantung — kalau
  masih satu paket dengan deploy, bisa dimasukkan; kalau jadi kerjaan baru,
  sebaiknya dihitung

**Prinsip yang dipegang:** harga Rp1.000.000 tidak dinaikkan (relasi keluarga),
tapi **scope dan revisi tetap dijaga**. Yang melindungi proyek ini adalah batas
scope — bukan harga.

---

## 4. Draf balasan WhatsApp ke klien

> Selamat siang Pak Abdul, terima kasih infonya. Saya cek dulu ya.
>
> **Soal domain:** sudah saya cek langsung, ternyata domain lama
> `salman-rekacipta.co.id` **sudah tidak aktif dan sekarang bebas** — jadi bisa
> kita ambil lagi. Kabar baiknya, tidak ada orang lain yang memakainya.
>
> Satu saran: sebaiknya pakai **`.co.id`** (bukan `.id` polos). Karena:
> - Sama persis dengan yang sudah tercetak di company profile Bapak — jadi link
>   dan email lama tetap nyambung
> - Untuk klien korporat migas, `.co.id` menandakan badan usaha resmi
> - Tetap domain Indonesia, bukan `.com` — sesuai permintaan Bapak
>
> Untuk daftar `.co.id` nanti butuh **Akta Pendirian / NIB**. Boleh saya tahu
> **nama legal PT/CV** yang terdaftar? Ini juga yang kemarin masih kita
> butuhkan untuk website.
>
> Soal biaya: domain ± Rp200–300rb/tahun. Untuk email, ada opsi **gratis**
> (Zoho) atau berbayar (Google Workspace). Nanti saya bantu carikan yang paling
> pas. Domainnya sebaiknya **didaftarkan atas nama Bapak** ya, supaya aman.
>
> **Soal logo:** Bapak sebut logonya sebenarnya sudah ada — itu bagus. Kalau
> memang sudah ada, kemungkinan **tidak perlu bikin dari nol**. Kalau file
> aslinya masih ada (`.ai`/`.svg`), cukup dirapikan saja — lebih cepat dan
> hasilnya konsisten dengan dokumen yang sudah beredar.
>
> Tapi kalau filenya sudah hilang, saya bisa **gambar ulang dari company
> profile** (lebih murah), atau bikin **konsep baru** kalau memang mau ganti
> tampilan. Boleh info dulu:
> 1. File logo lama masih ada?
> 2. Mau tetap mirip yang lama, atau bebas ganti total?
>
> Yang jelas, **pembuatan logo & biaya domain masuk di luar paket website**
> ya Pak — nanti saya kabari opsinya biar Bapak bisa pilih yang paling pas.

---

## 5. Checklist tindak lanjut

> **Diperbarui 5 Des 2026:** nama legal PT sudah terjawab dari PDF —
> **PT. SALMAN SOLUSI REKACIPTA** (`compro-1.pdf` hal. 1 + semua dokumen legal).
> Blocker `.co.id` **hilang**. Ini bagian dari penyapuan §7.

- [x] ~~Konfirmasi: **nama legal PT/CV**~~ → **PT. SALMAN SOLUSI REKACIPTA** ✅
- [ ] Konfirmasi ke klien: file logo lama masih ada atau tidak
- [ ] Konfirmasi: mau redraw (murah) atau desain baru (berbayar)
- [ ] Konfirmasi: logo mana yang jadi acuan — monogram "S" (compro-1) atau wordmark (compro-2)
- [ ] Konfirmasi: boleh warna logo diselaraskan ke navy situs? (Opsi A/B/C, §9.2)
- [ ] Konfirmasi: pilihan `.co.id` vs `.id`
- [ ] Konfirmasi: siapa yang bayar domain & email tahunan (butir 11)
- [ ] Konfirmasi: siapa yang pegang akun domain
- [ ] Tentukan paket logo + biaya, kalau klien mau lanjut
- [x] ~~Update `client-data.md` §7 setelah klien jawab~~ → disapu 5 Des 2026
