# SekosWeb 🍳 – Asisten Kuliner Pintar Anak Kos

**SekosWeb** (Asisten Kuliner Anak Kos) adalah aplikasi berbasis web yang dirancang untuk membantu mahasiswa indekos di Indonesia dalam mengatasi masalah pola konsumsi pangan dan pengelolaan anggaran belanja harian. Aplikasi ini mengintegrasikan kecerdasan buatan (_Artificial Intelligence_) menggunakan **Google Gemini API** untuk menyusun rencana makan mingguan otomatis dan memberikan rekomendasi resep masakan kreatif berdasarkan bahan sisa (_leftover_) serta keterbatasan peralatan masak di kos.

---

## ✨ Fitur Utama

1. **AI Meal Planner (Rencana Makan Mingguan)** 📅
    - Menyusun jadwal menu makan 7 hari (Pagi, Siang, Malam) secara otomatis berdasarkan batas anggaran belanja (_budget constraint_) mingguan yang diinputkan pengguna.
2. **AI Recipe Generator (Isi Kulkas AI)** 💡
    - Merekomendasikan resep masakan kreatif secara instan hanya dengan mencentang bahan makanan sisa yang tersedia (telur, mie instan, nasi, dll) dan memilih alat masak yang dimiliki (misal: hanya _Rice Cooker_).
3. **Katalog Resep Komunitas (Social Sharing)** 👥
    - Memungkinkan mahasiswa untuk menulis, mengedit, mempublikasikan, dan membagikan resep kustom kreasi mereka sendiri agar dapat dibaca oleh sesama anak kos.
4. **Bookmark & Favorit** ⭐
    - Menyimpan resep masakan pilihan (baik resep hasil AI maupun resep komunitas) ke dalam daftar favorit pribadi agar mudah diakses kembali.
5. **API Rate Limiter & Security** 🛡️
    - Dilengkapi pembatasan akses API (_Rate Limiter_) maksimal 10 request per jam untuk mencegah penyalahgunaan kuota Gemini API, otentikasi aman dengan Bcrypt, serta proteksi token CSRF.

---

## 🛠️ Spesifikasi Teknologi

- **Back-end Framework**: Laravel 12 (PHP 8.2+)
- **Front-end Styling**: Tailwind CSS 4.0 & Blade Templating Engine
- **Database**: MySQL
- **AI Integration**: Google Gemini API (Model: `gemini-2.5-flash`)
- **Build Tool**: Vite 7.0

---

## 🚀 Langkah Instalasi Lokal

### 1. Klon Repositori

```bash
git clone https://github.com/username/sekosweb.git
cd sekosweb
```
