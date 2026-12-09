# WIREFRAME & PROTOTYPE — Worksheet 12

## Fitur: Konfirmasi Transfer BRImo (Eksperimen A — PRD Only)

**Mata kuliah:** Rekayasa Interaksi (UX)
**Tugas:** Worksheet 12 — Wireframe & Prototype: Make It Real
**Penulis:** Muchammad Dwi Ferdi Ilham Arifin (NIM 202310370311292)
**Catatan:** konsep akademik yang terinspirasi BRImo, bukan aplikasi resmi BRI. Semua data fiktif; tidak ada PIN, OTP, password, atau transaksi nyata.

Eksperimen A dibangun hanya dari PRD (README.md), tanpa dokumen UX Skill. Wireframe di bawah menggambarkan struktur aplikasi yang dihasilkan, sebagai pembanding Eksperimen B.

| Item | Link |
|---|---|
| Kode aplikasi | [`src/index.html`](src/index.html) |
| Demo | https://dwiferdi-292.github.io/BRImo-PRD-Only/ |
| Pembanding (Eksperimen B, PRD + UX Skill) | https://github.com/dwiferdi-292/BRImo-UX-Redesign · [WIREFRAME.md Eksperimen B](https://github.com/dwiferdi-292/BRImo-UX-Redesign/blob/main/WIREFRAME.md) |
| Prototype Worksheet 12 (asli) | https://candid-gecko-094b06.netlify.app |

---

## 1. Alur Layar (Screen Architecture Flow)

```mermaid
flowchart LR
    S1["1. Beranda"] -->|Transfer| S2["2. Tujuan Transfer"]
    S2 -->|Lanjut| S3["3. Nominal Transfer"]
    S3 -->|Lanjut| S4["4. Konfirmasi Transfer"]
    S4 -->|Ubah Rekening| S2
    S4 -->|Ubah Nominal| S3
    S4 -->|Konfirmasi| S5["5. Verifikasi (simulasi)"]
    S5 -->|Batal| S4
    S5 -->|Hasil: berhasil| S6["6. Transfer Berhasil"]
    S5 -->|Hasil: belum pasti| S7["7. Status Belum Pasti"]
    S7 -->|Periksa Status| S6
    S6 -->|Lihat Bukti Transaksi| S8["8. Bukti Transaksi"]
    S1 -->|Riwayat Transaksi| S9["9. Riwayat Transaksi"]
    S9 -->|Transaksi berhasil| S8
    S9 -->|Transaksi diproses| S7
```

| No | Layar | Isi utama | FR (PRD) |
|---|---|---|---|
| 1 | Beranda | Saldo, tombol Transfer dan Riwayat Transaksi, pengingat memeriksa data | — |
| 2 | Tujuan Transfer | Nomor rekening; nama penerima dan bank muncul otomatis saat rekening dikenali | FR-02 |
| 3 | Nominal Transfer | Penerima, nominal (minimal Rp 10.000), keterangan | FR-01 |
| 4 | Konfirmasi Transfer | Nama penerima dan nominal besar, rekening, bank, biaya, keterangan, total; Ubah Rekening / Ubah Nominal | FR-01, FR-03 |
| 5 | Verifikasi (simulasi) | Pilihan hasil simulasi, Selesaikan Verifikasi, Batal | FR-04 |
| 6 | Transfer Berhasil | Nama, nominal, no. referensi, Lihat Bukti Transaksi | FR-05 |
| 7 | Status Belum Pasti | Peringatan jangan ulangi transfer, Periksa Status Transaksi | FR-05 |
| 8 | Bukti Transaksi | Status, penerima, rekening, bank, nominal, biaya, total, keterangan, waktu, no. referensi | FR-05 |
| 9 | Riwayat Transaksi | Daftar transaksi + status; "Belum ada transaksi." bila kosong | FR-06 |

---

## 2. Blueprint Wireframe per Layar

### Layar 1 — Beranda

```text
+---------------------------------------------+
| Transfer BRImo (konsep)                     |
+---------------------------------------------+
| +-----------------------------------------+ |
| | Saldo Tabungan                          | |
| | Rp 12.450.000                           | |
| +-----------------------------------------+ |
| [   Transfer   ]  [ Riwayat Transaksi ]     |
| Periksa nama penerima, rekening, dan        |
| nominal sebelum konfirmasi.                 |
+---------------------------------------------+
```

### Layar 2 — Tujuan Transfer

```text
+---------------------------------------------+
| Tujuan Transfer                             |
| +-----------------------------------------+ |
| | Nomor rekening tujuan                   | |
| | [ 123456789012345                    ]  | |
| | +- Nama penerima: ANDI PRATAMA -------+ | |
| | |  Bank BRI                           | | |
| | +-------------------------------------+ | |
| | ! "Rekening tidak ditemukan..." (error) | |
| +-----------------------------------------+ |
| [ Lanjut ] (nonaktif sampai rekening valid) |
| [ Kembali ]                                 |
+---------------------------------------------+
```

### Layar 3 — Nominal Transfer

```text
+---------------------------------------------+
| Nominal Transfer                            |
| +-----------------------------------------+ |
| | Penerima: ANDI PRATAMA · Bank BRI       | |
| | Nominal (Rp) [ 250000               ]   | |
| | ! "Nominal minimal Rp 10.000." (error)  | |
| | Keterangan (opsional) [            ]    | |
| +-----------------------------------------+ |
| [ Lanjut ]                                  |
| [ Kembali ]                                 |
+---------------------------------------------+
```

### Layar 4 — Konfirmasi Transfer

```text
+---------------------------------------------+
| Konfirmasi Transfer                         |
| +-----------------------------------------+ |
| | Nama penerima                           | |
| | ANDI PRATAMA                    (besar) | |
| | Nominal                                 | |
| | Rp 250.000                (paling besar)| |
| +-----------------------------------------+ |
| | Nomor rekening        123456789012345   | |
| | Bank tujuan                  Bank BRI   | |
| | Biaya administrasi             Gratis   | |
| | Keterangan                          -   | |
| | Total transaksi            Rp 250.000   | |
| +-----------------------------------------+ |
| [ Konfirmasi ]                              |
| [ Ubah Rekening ]                           |
| [ Ubah Nominal ]                            |
+---------------------------------------------+
```

### Layar 5 — Verifikasi (simulasi)

```text
+---------------------------------------------+
| Verifikasi (simulasi)                       |
| Tahap ini hanya simulasi. Tidak ada PIN/OTP |
| Hasil simulasi [ Transfer berhasil   v ]    |
| [ Selesaikan Verifikasi ]                   |
| [ Batal, kembali ke konfirmasi ]            |
+---------------------------------------------+
```

### Layar 6 & 7 — Status Transaksi

```text
+----------------------+  +----------------------+
| Transfer Berhasil    |  | Status Belum Pasti   |
| Dana dikirim ke ...  |  | Masih diproses.      |
| sebesar Rp ...       |  | Jangan ulangi        |
| No. referensi TRF-.. |  | transfer sebelum     |
|                      |  | status diperiksa.    |
| [Lihat Bukti]        |  | [Periksa Status]     |
| [Kembali ke Beranda] |  | [Kembali ke Beranda] |
+----------------------+  +----------------------+
```

### Layar 8 — Bukti Transaksi

```text
+---------------------------------------------+
| Bukti Transaksi                             |
| Status / Penerima / Rekening / Bank         |
| Nominal / Biaya / Total / Keterangan        |
| Waktu / No. referensi                       |
| Bukti simulasi, bukan dokumen resmi.        |
| [ Kembali ]                                 |
+---------------------------------------------+
```

### Layar 9 — Riwayat Transaksi

```text
+---------------------------------------------+
| Riwayat Transaksi                           |
| [ SITI RAHMAWATI        Rp 150.000 ]        |
| [ 20 Nov 2026           Berhasil   ]        |
| [ BUDI SANTOSO          Rp 75.000  ]        |
| (empty state: "Belum ada transaksi.")       |
| [ Kembali ]                                 |
+---------------------------------------------+
```

Tangkapan layar aplikasi: [`docs/screenshots/`](docs/screenshots/).

---

## 3. Wireframe Checklist

| Komponen | Status | Catatan |
|---|---|---|
| Navigation | ✅ | Tombol Kembali/Batal di setiap layar, Kembali ke Beranda di status; tanpa indikator langkah |
| Hierarchy | ✅ (dasar) | Nama penerima dan nominal diperbesar; tanpa pengelompokan kartu per kategori |
| CTA | ✅ | Tombol utama biru penuh, aksi sekunder outline |
| Content | ✅ | Nama, rekening, bank, nominal, biaya, keterangan, total, waktu, no. referensi |
| Feedback | ✅ (dasar) | Nama penerima tampil saat rekening dikenali, pesan hasil Periksa Status |
| Error state | ✅ | Rekening tidak ditemukan, nominal minimal Rp 10.000, saldo tidak cukup; tombol Lanjut nonaktif |
| Empty state | ✅ | Riwayat kosong menampilkan "Belum ada transaksi." |

Dibanding Eksperimen B, Eksperimen A belum memiliki banner "transaksi belum diproses", teks terbilang nominal, pengelompokan nomor rekening per 4 digit, indikator langkah, dan mode wireframe.

## 4. Prototype Interactivity

**Flow utama:** Start Screen (Beranda) → Action (Transfer → isi rekening → isi nominal → Konfirmasi → Selesaikan Verifikasi) → Task Screen (Konfirmasi Transfer) → Result Screen (Transfer Berhasil → Bukti Transaksi).

**Alur koreksi:** Konfirmasi → Ubah Rekening / Ubah Nominal → Lanjut → Konfirmasi.

**Alur alternatif:** Verifikasi (pilih "Status belum pasti") → Status Belum Pasti → Periksa Status (2 kali) → Transfer Berhasil.
