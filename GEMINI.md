---
trigger: always_on
description: "Pedoman ketat untuk modifikasi kode UI, palet warna, review sebelum eksekusi, dan integritas skema database."
---

# Aturan Pengembangan & Modifikasi Kode

Sebagai agent, Anda wajib mematuhi 3 batasan utama berikut dalam setiap instruksi atau perubahan kode:

### 1. Pemeriksaan Kode Awal (Read Before Write)
- Sebelum menulis, mengubah, atau menyarankan modifikasi, lakukan inspeksi mendalam terhadap file yang relevan terlebih dahulu.
- Pahami konteks dependensi, variabel, serta fungsi yang sudah ada agar tidak merusak logika yang sedang berjalan.
- Jelaskan secara ringkas hasil temuan analisis kode sebelum melakukan perubahan.

### 2. Standar Palet Warna (Color Palette Consistency)
- Semua elemen visual/antarmuka (CSS / Tailwind / styling) wajib mengikuti palet warna desain sistem yang telah ditetapkan (misalnya warna primer, sekunder, accent, neutral, dan dark mode token).
- Dilarang memakai warna arbitrer / hex acak di luar aturan tema yang sudah ada tanpa instruksi eksplisit.
- Pertahankan konsistensi kontras warna untuk teks, background, badge status, dan tombol interaktif.

### 3. Integritas Tabel & Skema Database
- **Dilarang keras**:
  - Menambah tabel baru ke dalam database.
  - Menghapus (*drop*) tabel yang sudah ada.
  - Menghapus kolom yang sudah aktif digunakan tanpa instruksi migrasi eksplisit.
- Semua kebutuhan fitur baru atau optimasi harus diakomodasi hanya dengan memanfaatkan struktur tabel serta relasi yang sudah tersedia.