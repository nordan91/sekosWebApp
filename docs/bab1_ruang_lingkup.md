### 1.3 Ruang Lingkup Penelitian

Untuk memberikan batasan yang jelas, mempertajam fokus pembahasan, serta menghindari bahasan yang menyimpang dari rumusan masalah, maka ruang lingkup penelitian ini dibatasi pada aspek-aspek sebagai berikut:

1. Aplikasi dirancang dan dibangun berbasis web menggunakan bahasa pemrograman PHP dengan *framework* Laravel 12, basis data MySQL, serta antarmuka HTML, Vanilla CSS, dan JavaScript.
2. Hak akses pengguna dalam aplikasi dibagi menjadi dua tingkat, yaitu pengunjung umum (*guest*) yang hanya dapat membaca resep publik, dan pengguna (masyarakat umum) yang memiliki akses penuh untuk mengelola resep, membagikan resep, serta menyusun rencana makan harian.
3. Integrasi kecerdasan buatan memanfaatkan API Gemini (model `gemini-2.5-flash`) dengan teknik *Prompt Engineering* untuk menghasilkan rekomendasi resep masakan serta rencana makan mingguan secara otomatis dalam format JSON terstruktur.
4. Fitur perencana menu (*meal planner*) dibatasi untuk penyusunan menu berdurasi 3 hingga 7 hari dengan batas masukan anggaran mingguan pengguna berkisar antara Rp 30.000,- hingga Rp 500.000,-.
5. Rekomendasi resep masakan difokuskan pada hidangan lokal Indonesia dengan batasan penggunaan alat memasak dapur umum, yaitu *rice cooker*, kompor gas, wajan, panci, atau tanpa alat masak.
6. Pengembangan perangkat lunak dilakukan secara sistematis menggunakan metode *Waterfall* yang mencakup tahapan analisis kebutuhan, desain sistem, implementasi kode program, serta pengujian sistem.
7. Pengujian sistem dilakukan dengan menggunakan metode *Black Box Testing* untuk menguji fungsionalitas teknis sistem, serta metode *User Acceptance Testing* (UAT) untuk mengukur tingkat penerimaan dan kelayakan aplikasi dari perspektif pengguna akhir.
