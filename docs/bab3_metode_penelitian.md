# BAB III

## METODE PENELITIAN

Penelitian ini bertujuan untuk merancang dan mengembangkan aplikasi _meal planner_ dan generator resep makanan berbasis web bagi mahasiswa indekos (_SekosWeb_). Untuk mencapai tujuan tersebut, penelitian ini menggunakan pendekatan desain dan pengembangan (_design and development_) yang menggabungkan _Software Development Life Cycle_ (SDLC) dengan model _Waterfall_.

Pendekatan SDLC (_Software Development Life Cycle_) digunakan karena fokus utama penelitian ini adalah pengembangan perangkat lunak yang terstruktur, sistematis, dan terdokumentasi dengan baik, mulai dari tahap analisis kebutuhan hingga tahap implementasi dan pemeliharaan. Model _Waterfall_ dipilih karena memberikan tahapan pengembangan yang berurutan (_sequential_) dan linier, dimulai dari analisis kebutuhan (_requirements analysis_), perancangan sistem (_system design_), penulisan kode program (_coding_ / implementasi), pengujian sistem (_testing_), hingga pemeliharaan aplikasi (_maintenance_). Model ini dinilai sangat tepat karena memungkinkan pengembangan fitur-fitur kompleks pada aplikasi _SekosWeb_, seperti integrasi dengan Gemini API untuk penyesuaian resep masakan dan perhitungan batas anggaran (_budget constraint_), dapat direncanakan secara matang dan bertahap tanpa ada fase krusial yang terlewatkan.

Secara operasional, pelaksanaan model _Waterfall_ dalam penelitian ini diawali dengan tahap analisis kebutuhan untuk memetakan kendala pangan dan anggaran mahasiswa indekos. Langkah tersebut dilanjutkan dengan tahap perancangan sistem menggunakan pemodelan diagram UML (_Use Case_, _Activity_, _Sequence_, dan _Class Diagram_) serta desain antarmuka pengguna (_user interface_). Pada tahap implementasi, kode program mulai ditulis menggunakan _framework_ Laravel, basis data MySQL, Tailwind CSS, dan integrasi dengan Gemini API. Terakhir, dilakukan pengujian fungsionalitas menggunakan metode _Black Box Testing_ sebelum aplikasi diterapkan, diikuti dengan tahap pemeliharaan untuk memperbarui kinerja sistem secara berkelanjutan.

Alur tahapan penelitian dengan model _Waterfall_ yang akan dilaksanakan disajikan pada Gambar 3.1 berikut:

```mermaid
flowchart TD
    %% Main Waterfall Flow
    A["Requirements Analysis<br>(Analisis Kebutuhan)"] --> B["System Design<br>(Perancangan Sistem)"]
    B --> C["Implementation<br>(Implementasi / Coding)"]
    C --> D["Testing<br>(Pengujian Sistem)"]
    D --> E["Deployment<br>(Penerapan / Rilis)"]
    E --> F["Maintenance<br>(Pemeliharaan)"]

    %% Invisible Spacers to create cascading effect
    s21[ ] ::: invisible --> B

    s31[ ] ::: invisible --> s32[ ] ::: invisible --> C

    s41[ ] ::: invisible --> s42[ ] ::: invisible --> s43[ ] ::: invisible --> D

    s51[ ] ::: invisible --> s52[ ] ::: invisible --> s53[ ] ::: invisible --> s54[ ] ::: invisible --> E

    s61[ ] ::: invisible --> s62[ ] ::: invisible --> s63[ ] ::: invisible --> s64[ ] ::: invisible --> s65[ ] ::: invisible --> F

    %% Styles for main nodes
    style A fill:#2563eb,stroke:#1d4ed8,stroke-width:2px,color:#fff
    style B fill:#2563eb,stroke:#1d4ed8,stroke-width:2px,color:#fff
    style C fill:#2563eb,stroke:#1d4ed8,stroke-width:2px,color:#fff
    style D fill:#2563eb,stroke:#1d4ed8,stroke-width:2px,color:#fff
    style E fill:#2563eb,stroke:#1d4ed8,stroke-width:2px,color:#fff
    style F fill:#2563eb,stroke:#1d4ed8,stroke-width:2px,color:#fff

    %% Invisible class and link styles
    classDef invisible fill:none,stroke:none,color:none;
    linkStyle 5,6,7,8,9,10,11,12,13,14,15,16,17,18,19 stroke:none,stroke-width:0px;
```

<p align="center">
  <b>Gambar 3.1</b> Diagram Metode <i>Waterfall</i>
</p>

Dalam penelitian ini, tahap-tahap pengembangan perangkat lunak mengikuti urutan sekuensial yang ketat, di mana setiap fase harus diselesaikan secara menyeluruh sebelum melanjutkan ke fase berikutnya. Proses ini akan memastikan bahwa aplikasi _SekosWeb_ yang dikembangkan benar-benar sesuai dengan spesifikasi kebutuhan mahasiswa indekos dalam mengelola anggaran pangan dan dapat berfungsi secara stabil, andal, serta bebas dari kesalahan fungsionalitas utama.

### 3.1 Analisis Kebutuhan (Requirements Analysis)

Tahap analisis kebutuhan merupakan langkah awal dalam metode _Waterfall_ yang bertujuan untuk mengidentifikasi, mengumpulkan, dan menganalisis seluruh kebutuhan pengguna serta sistem yang akan dibangun. Data analisis kebutuhan diperoleh melalui metode observasi perilaku konsumsi mahasiswa indekos di sekitar wilayah kampus dan tinjauan literatur terkait. Kebutuhan tersebut diklasifikasikan menjadi kebutuhan fungsional (apa saja yang harus dilakukan oleh sistem) dan kebutuhan non-fungsional (batasan operasional sistem).

#### 3.1.1 Analisis Kebutuhan Pengguna (User Requirements)

Berdasarkan arsitektur dan hak akses sistem, pengguna aplikasi SekosWeb dibagi menjadi dua tingkat otentikasi (keadaan aktor) sebagai berikut:

1. **Pengunjung (Guest)**
    - Merupakan pengguna yang belum melakukan registrasi atau belum masuk (_login_) ke dalam sistem.
    - Kebutuhan: Dapat mengakses halaman utama (_welcome page_) serta dapat membaca detail resep-resep masakan publik yang dibagikan oleh komunitas.

2. **Mahasiswa Indekos Terotentikasi (Authenticated User)**
    - Merupakan pengguna (mahasiswa indekos) yang telah melakukan registrasi dan masuk (_login_) ke dalam sistem.
    - Kebutuhan:
        - Memerlukan sistem untuk menyusun rencana makan mingguan secara otomatis berbasis batas anggaran finansial (_budget constraint_).
        - Memerlukan fitur untuk menghasilkan rekomendasi resep masakan kreatif secara instan berdasarkan ketersediaan bahan sisa (_leftover ingredients_) dan jenis peralatan memasak yang terbatas (misalnya hanya menggunakan _rice cooker_ atau kompor portable).
        - Memerlukan fitur untuk menyimpan resep favorit ke dalam daftar bookmark pribadi agar mudah diakses kembali.
        - Memerlukan fitur sosial untuk menulis, mengunggah, mengedit, menghapus, dan membagikan resep kustom kreasi mereka sendiri ke halaman komunitas.

#### 3.1.2 Analisis Kebutuhan Fungsional (Functional Requirements)

Kebutuhan fungsional mendefinisikan fungsionalitas dan fitur spesifik yang harus disediakan oleh aplikasi SekosWeb. Setiap kebutuhan diberikan kode identifikasi (_ID_) agar dapat ditelusuri kembali pada tahap perancangan dan pengujian. Kebutuhan fungsional tersebut dijabarkan pada Tabel 3.1 berikut:

<p align="center"><b>Tabel 3.1</b> Kebutuhan Fungsional Aplikasi SekosWeb</p>

| ID        | Nama Fitur / Kebutuhan Fungsional        | Deskripsi Kebutuhan                                                                                                                                                                                               |
| :-------- | :--------------------------------------- | :---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| **FR-01** | Otentikasi Pengguna                      | Sistem harus menyediakan fungsi registrasi, login, logout, dan _reset password_ bagi mahasiswa indekos.                                                                                                           |
| **FR-02** | Generator Rencana Makan (_Meal Planner_) | Sistem harus mampu menerima input anggaran mingguan dari pengguna dan menghasilkan daftar menu makan pagi, siang, dan malam selama 7 hari yang hemat dan bergizi dengan memanfaatkan Gemini API.                  |
| **FR-03** | Generator Resep Pintar                   | Sistem harus mampu merekomendasikan resep masakan instan berdasarkan pilihan bahan makanan sisa, tingkat kesulitan, dan ketersediaan alat masak (misal: _rice cooker_, wajan, atau panci) menggunakan Gemini API. |
| **FR-04** | Berbagi Resep (_Community Recipes_)      | Sistem harus memfasilitasi pengguna untuk menulis, mengedit, mempublikasikan, dan menghapus resep masakan kustom mereka ke halaman komunitas.                                                                     |
| **FR-05** | Simpan Resep Favorit (_Bookmarks_)       | Sistem harus memungkinkan pengguna menandai resep (baik resep AI maupun resep komunitas) untuk disimpan ke daftar favorit akun mereka.                                                                            |
| **FR-06** | Akses Publik (_Guest Access_)            | Sistem harus mengizinkan pengunjung yang belum login untuk mengakses halaman utama dan membaca detail resep komunitas yang bersifat publik.                                                                       |

#### 3.1.3 Analisis Kebutuhan Non-Fungsional (Non-Functional Requirements)

Kebutuhan non-fungsional menjelaskan atribut kualitas, batasan, dan persyaratan sistem di luar fungsi utamanya agar sistem dapat dioperasikan dengan baik. Kebutuhan ini terbagi sebagai berikut:

1. **Usability (Kemudahan Penggunaan)**
    - Antarmuka pengguna (_user interface_) aplikasi SekosWeb harus dirancang dengan pendekatan responsif menggunakan Tailwind CSS agar nyaman diakses baik melalui perangkat mobile maupun desktop/laptop.
    - Alur navigasi aplikasi harus intuitif sehingga mahasiswa dapat menyusun rencana makan atau mencari resep dalam waktu singkat (kurang dari 3 langkah navigasi utama).

2. **Performance (Kinerja)**
    - Proses pembuatan resep menggunakan Gemini API harus dilengkapi dengan penanganan respon yang optimal (seperti indikator _loading_ atau _caching_) untuk meminimalkan dampak waktu tunggu (_response latency_).
    - Sistem basis data MySQL harus mampu memproses kueri penyimpanan dan pencarian data resep komunitas dengan waktu respon di bawah 2 detik.

3. **Security (Keamanan)**
    - Sandi (_password_) pengguna harus dienkripsi menggunakan algoritma _hash_ Bcrypt bawaan framework Laravel sebelum disimpan ke dalam database.
    - Sistem harus menerapkan mekanisme perlindungan terhadap ancaman keamanan web standar seperti SQL Injection, Cross-Site Scripting (XSS), dan Cross-Site Request Forgery (CSRF).

4. **Portability & Reliability**
    - Aplikasi berbasis web ini harus kompatibel dan dapat berjalan dengan baik pada berbagai peramban web modern (_modern web browsers_) seperti Google Chrome, Mozilla Firefox, Safari, dan Microsoft Edge.

#### 3.1.4 Analisis Peralatan dan Bahan

Pada bagian ini dijabarkan perangkat keras dan perangkat lunak yang digunakan selama proses pengembangan aplikasi SekosWeb.

**a. Perangkat Keras (Hardware)**

Perangkat keras yang digunakan dalam penelitian ini meliputi satu unit laptop dengan spesifikasi prosesor Intel atau AMD, RAM minimal 8 GB, dan penyimpanan SSD berkapasitas 256 GB. Selain itu, dibutuhkan koneksi internet yang stabil untuk mengakses layanan Gemini API serta mengunduh berbagai _package_ dan dependensi yang diperlukan selama proses pengembangan.

**b. Perangkat Lunak (Software)**

Perangkat lunak yang digunakan dalam penelitian ini adalah sebagai berikut:

1. **PHP 8.2**, digunakan sebagai bahasa pemrograman utama pada sisi _back-end_.
2. **Laravel 12**, digunakan sebagai _framework_ MVC (_Model-View-Controller_) untuk membangun arsitektur _back-end_ aplikasi.
3. **MySQL**, digunakan sebagai sistem manajemen basis data relasional untuk menyimpan seluruh data pengguna, resep, dan rencana makan.
4. **Tailwind CSS 4.0**, digunakan sebagai _framework_ CSS berbasis _utility-first_ untuk membangun antarmuka pengguna yang responsif.
5. **Vite 7.0**, digunakan sebagai _build tool_ dan _development server_ untuk mengelola dan mengompilasi aset _front-end_ (CSS dan JavaScript).
6. **Gemini API (Google)**, digunakan sebagai layanan _Large Language Model_ untuk menghasilkan rekomendasi resep masakan dan rencana makan mingguan secara otomatis.
7. **XAMPP**, digunakan sebagai paket server lokal yang menyediakan layanan Apache dan MySQL untuk lingkungan pengembangan.
8. **Visual Studio Code**, digunakan sebagai editor kode sumber utama selama proses pengembangan.
9. **Git**, digunakan sebagai sistem kontrol versi untuk melacak perubahan kode sumber.
10. **Google Chrome**, digunakan sebagai peramban web utama untuk menguji dan menjalankan aplikasi selama proses pengembangan.

---

### 3.2 Perancangan Sistem (System Design)

Tahap perancangan sistem merupakan fase kedua dalam model _Waterfall_ yang bertujuan untuk menerjemahkan kebutuhan yang telah dianalisis pada sub-bab 3.1 ke dalam bentuk rancangan arsitektur perangkat lunak yang terstruktur. Perancangan sistem ini meliputi pemodelan perilaku sistem menggunakan diagram UML (_Unified Modeling Language_), perancangan struktur basis data, serta perancangan antarmuka pengguna (_user interface_). Hasil perancangan ini nantinya menjadi acuan utama (_blueprint_) pada tahap implementasi (_coding_).

#### 3.2.1 Use Case Diagram

_Use Case Diagram_ digunakan untuk menggambarkan interaksi antara aktor (pengguna) dengan sistem secara fungsional. Diagram ini memetakan seluruh fitur yang dapat diakses oleh masing-masing aktor sesuai dengan kebutuhan fungsional yang telah didefinisikan pada Tabel 3.1. Untuk memberikan kejelasan visual dan menghindari kerumitan hubungan garis, rancangan _Use Case Diagram_ pada aplikasi SekosWeb dibagi menjadi dua bagian terpisah berdasarkan aktor pengguna:

**a. Use Case Diagram — Pengunjung (Guest)**

_Use Case Diagram_ untuk pengunjung menggambarkan hak akses terbatas sebelum pengguna melakukan otentikasi. Pengunjung hanya dapat melakukan registrasi, masuk ke sistem (login), melihat halaman utama, dan melihat detail resep publik.

```plantuml
@startuml
left to right direction
skinparam packageStyle rectangle
skinparam actorStyle stickman

skinparam actor {
    BackgroundColor #f59e0b
    BorderColor #d97706
    FontColor #000000
}

actor "<<Guest>>\nPengunjung\n(Guest)" as Guest

rectangle "Sistem SekosWeb (Sisi Pengunjung)" {
    usecase "Registrasi Akun" as UC1
    usecase "Login" as UC2
    usecase "Lihat Halaman Utama" as UC3
    usecase "Lihat Detail Resep Publik" as UC4
}

Guest --> UC1
Guest --> UC2
Guest --> UC3
Guest --> UC4
@enduml
```

<p align="center">
  <b>Gambar 3.2</b> <i>Use Case Diagram</i> — Pengunjung (Guest)
</p>

Berdasarkan Gambar 3.2, terdapat 4 (empat) _use case_ yang dapat diakses oleh aktor Pengunjung (_Guest_) sebelum masuk ke dalam sistem. Penjelasan fungsional dari masing-masing _use case_ tersebut adalah sebagai berikut:

1. **Registrasi Akun (UC1)**: Fungsionalitas yang memungkinkan pengunjung untuk mendaftarkan akun baru ke dalam sistem dengan mengisikan nama, email, dan kata sandi.
2. **Login (UC2)**: Fungsionalitas yang memungkinkan pengunjung masuk ke dalam sistem menggunakan akun terdaftar untuk memperoleh hak akses sebagai Mahasiswa Indekos.
3. **Lihat Halaman Utama (UC3)**: Fungsionalitas yang memungkinkan pengunjung mengakses halaman utama (_welcome page_) aplikasi SekosWeb yang berisi pengenalan fitur.
4. **Lihat Detail Resep Publik (UC4)**: Fungsionalitas yang memungkinkan pengunjung untuk membaca resep masakan secara terperinci (bahan, langkah, estimasi biaya) yang telah dibagikan secara terbuka oleh komunitas.

**b. Use Case Diagram — Mahasiswa Indekos (Authenticated User)**

_Use Case Diagram_ untuk Mahasiswa Indekos menggambarkan seluruh hak akses penuh setelah melakukan otentikasi ke dalam sistem, termasuk berinteraksi dengan API eksternal (_Gemini API_).

```plantuml
@startuml
left to right direction
skinparam packageStyle rectangle
skinparam actorStyle stickman

skinparam actor {
    BackgroundColor #2563eb
    BorderColor #1d4ed8
    FontColor #000000
}

skinparam component {
    BackgroundColor #10b981
    BorderColor #059669
    FontColor #ffffff
}

actor "<<User>>\nMahasiswa Indekos\n(Authenticated User)" as User

component "Layanan AI Generatif\n(Gemini API)" as AI

rectangle "Sistem SekosWeb (Sisi Mahasiswa Indekos)" {
    usecase "Logout" as UC1
    usecase "Reset Password" as UC2
    usecase "Susun Rencana\nMakan Mingguan" as UC3
    usecase "Generate Resep\nDari Bahan Sisa" as UC4
    usecase "Preview dan\nSimpan Resep AI" as UC5
    usecase "Buat Resep Kustom" as UC6
    usecase "Edit Resep Kustom" as UC7
    usecase "Hapus Resep Kustom" as UC8
    usecase "Lihat Katalog\nResep Komunitas" as UC9
    usecase "Simpan Resep\nke Favorit" as UC10
    usecase "Hapus Resep\nDari Favorit" as UC11
}

User --> UC1
User --> UC2
User --> UC3
User --> UC4
User --> UC5
User --> UC6
User --> UC7
User --> UC8
User --> UC9
User --> UC10
User --> UC11

UC3 --> AI : Generate Meal Plan
UC4 --> AI : Generate Recipe
@enduml
```

<p align="center">
  <b>Gambar 3.3</b> <i>Use Case Diagram</i> — Mahasiswa Indekos (Authenticated User)
</p>

Berdasarkan Gambar 3.3, setelah masuk ke dalam sistem, aktor Mahasiswa Indekos memiliki akses ke 11 (sebelas) _use case_ utama. Penjelasan fungsional dari masing-masing _use case_ tersebut adalah sebagai berikut:

1. **Logout (UC1)**: Fungsionalitas untuk keluar dari akun pengguna dan menutup sesi aktif demi keamanan akun.
2. **Reset Password (UC2)**: Fungsionalitas untuk melakukan perubahan kata sandi lama atau memulihkan akses akun apabila pengguna lupa kata sandi.
3. **Susun Rencana Makan Mingguan (UC3)**: Fungsionalitas untuk menginputkan besaran batas anggaran mingguan (_weekly budget_), yang selanjutnya sistem akan mengirimkan permintaan ke Gemini API untuk menghasilkan rekomendasi rencana makan selama 7 hari (pagi, siang, dan malam).
4. **Generate Resep Dari Bahan Sisa (UC4)**: Fungsionalitas untuk memilih bahan makanan sisa yang tersedia di indekos dan alat masak yang dimiliki untuk meminta Gemini API merekomendasikan resep masakan kreatif yang sesuai.
5. **Preview dan Simpan Resep AI (UC5)**: Fungsionalitas untuk meninjau detail resep masakan hasil keluaran Gemini API dan memberikan pilihan untuk menyimpannya ke dalam basis data sistem.
6. **Buat Resep Kustom (UC6)**: Fungsionalitas untuk menulis dan mempublikasikan resep masakan kreasi pengguna sendiri agar dapat dibaca oleh komunitas pengguna lainnya.
7. **Edit Resep Kustom (UC7)**: Fungsionalitas untuk mengubah isi data resep masakan kustom yang pernah dibuat dan dipublikasikan sebelumnya.
8. **Hapus Resep Kustom (UC8)**: Fungsionalitas untuk menghapus resep masakan kustom dari daftar resep buatan pribadi.
9. **Lihat Katalog Resep Komunitas (UC9)**: Fungsionalitas untuk menjelajahi dan mencari resep-resep masakan yang dibagikan secara terbuka oleh sesama mahasiswa indekos.
10. **Simpan Resep ke Favorit (UC10)**: Fungsionalitas untuk menandai resep masakan (baik resep AI maupun resep komunitas) ke dalam daftar favorit (_bookmark_) untuk diakses kembali dengan cepat.
11. **Hapus Resep Dari Favorit (UC11)**: Fungsionalitas untuk membatalkan tanda favorit dan mengeluarkan resep dari daftar bookmark pribadi.

Berdasarkan Gambar 3.2, aktor **Pengunjung (Guest)** memiliki akses terbatas hanya untuk melihat halaman utama, membaca detail resep publik, serta melakukan registrasi dan login. Setelah melakukan otentikasi dan masuk ke sistem seperti ditunjukkan pada Gambar 3.3, pengguna menjadi **Mahasiswa Indekos (Authenticated User)** dan mendapatkan akses penuh ke seluruh fitur inti aplikasi, termasuk mengelola resep kustom, memfavoritkan resep, serta menyusun rencana makan dan resep pintar berbasis kecerdasan buatan melalui integrasi dengan **Gemini API**.

#### 3.2.2 Activity Diagram

_Activity Diagram_ menggambarkan alur aktivitas dari suatu proses bisnis secara berurutan. Berikut disajikan _Activity Diagram_ untuk tiga proses utama pada aplikasi SekosWeb.

**a. Activity Diagram — Generate Rencana Makan Mingguan (Meal Planner)**

```plantuml
@startuml
skinparam linetype ortho
skinparam ActivityBackgroundColor #ffffff
skinparam ActivityBorderColor #2563eb
skinparam ActivityFontColor #000000
skinparam DiamondBackgroundColor #ffffff
skinparam DiamondBorderColor #f59e0b
skinparam ArrowColor #333333

|Pengguna (User)|
start
:Membuka halaman\nMeal Planner;
:Memasukkan anggaran\nmingguan (Rp);
:Menekan tombol\n"Generate Meal Plan";

|Sistem SekosWeb|
if (Validasi Anggaran?) then (Tidak Valid)
  :Menampilkan pesan\nerror validasi;
  detach
else (Valid)
  :Mengirim request\nanggaran ke Gemini API;

  |Gemini API|
  :Memproses dan merancang\nmenu makan 7 hari;

  |Sistem SekosWeb|
  if (Respon API?) then (Gagal)
    :Menampilkan pesan\nerror koneksi;
    detach
  else (Berhasil)
    :Menyimpan data\nrencana makan ke database;
    :Menampilkan rencana\nmakan 7 hari;

    |Pengguna (User)|
    :Melihat rencana\nmakan 7 hari;
    stop
  endif
endif
@enduml
```

<p align="center">
  <b>Gambar 3.4</b> <i>Activity Diagram</i> — Generate Rencana Makan Mingguan
</p>

Berdasarkan Gambar 3.4, alur aktivitas proses penyusunan rencana makan mingguan dibagi menjadi 3 (tiga) peran/swimlane yaitu Pengguna, Sistem SekosWeb, dan Gemini API. Penjelasan langkah-langkah alurnya adalah sebagai berikut:

1. **Pengguna**: Membuka halaman _Meal Planner_, memasukkan anggaran belanja makanan mingguan mereka dalam Rupiah, lalu menekan tombol _Generate_.
2. **Sistem SekosWeb**: Menerima input anggaran dan melakukan validasi kelayakan data. Jika tidak valid, sistem menampilkan pesan error validasi dan alur berhenti/kembali.
3. **Sistem SekosWeb**: Jika valid, sistem mengirimkan request parameter anggaran ke pihak external Gemini API.
4. **Gemini API**: Menerima parameter anggaran, memproses perancangan menu makan hemat dan bergizi 7 hari, lalu mengirimkan kembali data respon tersebut ke sistem.
5. **Sistem SekosWeb**: Menerima respon dari API. Jika koneksi gagal, sistem menampilkan pesan error koneksi dan alur berakhir. Jika sukses, sistem memproses data, menyimpannya ke database, dan merender tampilan di halaman web.
6. **Pengguna**: Menerima dan melihat tampilan rencana menu makan 7 hari yang telah dihasilkan.

**b. Activity Diagram — Generate Resep Pintar dari Bahan Sisa**

```plantuml
@startuml
skinparam linetype ortho
skinparam ActivityBackgroundColor #ffffff
skinparam ActivityBorderColor #2563eb
skinparam ActivityFontColor #000000
skinparam DiamondBackgroundColor #ffffff
skinparam DiamondBorderColor #f59e0b
skinparam ArrowColor #333333

|Pengguna (User)|

start

:Membuka halaman\nGenerator Resep;

:Memilih bahan makanan sisa\nyang tersedia;

:Memilih jenis\nalat masak;

:Menekan tombol\n"Generate Resep";

|Sistem SekosWeb|

if (Validasi Pilihan\nBahan?) then (Tidak Valid)

  :Menampilkan pesan error\n(minimal 1 bahan);

  detach

else (Valid)

  :Mengirim request\nbahan dan alat masak\nke Gemini API;

  |Gemini API|

  :Memproses data dan\nmenghasilkan rekomendasi resep;

  |Sistem SekosWeb|

  if (Respon API?) then (Gagal)

    :Menampilkan\npesan error;

    detach

  else (Berhasil)

    :Menampilkan preview\nresep hasil AI;

    |Pengguna (User)|

    if (Simpan resep?) then (Tidak)

      :Kembali ke halaman utama\natau generate ulang;

      stop

    else (Ya)

      |Sistem SekosWeb|

      :Menyimpan resep\nke database;

      :Redirect ke halaman\ndetail resep;

      |Pengguna (User)|

      :Melihat detail resep\nyang berhasil disimpan;

      stop

    endif

  endif

endif

@enduml
```

<p align="center">
  <b>Gambar 3.5</b> <i>Activity Diagram</i> — Generate Resep Pintar dari Bahan Sisa
</p>

Berdasarkan Gambar 3.5, alur aktivitas proses rekomendasi resep pintar dari bahan sisa dibagi menjadi 3 (tiga) swimlane yaitu Pengguna, Sistem SekosWeb, dan Gemini API. Penjelasan langkah-langkah alurnya adalah sebagai berikut:

1. **Pengguna**: Membuka halaman generator resep, memilih bahan makanan sisa yang tersedia di indekos, memilih jenis alat masak yang dimiliki (misal _rice cooker_), lalu menekan tombol _Generate_.
2. **Sistem SekosWeb**: Melakukan validasi input. Sistem mewajibkan minimal memilih satu bahan makanan. Jika kosong, sistem memunculkan pesan error dan alur berakhir.
3. **Sistem SekosWeb**: Jika valid, sistem mengirimkan data bahan dan alat masak ke pihak external Gemini API.
4. **Gemini API**: Menerima request, memproses formulasi resep kreatif instan berbasis AI, lalu mengirimkan hasilnya kembali ke sistem.
5. **Sistem SekosWeb**: Menangani respon API. Jika gagal, menampilkan pesan error. Jika berhasil, sistem menyajikan _preview_ (pratinjau) resep masakan di layar pengguna.
6. **Pengguna**: Membaca hasil pratinjau resep. Pengguna diberi pilihan untuk menyimpan resep ke database atau membatalkannya. Jika dibatalkan, alur berhenti.
7. **Sistem SekosWeb & Pengguna**: Jika pengguna memilih opsi simpan, sistem menyimpan resep tersebut ke database, melakukan _redirect_, dan pengguna dapat melihat detail resep yang telah disimpan pada daftar resep favorit pribadi.

**c. Activity Diagram — Membuat dan Membagikan Resep Kustom**

```plantuml
@startuml
skinparam linetype ortho
skinparam ActivityBackgroundColor #ffffff
skinparam ActivityBorderColor #2563eb
skinparam ActivityFontColor #000000
skinparam DiamondBackgroundColor #ffffff
skinparam DiamondBorderColor #f59e0b
skinparam ArrowColor #333333

|Pengguna (User)|
start
:Membuka halaman\n"Buat Resep Baru";
:Mengisi formulir resep\n(judul, bahan, langkah, dll);
:Mengunggah foto resep\n(opsional);
:Menekan tombol\n"Publikasikan";

|Sistem SekosWeb|
if (Validasi Formulir?) then (Tidak Valid)
  :Menampilkan pesan\nerror validasi;
  detach
else (Valid)
  :Menyimpan resep\nke database (is_public = true);
  :Menampilkan resep\ndi katalog komunitas;

  |Pengguna (User)|
  :Melihat resep tampil\ndi katalog komunitas;
  stop
endif
@enduml
```

<p align="center">
  <b>Gambar 3.6</b> <i>Activity Diagram</i> — Membuat dan Membagikan Resep Kustom
</p>

Berdasarkan Gambar 3.6, alur aktivitas pembuatan resep secara manual oleh pengguna (tanpa AI) dibagi menjadi 2 (dua) swimlane yaitu Pengguna dan Sistem SekosWeb. Penjelasan alurnya adalah sebagai berikut:

1. **Pengguna**: Membuka halaman pembuatan resep baru, mengisi formulir lengkap (judul, bahan, langkah-langkah, estimasi biaya, waktu, alat masak), mengunggah foto resep (opsional), lalu menekan tombol _Publikasikan_.
2. **Sistem SekosWeb**: Memvalidasi kelengkapan formulir. Jika ada kolom wajib yang kosong, sistem menampilkan pesan error validasi dan alur berhenti.
3. **Sistem SekosWeb**: Jika valid, sistem menyimpan data resep ke database MySQL dengan status visibilitas publik (`is_public = true`). Sistem kemudian merender data agar tampil pada halaman katalog komunitas.
4. **Pengguna**: Dapat melihat resep buatan sendiri terpajang di halaman katalog komunitas sehingga dapat dibaca oleh pengguna lainnya.

#### 3.2.3 Class Diagram

_Class Diagram_ menggambarkan struktur statis dari kelas-kelas (_classes_) yang membentuk sistem beserta atribut, metode, dan relasi antar kelas. Diagram ini disusun berdasarkan arsitektur MVC (_Model-View-Controller_) yang digunakan oleh _framework_ Laravel. Berikut adalah _Class Diagram_ dari aplikasi SekosWeb:

```plantuml
@startuml
skinparam class {
    BackgroundColor #ffffff
    BorderColor #2563eb
    ArrowColor #333333
    FontColor #000000
    HeaderBackgroundColor #2563eb
    HeaderFontColor #ffffff
}
skinparam linetype ortho

class User {
    +int id
    +string name
    +string email
    +string password
    +datetime email_verified_at
    +string remember_token
    +datetime created_at
    +datetime updated_at
    +recipes() : HasMany<Recipe>
    +savedRecipes() : BelongsToMany<Recipe>
    +mealPlans() : HasMany<MealPlan>
}

class Recipe {
    +int id
    +string title
    +text description
    +json ingredients
    +json steps
    +int estimated_cost
    +int cooking_time
    +string cooking_tool
    +json nutritional_info
    +string image_url
    +boolean is_ai_generated
    +boolean is_public
    +int user_id
    +datetime created_at
    +datetime updated_at
    +user() : BelongsTo<User>
    +savedByUsers() : BelongsToMany<User>
}

class SavedRecipe {
    +int id
    +int user_id
    +int recipe_id
    +datetime created_at
    +datetime updated_at
    +user() : BelongsTo<User>
    +recipe() : BelongsTo<Recipe>
}

class MealPlan {
    +int id
    +int user_id
    +int weekly_budget
    +date start_date
    +json plan_data
    +datetime created_at
    +datetime updated_at
    +user() : BelongsTo<User>
}

User "1" --> "0..*" Recipe : creates
User "1" --> "0..*" MealPlan : generates
User "1" --> "0..*" SavedRecipe : bookmarks
SavedRecipe "0..*" --> "1" Recipe : references
@enduml
```

<p align="center">
  <b>Gambar 3.7</b> <i>Class Diagram</i> Aplikasi SekosWeb
</p>

Berdasarkan Gambar 3.7, sistem terdiri dari empat kelas utama. Kelas **User** memiliki relasi _one-to-many_ terhadap kelas **Recipe** (seorang pengguna dapat membuat banyak resep) dan kelas **MealPlan** (seorang pengguna dapat memiliki banyak rencana makan). Kelas **SavedRecipe** berfungsi sebagai tabel pivot (_junction table_) yang menghubungkan relasi _many-to-many_ antara **User** dan **Recipe** untuk fitur simpan favorit.

#### 3.2.4 Struktur Navigasi (Sitemap)

Struktur navigasi menggambarkan arsitektur informasi dan peta situs (_sitemap_) dari aplikasi SekosWeb. Struktur ini mendefinisikan hubungan hierarki antarpágina serta alur perpindahan (_flow_) pengguna dari satu halaman ke halaman lainnya. Struktur navigasi dibagi berdasarkan status otentikasi pengguna untuk memastikan batasan akses fitur publik dan terproteksi berjalan dengan benar. Struktur navigasi aplikasi SekosWeb disajikan pada Gambar 3.8 berikut:

```plantuml
@startmindmap
left to right direction

skinparam mindmap {
    BackgroundColor<<guest>> #f59e0b
    BackgroundColor<<user>> #2563eb
    BackgroundColor<<both>> #10b981
    FontColor<<guest>> #000000
    FontColor<<user>> #ffffff
    FontColor<<both>> #ffffff
}

* Welcome Page\n(Landing Page) <<both>>
** Registrasi Akun <<guest>>
** Login <<guest>>
*** Lupa Password <<guest>>
*** Reset Password <<guest>>
** Detail Resep Publik <<both>>
** Dashboard\n(Menu Navigasi Utama) <<user>>
*** Rencana Makan\n(Meal Planner) <<user>>
**** Tampilan Rencana Makan 7 Hari <<user>>
**** Hapus Rencana Makan <<user>>
*** Generator Resep AI <<user>>
**** Hasil Preview Resep AI <<user>>
***** Simpan Resep AI <<user>>
*** Katalog Resep Komunitas <<user>>
**** Detail Resep Komunitas <<user>>
***** Simpan ke Favorit <<user>>
*** Resep Saya\n(My Recipes) <<user>>
**** Buat Resep Baru <<user>>
**** Edit Resep <<user>>
**** Hapus Resep <<user>>
*** Resep Favorit\n(Favorites) <<user>>
**** Detail Resep Favorit <<user>>
**** Hapus dari Favorit <<user>>
*** Logout <<user>>

@endmindmap
```

<p align="center">
  <b>Gambar 3.8</b> Struktur Navigasi Aplikasi SekosWeb
</p>

Berdasarkan Gambar 3.8, halaman utama (_Welcome Page_) bertindak sebagai pintu masuk utama yang dapat diakses oleh semua pengguna. Pengunjung yang belum terotentikasi (_Guest_) hanya dapat mengakses halaman registrasi, login, lupa password, reset password, dan detail resep publik. Setelah pengguna melakukan login dan masuk sebagai Mahasiswa Indekos (_Authenticated User_), navigasi akan diarahkan ke _Dashboard_ utama yang membuka akses penuh ke menu navigasi utama, meliputi generator rencana makan (_Meal Planner_), generator resep AI, katalog resep komunitas, pengelolaan resep kustom pribadi (_Resep Saya_), serta daftar resep favorit.

#### 3.2.5 Perancangan Basis Data

Perancangan basis data dilakukan berdasarkan _Class Diagram_ yang telah dirancang pada sub-bab 3.2.3. Basis data yang digunakan adalah MySQL dengan nama database `sekosweb`. Berikut adalah struktur tabel-tabel yang digunakan:

> [!TIP]
> **Salinan Spreadsheet untuk Word/Excel**: Untuk mempermudah proses penyalinan (_copy-paste_) struktur tabel ke dalam Microsoft Word tanpa merusak formatnya, Anda dapat langsung membuka berkas spreadsheet [perancangan_basis_data.xlsx](file:///c:/xampp/htdocs/laravel/sekosweb/docs/perancangan_basis_data.xlsx) yang telah disediakan di direktori `docs/` ini. Setiap tabel tersusun dalam lembar (_sheet_) terpisah yang sudah diformat dengan rapi.

**a. Tabel `users`**

<p align="center"><b>Tabel 3.2</b> Struktur Tabel <code>users</code></p>

| No. | Nama Kolom        | Tipe Data            | Keterangan                      |
| :-- | :---------------- | :------------------- | :------------------------------ |
| 1   | id                | BIGINT (PK)          | _Primary key_, _auto increment_ |
| 2   | name              | VARCHAR(255)         | Nama lengkap pengguna           |
| 3   | email             | VARCHAR(255), UNIQUE | Alamat email (unik)             |
| 4   | email_verified_at | TIMESTAMP, NULL      | Waktu verifikasi email          |
| 5   | password          | VARCHAR(255)         | Kata sandi ter-_hash_ (Bcrypt)  |
| 6   | remember_token    | VARCHAR(100), NULL   | Token "ingat saya"              |
| 7   | created_at        | TIMESTAMP            | Waktu pembuatan akun            |
| 8   | updated_at        | TIMESTAMP            | Waktu pembaruan terakhir        |

**b. Tabel `recipes`**

<p align="center"><b>Tabel 3.3</b> Struktur Tabel <code>recipes</code></p>

| No. | Nama Kolom       | Tipe Data              | Keterangan                             |
| :-- | :--------------- | :--------------------- | :------------------------------------- |
| 1   | id               | BIGINT (PK)            | _Primary key_, _auto increment_        |
| 2   | title            | VARCHAR(255)           | Judul resep                            |
| 3   | description      | TEXT, NULL             | Deskripsi singkat resep                |
| 4   | ingredients      | JSON                   | Daftar bahan masakan (format array)    |
| 5   | steps            | JSON                   | Langkah-langkah memasak (format array) |
| 6   | estimated_cost   | INTEGER                | Estimasi biaya masak (dalam Rupiah)    |
| 7   | cooking_time     | INTEGER                | Durasi memasak (dalam menit)           |
| 8   | cooking_tool     | VARCHAR(255)           | Alat masak yang digunakan              |
| 9   | nutritional_info | JSON, NULL             | Informasi gizi (opsional)              |
| 10  | image_url        | VARCHAR(255), NULL     | URL gambar resep                       |
| 11  | is_ai_generated  | BOOLEAN                | Penanda resep buatan AI                |
| 12  | is_public        | BOOLEAN                | Penanda resep publik/komunitas         |
| 13  | user_id          | BIGINT (FK) → users.id | _Foreign key_ ke tabel users           |
| 14  | created_at       | TIMESTAMP              | Waktu pembuatan resep                  |
| 15  | updated_at       | TIMESTAMP              | Waktu pembaruan terakhir               |

**c. Tabel `saved_recipes`**

<p align="center"><b>Tabel 3.4</b> Struktur Tabel <code>saved_recipes</code></p>

| No. | Nama Kolom | Tipe Data                | Keterangan                      |
| :-- | :--------- | :----------------------- | :------------------------------ |
| 1   | id         | BIGINT (PK)              | _Primary key_, _auto increment_ |
| 2   | user_id    | BIGINT (FK) → users.id   | _Foreign key_ ke tabel users    |
| 3   | recipe_id  | BIGINT (FK) → recipes.id | _Foreign key_ ke tabel recipes  |
| 4   | created_at | TIMESTAMP                | Waktu penyimpanan               |
| 5   | updated_at | TIMESTAMP                | Waktu pembaruan                 |

**d. Tabel `meal_plans`**

<p align="center"><b>Tabel 3.5</b> Struktur Tabel <code>meal_plans</code></p>

| No. | Nama Kolom    | Tipe Data              | Keterangan                               |
| :-- | :------------ | :--------------------- | :--------------------------------------- |
| 1   | id            | BIGINT (PK)            | _Primary key_, _auto increment_          |
| 2   | user_id       | BIGINT (FK) → users.id | _Foreign key_ ke tabel users             |
| 3   | weekly_budget | INTEGER                | Anggaran makan mingguan (dalam Rupiah)   |
| 4   | start_date    | DATE                   | Tanggal mulai rencana makan              |
| 5   | plan_data     | JSON                   | Data rencana makan 7 hari (format array) |
| 6   | created_at    | TIMESTAMP              | Waktu pembuatan                          |
| 7   | updated_at    | TIMESTAMP              | Waktu pembaruan                          |

#### 3.2.6 Perancangan Antarmuka Pengguna (User Interface Design)

Tahap perancangan antarmuka pengguna bertujuan untuk menerjemahkan kebutuhan fungsional dan diagram alur aktivitas ke dalam rancangan visual halaman aplikasi SekosWeb. Desain antarmuka dirancang dengan mengutamakan prinsip kemudahan penggunaan (_usability_), konsistensi elemen visual, kejelasan navigasi, dan antarmuka yang responsif (_responsive design_) menggunakan _utility-first CSS framework_ yaitu Tailwind CSS. Rancangan tata letak (_layout_) halaman-halaman utama dalam aplikasi SekosWeb dijabarkan secara rinci sebagai berikut:

##### 3.2.6.1 Halaman Utama (Welcome / Landing Page)

<p align="center">
  <img src="images/wf_landing.png" alt="Prototype Halaman Utama" width="600px">
  <br>
  <small><b>Gambar 3.9</b> Prototype Halaman Utama (Welcome / Landing Page)</small>
</p>

Halaman utama merupakan gerbang pertama aplikasi yang dapat diakses baik oleh Pengunjung (_Guest_) maupun Mahasiswa Indekos yang sudah masuk. Halaman ini dirancang dengan pembagian komponen sebagai berikut:

1. **Header/Navigation Bar**: Bagian atas halaman berisi logo aplikasi "SekosWeb" di sebelah kiri. Pada bagian kanan terdapat navigasi untuk menu publik (Katalog Komunitas) dan tombol akses otentikasi. Jika status adalah Pengunjung, tombol yang tampil adalah "Login" dan "Daftar". Jika status adalah Mahasiswa Indekos Terotentikasi, tombol akan berubah menjadi "Dashboard" dan "Logout".
2. **Hero Section**: Bagian tengah atas yang berfungsi menarik perhatian pengguna, berisi judul utama (_heading_) promosi aplikasi, sub-judul penjelasan singkat, serta tombol panggilan aksi (_Call-To-Action_) "Mulai Sekarang" yang mengarah ke halaman pendaftaran.
3. **Resep Pilihan Komunitas**: Bagian tengah bawah yang menyajikan daftar kartu resep (_recipe cards_) terpopuler yang dibagikan oleh komunitas. Setiap kartu resep menampilkan gambar makanan, judul resep, estimasi biaya, waktu memasak, dan nama pembuatnya. Pengguna dapat mengeklik kartu tersebut untuk melihat detail resep secara penuh.
4. **Footer**: Bagian paling bawah yang berisi informasi hak cipta aplikasi SekosWeb dan tautan media sosial.

##### 3.2.6.2 Halaman Otentikasi (Login & Register)

<p align="center">
  <img src="images/wf_auth.png" alt="Prototype Halaman Otentikasi" width="600px">
  <br>
  <small><b>Gambar 3.10</b> Prototype Halaman Otentikasi (Login & Register)</small>
</p>

Halaman otentikasi berfungsi sebagai jembatan bagi pengunjung untuk mendaftarkan akun dan masuk ke dalam sistem. Kedua halaman ini dirancang dengan tema minimalis terpusat (_centered box layout_):

1. **Form Login**: Menyediakan kotak masukan terpusat yang terdiri dari judul form "Masuk ke SekosWeb", kolom input email, kolom input kata sandi (_password_), checkbox "Ingat Saya", tombol aksi utama "Masuk", serta tautan bantuan "Lupa Kata Sandi?" dan "Belum punya akun? Daftar".
2. **Form Register**: Menyediakan kotak masukan yang terdiri dari judul form "Buat Akun Baru", kolom input nama lengkap, kolom input email, kolom input kata sandi (_password_), kolom input konfirmasi kata sandi, tombol aksi utama "Daftar", serta tautan "Sudah memiliki akun? Masuk".
3. **Validasi dan Error Handling**: Kedua form dilengkapi dengan area notifikasi berwarna merah di bagian atas form untuk menampilkan pesan kesalahan validasi (misalnya format email salah atau kata sandi terlalu pendek).

##### 3.2.6.3 Halaman Dashboard & Katalog Komunitas

<p align="center">
  <img src="images/wf_dashboard.png" alt="Prototype Halaman Dashboard" width="600px">
  <br>
  <small><b>Gambar 3.11</b> Prototype Halaman Dashboard & Katalog Komunitas</small>
</p>

Dashboard merupakan halaman beranda utama bagi Mahasiswa Indekos setelah berhasil masuk ke sistem, sedangkan Katalog Komunitas adalah pusat pencarian resep publik. Tata letak dirancang menggunakan struktur tata letak aplikasi modern (_App Layout_):

1. **Sidebar Navigation**: Terletak di sisi kiri halaman, berisi menu navigasi utama yaitu Dashboard, _Meal Planner_, Generator Resep, Resep Saya, Resep Favorit, dan tombol Keluar (_Logout_). Sidebar ini bersifat responsif dan dapat disembunyikan pada layar perangkat seluler.
2. **Content Area**: Terletak di sebelah kanan sidebar sebagai area konten dinamis. Pada beranda Dashboard, area ini menyajikan kartu ringkasan cepat berisi jumlah resep favorit, status rencana makan aktif, dan ucapan selamat datang personal.
3. **Katalog Komunitas**: Pada menu Katalog Komunitas, _content area_ menampilkan kolom pencarian (_search bar_) resep di bagian atas, tombol penyaring (_filter_) berdasarkan bahan atau alat masak, dan kisi-kisi grid yang menampilkan kartu resep komunitas. Pengguna dapat mengeklik ikon bookmark pada kartu untuk menyimpan resep ke favorit mereka.

##### 3.2.6.4 Halaman Generator Rencana Makan (Meal Planner)

<p align="center">
  <img src="images/wf_mealplanner.png" alt="Prototype Halaman Meal Planner" width="600px">
  <br>
  <small><b>Gambar 3.12</b> Prototype Halaman Generator Rencana Makan (Meal Planner)</small>
</p>

Halaman ini digunakan oleh mahasiswa indekos untuk menyusun jadwal makan mingguan otomatis berdasarkan batas anggaran keuangan mereka:

1. **Form Input Anggaran**: Terletak di bagian atas area konten utama, berisi formulir masukan berupa kolom angka untuk mengisi batas anggaran belanja makanan selama satu minggu dalam satuan Rupiah (Rp) dan tombol aksi "Generate Rencana Makan".
2. **Loading State Overlay**: Menyediakan indikator animasi pemrosesan (_loading spinner_) saat sistem sedang mengirimkan data dan menunggu respon dari Gemini API.
3. **Tampilan Jadwal Makan 7 Hari**: Jika pemrosesan berhasil, sistem menampilkan tata letak tabel atau kartu grid 7 hari (Senin hingga Minggu). Setiap hari dibagi menjadi 3 baris waktu makan (Makan Pagi, Makan Siang, Makan Malam) lengkap dengan nama menu masakan, estimasi biaya perporsi, dan ringkasan total pengeluaran kumulatif selama seminggu untuk membandingkannya dengan anggaran awal.
4. **Aksi Penghapusan**: Tombol "Hapus Rencana Makan" di bagian bawah untuk menghapus data rencana aktif dan kembali ke form input anggaran.

##### 3.2.6.5 Halaman Generator Resep AI dari Bahan Sisa

<p align="center">
  <img src="images/wf_generator.png" alt="Prototype Halaman Generator Resep AI" width="600px">
  <br>
  <small><b>Gambar 3.13</b> Prototype Halaman Generator Resep AI dari Bahan Sisa</small>
</p>

Halaman ini berfungsi asisten memasak pintar yang memproses bahan sisa menjadi resep makanan kreatif:

1. **Panel Pemilihan Bahan (Checkbox Grid)**: Menampilkan daftar bahan makanan yang umum dimiliki anak kos (misal: telur, mie instan, nasi, bawang, cabai, tempe) dalam format grid checkbox. Pengguna cukup mencentang bahan-bahan sisa yang tersedia.
2. **Dropdown Alat Masak**: Pilihan daftar alat masak yang dimiliki (misal: _Rice Cooker_, Kompor, Wajan, Panci, Microwave) dalam bentuk menu pilihan (_dropdown_).
3. **Tombol Generate**: Tombol utama berwarna hijau "Cari Resep Pintar" untuk mengirimkan pilihan bahan dan alat ke Gemini API.
4. **Preview Hasil Rekomendasi AI**: Menampilkan hasil keluaran resep secara detail di bagian bawah, mencakup nama resep rekomendasi, estimasi total biaya bahan, durasi memasak, alat yang digunakan, daftar bahan lengkap, dan instruksi langkah-langkah memasak secara berurutan.
5. **Tombol Simpan / Batal**: Di bawah pratinjau resep, terdapat tombol "Simpan ke Resep Saya" untuk menyimpan resep ke database pribadi, dan tombol "Batal / Buat Ulang" untuk kembali ke pemilihan bahan.

##### 3.2.6.6 Halaman Pengelolaan Resep Kustom (Resep Saya)

<p align="center">
  <img src="images/wf_custom.png" alt="Prototype Halaman Resep Saya" width="600px">
  <br>
  <small><b>Gambar 3.14</b> Prototype Halaman Pengelolaan Resep Kustom (Resep Saya)</small>
</p>

Halaman ini memfasilitasi pengguna untuk mencatat dan mengedit resep buatan mereka sendiri:

1. **Daftar Resep Saya**: Menampilkan daftar resep yang pernah dibuat secara pribadi dalam bentuk tabel atau kartu dengan tombol aksi cepat "Edit" dan "Hapus". Terdapat juga tombol utama "Buat Resep Baru" di bagian pojok kanan atas.
2. **Form Input Resep Baru / Edit**: Formulir pengisian data resep yang terdiri dari kolom input judul resep, teks deskripsi resep, area teks untuk bahan masakan (satu bahan per baris), area teks untuk langkah pembuatan (satu langkah per baris), input angka estimasi biaya bahan, input angka durasi waktu memasak, dropdown pilihan alat masak utama, dan opsi tombol radio untuk membagikan resep ke komunitas (_is_public = true/false_).
3. **Unggah Foto Resep**: Kotak masukan drag-and-drop untuk mengunggah gambar resep (opsional).
4. **Tombol Simpan / Publikasikan**: Tombol di bagian bawah form untuk menyimpan data resep ke dalam database.

##### 3.2.6.7 Halaman Daftar Resep Favorit (Bookmark)

<p align="center">
  <img src="images/wf_favorites.png" alt="Prototype Halaman Resep Favorit" width="600px">
  <br>
  <small><b>Gambar 3.15</b> Prototype Halaman Daftar Resep Favorit (Bookmark)</small>
</p>

Halaman ini menyajikan resep-resep pilihan yang telah disimpan oleh pengguna untuk dimasak kembali di lain waktu:

1. **Kisi-Kisi Kartu Resep Favorit**: Menampilkan daftar seluruh resep yang ditandai oleh pengguna (baik resep hasil generate AI yang disimpan maupun resep komunitas). Setiap kartu dilengkapi dengan tombol penunjuk kategori "Resep AI" atau "Resep Komunitas".
2. **Aksi Cepat Hapus Bookmark**: Setiap kartu resep favorit dilengkapi dengan tombol ikon tempat sampah atau tombol "Hapus dari Favorit" di pojok kartu, yang memungkinkan pengguna menghapus resep tersebut dari daftar favorit secara instan tanpa perlu masuk ke detail resep terlebih dahulu.

### 3.3 Tahap Implementasi (Implementation)

Tahap implementasi merupakan fase ketiga dalam model _Waterfall_ di mana rancangan sistem, basis data, dan antarmuka pengguna diterjemahkan ke dalam kode program yang siap dijalankan. Tahap implementasi pada pengembangan aplikasi SekosWeb didokumentasikan secara rinci sebagai berikut:

#### 3.3.1 Struktur Direktori Proyek (Directory Structure)
Aplikasi SekosWeb dibangun menggunakan kerangka kerja (_framework_) Laravel yang memiliki struktur direktori modular. Berikut adalah folder utama yang dikonfigurasi dan dikembangkan:
1. `app/Http/Controllers/`: Berisi berkas pengendali logika aplikasi, seperti `AuthController.php` (autentikasi pengguna), `RecipeController.php` (manajemen katalog resep dan generator resep AI), serta `MealPlannerController.php` (penyusunan rencana makan mingguan).
2. `app/Models/`: Berisi berkas representasi tabel basis data sebagai objek (Eloquent Model), yaitu `User.php`, `Recipe.php`, `SavedRecipe.php`, dan `MealPlan.php`.
3. `app/Services/`: Berisi layanan pembantu (_service layer_), khususnya `GeminiService.php` yang menangani koneksi dan pemrosesan kueri (_prompting_) ke Gemini API Google.
4. `database/migrations/`: Berisi berkas skema pembuatan tabel MySQL untuk menjamin konsistensi basis data.
5. `resources/views/`: Berisi berkas antarmuka pengguna berbasis mesin templat Blade Laravel.
6. `routes/web.php`: Berisi berkas pendaftaran rute (_routing_) URL untuk mengarahkan permintaan HTTP pengguna ke pengendali (_Controller_) yang tepat.

#### 3.3.2 Implementasi Basis Data (Database Migration)
Semua rancangan tabel basis data pada sub-bab perancangan diwujudkan secara riil menggunakan fitur _Database Migration_ bawaan Laravel. Contoh berkas migrasi untuk tabel rencana makan (`meal_plans`) diimplementasikan sebagai berikut:

```php
Schema::create('meal_plans', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->onDelete('cascade');
    $table->integer('weekly_budget');
    $table->date('start_date');
    $table->json('plan_data');
    $table->timestamps();
});
```
Penggunaan tipe data `json` pada kolom `plan_data` memungkinkan penyimpanan data array menu makanan 7 hari hasil dari respon Gemini API secara efisien tanpa memerlukan banyak tabel relasional tambahan (_normalization bypass_).

#### 3.3.3 Implementasi Logika Bisnis (Controller & Service)
Logika bisnis utama SekosWeb dibagi menjadi dua fungsi utama kecerdasan buatan (AI):
1. **Layanan Koneksi Gemini API (`GeminiService`)**: Bertugas melakukan inisialisasi API Key dari berkas konfigurasi `.env`, merumuskan _prompt_ sistem (instruksi peran koki profesional hemat anak kos), mengirimkan data masukan pengguna melalui protokol HTTP POST ke API Google, dan menangani pembersihan format JSON yang dikembalikan sebelum dikirim kembali ke pengendali.
2. **Pengendali Rencana Makan (`MealPlannerController`)**: Mengambil input batas anggaran belanja mingguan dari _view_, meneruskannya ke layanan `GeminiService` untuk diproses AI, memvalidasi hasil kalkulasi agar tidak melebihi anggaran, lalu menyimpannya ke basis data MySQL dengan status login pengguna.

#### 3.3.4 Implementasi Antarmuka (View Blade & Tailwind CSS)
Sisi depan (_front-end_) aplikasi dibangun menggunakan mesin templat Blade Laravel dan ditata menggunakan _utility-first CSS framework_ Tailwind CSS. Layout dasar (_app layout_) dikonfigurasi menggunakan teknik _components_ Blade (`layouts/app.blade.php`) yang memuat navigasi atas (_navbar_) dinamis, ikon penanda halaman, dan memanggil pustaka skrip kompilasi Vite (`@vite(['resources/css/app.css', 'resources/js/app.js'])`).

#### 3.3.5 Potongan Kode Kunci Integrasi Gemini API
Integrasi ke kecerdasan buatan Google Gemini diimplementasikan di dalam `GeminiService.php` dengan memanfaatkan kelas `Http` client bawaan Laravel. Berikut adalah potongan kode penting yang menangani komunikasi API:

```php
protected function callGemini(string $prompt): ?array
{
    if (env('OPENROUTER_API_KEY')) {
        return $this->callOpenRouter($prompt);
    }

    if (!$this->apiKey) {
        Log::error('Gemini API Key is not set.');
        return null;
    }

    try {
        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
        ])->post($this->baseUrl . '?key=' . $this->apiKey, [
            'contents' => [
                [
                    'parts' => [
                        ['text' => $prompt]
                    ]
                ]
            ],
            'generationConfig' => [
                'responseMimeType' => 'application/json'
            ]
        ]);

        if ($response->failed()) {
            Log::error('Gemini API Error: ' . $response->body());
            return null;
        }

        $result = $response->json();
        $text = $result['candidates'][0]['content']['parts'][0]['text'] ?? '';

        // Membersihkan format markdown block jika ada
        $text = preg_replace('/^```json\s*/i', '', $text);
        $text = preg_replace('/```$/', '', $text);
        $text = trim($text);

        return json_decode($text, true);

    } catch (\Exception $e) {
        Log::error('Gemini Service Exception: ' . $e->getMessage());
        return null;
    }
}
```
Metode `callGemini` di atas menggunakan opsi `'responseMimeType' => 'application/json'` di dalam konfigurasi parameter `generationConfig` untuk menjamin bahwa model Gemini mengembalikan respons dalam format struktur JSON murni yang valid untuk mempermudah proses pembacaan data di sisi server.

### 3.4 Tahap Pengujian (Testing)

Tahap pengujian merupakan fase keempat dalam model _Waterfall_ yang bertujuan untuk memverifikasi bahwa seluruh fungsionalitas sistem berjalan dengan benar sesuai spesifikasi kebutuhan dan bebas dari kesalahan fatal (_bug_). Rencana pengujian pada aplikasi SekosWeb dirancang sebagai berikut:

1. **Metode Pengujian**: Pengujian dilakukan menggunakan metode _Black Box Testing_ (Pengujian Kotak Hitam). Metode ini berfokus sepenuhnya pada pengujian fungsionalitas luar sistem (input dan output) tanpa memeriksa struktur kode internal program.
2. **Cakupan Pengujian**: Kasus pengujian (_test cases_) dirancang untuk memverifikasi fungsionalitas kritis aplikasi, meliputi:
    - **Otentikasi Pengguna**: Pengujian validitas form registrasi, login, logout, dan pengiriman tautan reset sandi.
    - **Penyusunan Rencana Makan**: Pengujian keakuratan input anggaran belanja dan keberhasilan penerimaan data menu 7 hari dari Gemini API.
    - **Generator Resep AI**: Pengujian fungsionalitas pilihan bahan sisa dan alat masak, serta penampilan hasil resep AI.
    - **Manajemen Resep Kustom**: Pengujian form input manual, pengunggahan foto resep, penyimpanan ke database, serta operasi _Edit_ dan _Delete_.
    - **Bookmark Resep**: Pengujian fitur simpan favorit dan hapus bookmark dari daftar resep.
3. **Kriteria Kelayakan**: Pengujian dinyatakan berhasil (_passed_) apabila output sistem (misal pesan sukses, perpindahan halaman, penyimpanan data ke database) sesuai dengan hasil yang diharapkan berdasarkan skenario input yang diberikan.

### 3.5 Tahap Penerapan (Deployment / Rilis)

Tahap penerapan merupakan fase kelima dalam model _Waterfall_ di mana aplikasi SekosWeb dipindahkan dari lingkungan pengembangan (_development environment_) lokal menuju lingkungan produksi (_production environment_) agar dapat diakses secara nyata oleh pengguna akhir. Tahap penerapan pada aplikasi SekosWeb dirancang melalui langkah-langkah prosedural berikut:

1. **Persiapan Server**: Mempersiapkan server web (baik menggunakan layanan _web hosting_ Apache lokal via XAMPP untuk keperluan demonstrasi pengujian, maupun menggunakan VPS/_shared hosting_ untuk rilis publik). Server harus memiliki pemaket PHP minimal versi 8.2 dan ekstensi yang dibutuhkan oleh Laravel (seperti ekstensi BCMath, Ctype, XML, OpenSSL, dan PDO MySQL).
2. **Konfigurasi Berkas Lingkungan (`.env`)**: Mengatur konfigurasi berkas `.env` untuk lingkungan produksi. Pengaturan kritis meliputi pengubahan parameter `APP_ENV=production`, mengubah status penelusuran kesalahan menjadi `APP_DEBUG=false` untuk mencegah kebocoran informasi keamanan sistem, serta memasukkan variabel kredensial database produksi dan kunci akses Gemini API produksi (_Gemini API Key_).
3. **Migrasi Basis Data**: Menjalankan perintah migrasi basis data Laravel (`php artisan migrate --force`) pada terminal server untuk mengonstruksi seluruh skema tabel basis data relasional MySQL secara otomatis berdasarkan rancangan model yang telah didefinisikan pada sub-bab perancangan basis data.
4. **Kompilasi Aset Produksi**: Menjalankan alat pemaket aset Vite (`npm run build`) untuk mengompilasi dan mengoptimalkan aset-aset lembar gaya CSS (Tailwind CSS) dan JavaScript agar ukuran berkas lebih kecil (_minified_) dan mempercepat waktu muat halaman saat diakses oleh pengguna.
5. **Konfigurasi Arah Folder (_Document Root_)**: Mengonfigurasi server web Apache atau Nginx agar direktori utama situs mengarah langsung ke folder `/public` dari proyek Laravel. Hal ini penting untuk menjaga agar berkas-berkas penting inti aplikasi Laravel (seperti file konfigurasi `.env`, folder _app_, dan _routes_) tidak dapat diakses secara bebas oleh pengunjung demi alasan keamanan.

### 3.6 Tahap Pemeliharaan (Maintenance)

Tahap pemeliharaan merupakan fase keenam dan terakhir dalam model _Waterfall_ yang dilaksanakan setelah aplikasi berhasil diuji dan diterapkan (_deployed_). Rencana pemeliharaan aplikasi SekosWeb dirancang untuk menjamin kestabilan sistem secara jangka panjang melalui langkah-langkah berikut:

1. **Pemantauan Kinerja (_Performance Monitoring_)**: Melakukan pemantauan berkala terhadap waktu respon (_response latency_) sistem, khususnya pada proses integrasi dengan Gemini API untuk mengantisipasi keterlambatan respon atau kegagalan koneksi.
2. **Penanganan Kesalahan (_Bug Fixing_)**: Melakukan pelacakan dan perbaikan secara cepat terhadap kesalahan logika (_error logs_) yang ditemukan oleh pengguna selama aplikasi berjalan di lingkungan produksi.
3. **Pembaruan Dependensi (_Dependency Updates_)**: Melakukan pembaruan berkala terhadap paket-paket dependensi PHP (via Composer) dan JavaScript (via NPM) untuk menutup celah keamanan (_security patches_) dan memastikan kompatibilitas sistem.
4. **Penyesuaian Gemini API**: Melakukan pemantauan terhadap kebijakan penggunaan layanan Gemini API dari Google (seperti batas kuota/limitasi kueri harian, perubahan versi model API, atau penyesuaian endpoint) guna memperbarui konfigurasi sistem agar integrasi kecerdasan buatan tetap berfungsi secara berkelanjutan.
