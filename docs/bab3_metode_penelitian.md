# BAB III

## METODE PENELITIAN

Penelitian ini bertujuan untuk merancang dan mengembangkan aplikasi _meal planner_ dan generator resep makanan berbasis web bagi masyarakat umum (_SekosWeb_). Untuk mencapai tujuan tersebut, penelitian ini menggunakan pendekatan desain dan pengembangan (_design and development_) yang menggabungkan _Software Development Life Cycle_ (SDLC) dengan model _Waterfall_.

Pendekatan SDLC (_Software Development Life Cycle_) digunakan karena fokus utama penelitian ini adalah pengembangan perangkat lunak yang terstruktur, sistematis, dan terdokumentasi dengan baik, mulai dari tahap analisis kebutuhan hingga tahap implementasi dan pemeliharaan. Model _Waterfall_ dipilih karena memberikan tahapan pengembangan yang berurutan (_sequential_) dan linier, dimulai dari analisis kebutuhan (_requirements analysis_), perancangan sistem (_system design_), penulisan kode program (_coding_ / implementasi), pengujian sistem (_testing_), hingga pemeliharaan aplikasi (_maintenance_). Model ini dinilai sangat tepat karena memungkinkan pengembangan fitur-fitur kompleks pada aplikasi _SekosWeb_, seperti integrasi dengan Gemini API untuk penyesuaian resep masakan dan perhitungan batas anggaran (_budget constraint_), dapat direncanakan secara matang dan bertahap tanpa ada fase krusial yang terlewatkan.

Secara operasional, pelaksanaan model _Waterfall_ dalam penelitian ini diawali dengan tahap analisis kebutuhan untuk memetakan kendala pangan dan anggaran pengguna. Langkah tersebut dilanjutkan dengan tahap perancangan sistem menggunakan pemodelan diagram UML (_Use Case_, _Activity_, _Sequence_, dan _Class Diagram_) serta desain antarmuka pengguna (_user interface_). Pada tahap implementasi, kode program mulai ditulis menggunakan _framework_ Laravel, basis data MySQL, Tailwind CSS, dan integrasi dengan Gemini API. Terakhir, dilakukan pengujian fungsionalitas menggunakan metode _Black Box Testing_ sebelum aplikasi diterapkan, diikuti dengan tahap pemeliharaan untuk memperbarui kinerja sistem secara berkelanjutan.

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

Dalam penelitian ini, tahap-tahap pengembangan perangkat lunak mengikuti urutan sekuensial yang ketat, di mana setiap fase harus diselesaikan secara menyeluruh sebelum melanjutkan ke fase berikutnya. Proses ini akan memastikan bahwa aplikasi _SekosWeb_ yang dikembangkan benar-benar sesuai dengan spesifikasi kebutuhan masyarakat umum dalam mengelola anggaran pangan dan dapat berfungsi secara stabil, andal, serta bebas dari kesalahan fungsionalitas utama.

### 3.1 Analisis Kebutuhan (Requirements Analysis)

Tahap analisis kebutuhan merupakan langkah awal dalam metode _Waterfall_ yang bertujuan untuk mengidentifikasi, mengumpulkan, dan menganalisis seluruh kebutuhan pengguna serta sistem yang akan dibangun. Data analisis kebutuhan diperoleh melalui metode observasi perilaku konsumsi masyarakat umum di sekitar wilayah kampus dan tinjauan literatur terkait. Kebutuhan tersebut diklasifikasikan menjadi kebutuhan fungsional (apa saja yang harus dilakukan oleh sistem) dan kebutuhan non-fungsional (batasan operasional sistem).

#### 3.1.1 Analisis Kebutuhan Pengguna (User Requirements)

Berdasarkan arsitektur dan hak akses sistem, pengguna aplikasi SekosWeb dibagi menjadi dua tingkat otentikasi (keadaan aktor) sebagai berikut:

1. **Pengunjung (Guest)**
    - Merupakan pengguna yang belum melakukan registrasi atau belum masuk (_login_) ke dalam sistem.
    - Kebutuhan: Dapat mengakses halaman utama (_welcome page_) serta dapat membaca detail resep-resep masakan publik yang dibagikan oleh komunitas.

2. **Pengguna Terotentikasi (Authenticated User)**
    - Merupakan pengguna (masyarakat umum) yang telah melakukan registrasi dan masuk (_login_) ke dalam sistem.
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
| **FR-01** | Otentikasi Pengguna                      | Sistem harus menyediakan fungsi registrasi, login, logout, dan _reset password_ bagi pengguna.                                                                                                           |
| **FR-02** | Generator Rencana Makan (_Meal Planner_) | Sistem harus mampu menerima input anggaran mingguan dari pengguna dan menghasilkan daftar menu makan pagi, siang, dan malam selama 7 hari yang hemat dan bergizi dengan memanfaatkan Gemini API.                  |
| **FR-03** | Generator Resep Pintar                   | Sistem harus mampu merekomendasikan resep masakan instan berdasarkan pilihan bahan makanan sisa, tingkat kesulitan, dan ketersediaan alat masak (misal: _rice cooker_, wajan, atau panci) menggunakan Gemini API. |
| **FR-04** | Berbagi Resep (_Community Recipes_)      | Sistem harus memfasilitasi pengguna untuk menulis, mengedit, mempublikasikan, dan menghapus resep masakan kustom mereka ke halaman komunitas.                                                                     |
| **FR-05** | Simpan Resep Favorit (_Bookmarks_)       | Sistem harus memungkinkan pengguna menandai resep (baik resep AI maupun resep komunitas) untuk disimpan ke daftar favorit akun mereka.                                                                            |
| **FR-06** | Akses Publik (_Guest Access_)            | Sistem harus mengizinkan pengunjung yang belum login untuk mengakses halaman utama dan membaca detail resep komunitas yang bersifat publik.                                                                       |

#### 3.1.3 Analisis Kebutuhan Non-Fungsional (Non-Functional Requirements)

Kebutuhan non-fungsional menjelaskan atribut kualitas, batasan, dan persyaratan sistem di luar fungsi utamanya agar sistem dapat dioperasikan dengan baik. Kebutuhan ini terbagi sebagai berikut:

1. **Usability (Kemudahan Penggunaan)**
    - Antarmuka pengguna (_user interface_) aplikasi SekosWeb harus dirancang dengan pendekatan responsif menggunakan Tailwind CSS agar nyaman diakses baik melalui perangkat mobile maupun desktop/laptop.
    - Alur navigasi aplikasi harus intuitif sehingga pengguna dapat menyusun rencana makan atau mencari resep dalam waktu singkat (kurang dari 3 langkah navigasi utama).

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
2. **Login (UC2)**: Fungsionalitas yang memungkinkan pengunjung masuk ke dalam sistem menggunakan akun terdaftar untuk memperoleh hak akses sebagai Pengguna.
3. **Lihat Halaman Utama (UC3)**: Fungsionalitas yang memungkinkan pengunjung mengakses halaman utama (_welcome page_) aplikasi SekosWeb yang berisi pengenalan fitur.
4. **Lihat Detail Resep Publik (UC4)**: Fungsionalitas yang memungkinkan pengunjung untuk membaca resep masakan secara terperinci (bahan, langkah, estimasi biaya) yang telah dibagikan secara terbuka oleh komunitas.

**b. Use Case Diagram — Pengguna (Authenticated User)**

_Use Case Diagram_ untuk Pengguna menggambarkan seluruh hak akses penuh setelah melakukan otentikasi ke dalam sistem, termasuk berinteraksi dengan API eksternal (_Gemini API_).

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

actor "<<User>>\nPengguna\n(Authenticated User)" as User

component "Layanan AI Generatif\n(Gemini API)" as AI

rectangle "Sistem SekosWeb (Sisi Pengguna)" {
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
  <b>Gambar 3.3</b> <i>Use Case Diagram</i> — Pengguna (Authenticated User)
</p>

Berdasarkan Gambar 3.3, setelah masuk ke dalam sistem, aktor Pengguna memiliki akses ke 11 (sebelas) _use case_ utama. Penjelasan fungsional dari masing-masing _use case_ tersebut adalah sebagai berikut:

1. **Logout (UC1)**: Fungsionalitas untuk keluar dari akun pengguna dan menutup sesi aktif demi keamanan akun.
2. **Reset Password (UC2)**: Fungsionalitas untuk melakukan perubahan kata sandi lama atau memulihkan akses akun apabila pengguna lupa kata sandi.
3. **Susun Rencana Makan Mingguan (UC3)**: Fungsionalitas untuk menginputkan besaran batas anggaran mingguan (_weekly budget_), yang selanjutnya sistem akan mengirimkan permintaan ke Gemini API untuk menghasilkan rekomendasi rencana makan selama 7 hari (pagi, siang, dan malam).
4. **Generate Resep Dari Bahan Sisa (UC4)**: Fungsionalitas untuk memilih bahan makanan sisa yang tersedia di dapur dan alat masak yang dimiliki untuk meminta Gemini API merekomendasikan resep masakan kreatif yang sesuai.
5. **Preview dan Simpan Resep AI (UC5)**: Fungsionalitas untuk meninjau detail resep masakan hasil keluaran Gemini API dan memberikan pilihan untuk menyimpannya ke dalam basis data sistem.
6. **Buat Resep Kustom (UC6)**: Fungsionalitas untuk menulis dan mempublikasikan resep masakan kreasi pengguna sendiri agar dapat dibaca oleh komunitas pengguna lainnya.
7. **Edit Resep Kustom (UC7)**: Fungsionalitas untuk mengubah isi data resep masakan kustom yang pernah dibuat dan dipublikasikan sebelumnya.
8. **Hapus Resep Kustom (UC8)**: Fungsionalitas untuk menghapus resep masakan kustom dari daftar resep buatan pribadi.
9. **Lihat Katalog Resep Komunitas (UC9)**: Fungsionalitas untuk menjelajahi dan mencari resep-resep masakan yang dibagikan secara terbuka oleh sesama pengguna.
10. **Simpan Resep ke Favorit (UC10)**: Fungsionalitas untuk menandai resep masakan (baik resep AI maupun resep komunitas) ke dalam daftar favorit (_bookmark_) untuk diakses kembali dengan cepat.
11. **Hapus Resep Dari Favorit (UC11)**: Fungsionalitas untuk membatalkan tanda favorit dan mengeluarkan resep dari daftar bookmark pribadi.

Berdasarkan Gambar 3.2, aktor **Pengunjung (Guest)** memiliki akses terbatas hanya untuk melihat halaman utama, membaca detail resep publik, serta melakukan registrasi dan login. Setelah melakukan otentikasi dan masuk ke sistem seperti ditunjukkan pada Gambar 3.3, pengguna menjadi **Pengguna (Authenticated User)** dan mendapatkan akses penuh ke seluruh fitur inti aplikasi, termasuk mengelola resep kustom, memfavoritkan resep, serta menyusun rencana makan dan resep pintar berbasis kecerdasan buatan melalui integrasi dengan **Gemini API**.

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

1. **Pengguna**: Membuka halaman generator resep, memilih bahan makanan sisa yang tersedia di dapur, memilih jenis alat masak yang dimiliki (misal _rice cooker_), lalu menekan tombol _Generate_.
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
@startuml
skinparam handwritten false
skinparam defaultFontName Arial
skinparam linetype ortho

' Styling
skinparam state {
    BorderColor #1f2937
}
skinparam state<<guest>> {
    BackgroundColor #f59e0b
    FontColor #000000
}
skinparam state<<user>> {
    BackgroundColor #2563eb
    FontColor #ffffff
}
skinparam state<<both>> {
    BackgroundColor #10b981
    FontColor #ffffff
}

state "Welcome Page (Landing Page)" as Welcome <<both>>
state "Registrasi Akun" as Register <<guest>>
state "Login" as Login <<guest>>
state "Lupa Password" as Forgot <<guest>>
state "Reset Password" as Reset <<guest>>
state "Detail Resep Publik" as PublicDetail <<both>>

Welcome --> Register : Guest
Welcome --> Login : Guest
Welcome --> PublicDetail : Guest/User
Login --> Forgot
Forgot --> Reset

state "Authenticated Area (layouts/app.blade.php)" as AuthArea {
    state "Sidebar / Navigation Bar" as Sidebar
    
    state "Dashboard" as Dashboard <<user>>
    state "Rencana Makan (Meal Planner)" as MealPlanner <<user>>
    state "Generator Resep AI" as Generator <<user>>
    state "Katalog Resep Komunitas" as Catalog <<user>>
    state "Resep Saya (My Recipes)" as MyRecipes <<user>>
    state "Resep Favorit (Favorites)" as Favorites <<user>>
    
    ' Sub-states declarations
    state "Tampilan Rencana Makan 7 Hari" as MealPlanView
    state "Hapus Rencana Makan" as MealPlanDelete
    state "Hasil Preview Resep AI" as PreviewAI
    state "Simpan Resep AI" as SaveAI
    state "Detail Resep Komunitas" as DetailComm
    state "Simpan ke Favorit" as SaveFav
    state "Buat Resep Baru" as CreateRec
    state "Edit Resep" as EditRec
    state "Hapus Resep" as DeleteRec
    state "Detail Resep Favorit" as DetailFav
    state "Hapus dari Favorit" as RemoveFav
    
    Sidebar --> Dashboard
    Sidebar <-- Dashboard
    Sidebar --> MealPlanner
    Sidebar <-- MealPlanner
    Sidebar --> Generator
    Sidebar <-- Generator
    Sidebar --> Catalog
    Sidebar <-- Catalog
    Sidebar --> MyRecipes
    Sidebar <-- MyRecipes
    Sidebar --> Favorites
    Sidebar <-- Favorites

    ' Actions
    MealPlanner --> MealPlanView
    MealPlanner --> MealPlanDelete
    
    Generator --> PreviewAI
    PreviewAI --> SaveAI
    
    Catalog --> DetailComm
    DetailComm --> SaveFav
    
    MyRecipes --> CreateRec
    MyRecipes --> EditRec
    MyRecipes --> DeleteRec
    
    Favorites --> DetailFav
    Favorites --> RemoveFav
}

Login --> Dashboard : Success Login
Sidebar --> Welcome : Logout

@enduml
```

<p align="center">
  <b>Gambar 3.8</b> Struktur Navigasi Aplikasi SekosWeb
</p>

Berdasarkan Gambar 3.8, halaman utama (_Welcome Page_) bertindak sebagai pintu masuk utama yang dapat diakses oleh semua pengguna. Pengunjung yang belum terotentikasi (_Guest_) hanya dapat mengakses halaman registrasi, login, lupa password, reset password, dan detail resep publik. Setelah pengguna melakukan login dan masuk sebagai Pengguna (_Authenticated User_), navigasi akan diarahkan ke _Dashboard_ utama yang membuka akses penuh ke menu navigasi utama, meliputi generator rencana makan (_Meal Planner_), generator resep AI, katalog resep komunitas, pengelolaan resep kustom pribadi (_Resep Saya_), serta daftar resep favorit. Pengguna yang telah terotentikasi tidak perlu kembali ke halaman Dashboard utama terlebih dahulu untuk berpindah fitur, melainkan dapat langsung menavigasi ke halaman lainnya (seperti beralih dari Meal Planner langsung ke Generator Resep AI) secara instan melalui Sidebar / Menu Navigasi Utama yang selalu tersedia di sisi kiri halaman menggunakan global layout `layouts/app.blade.php`.

#### 3.2.5 Perancangan Basis Data

Perancangan basis data dilakukan berdasarkan _Class Diagram_ yang telah dirancang pada sub-bab 3.2.3. Basis data yang digunakan adalah MySQL dengan nama database `sekosweb`. Berikut adalah struktur tabel-tabel yang digunakan:

> [!TIP]
> **Salinan Spreadsheet untuk Word/Excel**: Untuk mempermudah proses penyalinan (_copy-paste_) struktur tabel ke dalam Microsoft Word tanpa merusak formatnya, Anda dapat langsung membuka berkas spreadsheet [perancangan_basis_data.xlsx](file:///c:/xampp/htdocs/laravel/sekosweb/docs/perancangan_basis_data.xlsx) yang telah disediakan di direktori `docs/` ini. Setiap tabel tersusun dalam lembar (_sheet_) terpisah yang sudah diformat dengan rapi.

**a. Tabel `users`**

<p align="center"><b>Tabel 3.2</b> Struktur Tabel <code>users</code></p>

| No. | Nama Kolom        | Tipe Data            | Keterangan                             |
| :-- | :---------------- | :------------------- | :------------------------------------- |
| 1   | user_id           | INT UNSIGNED (PK)    | _Primary key_, _auto increment_        |
| 2   | name              | VARCHAR(100)         | Nama lengkap pengguna                  |
| 3   | email             | VARCHAR(100), UNIQUE | Alamat email (unik)                    |
| 4   | email_verified_at | TIMESTAMP, NULL      | Waktu verifikasi email                 |
| 5   | password          | VARCHAR(100)         | Kata sandi ter-_hash_ (Bcrypt/Argon2)  |
| 6   | remember_token    | VARCHAR(100), NULL   | Token "ingat saya"                     |
| 7   | created_at        | TIMESTAMP            | Waktu pembuatan akun                   |
| 8   | updated_at        | TIMESTAMP            | Waktu pembaruan terakhir               |

**b. Tabel `recipes`**

<p align="center"><b>Tabel 3.3</b> Struktur Tabel <code>recipes</code></p>

| No. | Nama Kolom       | Tipe Data                               | Keterangan                             |
| :-- | :--------------- | :-------------------------------------- | :------------------------------------- |
| 1   | recipe_id        | INT UNSIGNED (PK)                       | _Primary key_, _auto increment_        |
| 2   | title            | VARCHAR(100)                            | Judul resep                            |
| 3   | description      | TEXT, NULL                              | Deskripsi singkat resep                |
| 4   | ingredients      | JSON                                    | Daftar bahan masakan (format array)    |
| 5   | steps            | JSON                                    | Langkah-langkah memasak (format array) |
| 6   | estimated_cost   | INT UNSIGNED                            | Estimasi biaya masak (dalam Rupiah)    |
| 7   | cooking_time     | SMALLINT UNSIGNED                       | Durasi memasak (dalam menit)           |
| 8   | cooking_tool     | VARCHAR(50)                             | Alat masak yang digunakan              |
| 9   | nutritional_info | JSON, NULL                              | Informasi gizi (opsional)              |
| 10  | image_url        | VARCHAR(255), NULL                      | URL/path gambar resep                  |
| 11  | is_ai_generated  | BOOLEAN                                 | Penanda resep buatan AI                |
| 12  | is_public        | BOOLEAN                                 | Penanda resep publik/komunitas         |
| 13  | user_id          | INT UNSIGNED (FK) → users.user_id, NULL | _Foreign key_ ke tabel users           |
| 14  | created_at       | TIMESTAMP                               | Waktu pembuatan resep                  |
| 15  | updated_at       | TIMESTAMP                               | Waktu pembaruan terakhir               |

**c. Tabel `saved_recipes`**

<p align="center"><b>Tabel 3.4</b> Struktur Tabel <code>saved_recipes</code></p>

| No. | Nama Kolom       | Tipe Data                          | Keterangan                      |
| :-- | :--------------- | :--------------------------------- | :------------------------------ |
| 1   | saved_recipe_id  | INT UNSIGNED (PK)                  | _Primary key_, _auto increment_ |
| 2   | user_id          | INT UNSIGNED (FK) → users.user_id  | _Foreign key_ ke tabel users    |
| 3   | recipe_id        | INT UNSIGNED (FK) → recipes.recipe_id | _Foreign key_ ke tabel recipes |
| 4   | created_at       | TIMESTAMP                          | Waktu penyimpanan               |
| 5   | updated_at       | TIMESTAMP                          | Waktu pembaruan                 |

**d. Tabel `meal_plans`**

<p align="center"><b>Tabel 3.5</b> Struktur Tabel <code>meal_plans</code></p>

| No. | Nama Kolom    | Tipe Data                        | Keterangan                               |
| :-- | :------------ | :------------------------------- | :--------------------------------------- |
| 1   | meal_plan_id  | INT UNSIGNED (PK)                | _Primary key_, _auto increment_          |
| 2   | user_id       | INT UNSIGNED (FK) → users.user_id | _Foreign key_ ke tabel users             |
| 3   | weekly_budget | INT UNSIGNED                     | Anggaran makan mingguan (dalam Rupiah)   |
| 4   | start_date    | DATE                             | Tanggal mulai rencana makan              |
| 5   | plan_data     | JSON                             | Data rencana makan 7 hari (format array) |
| 6   | created_at    | TIMESTAMP                        | Waktu pembuatan                          |
| 7   | updated_at    | TIMESTAMP                        | Waktu pembaruan                          |

#### 3.2.6 Perancangan Antarmuka Pengguna (User Interface Design)

Tahap perancangan antarmuka pengguna bertujuan untuk menerjemahkan kebutuhan fungsional dan diagram alur aktivitas ke dalam rancangan visual halaman aplikasi SekosWeb. Desain antarmuka dirancang dengan mengutamakan prinsip kemudahan penggunaan (_usability_), konsistensi elemen visual, kejelasan navigasi, dan antarmuka yang responsif (_responsive design_) menggunakan _utility-first CSS framework_ yaitu Tailwind CSS. Rancangan tata letak (_layout_) halaman-halaman utama dalam aplikasi SekosWeb dijabarkan secara rinci sebagai berikut:

##### 3.2.6.1 Halaman Utama (Welcome / Landing Page)

<p align="center">
  <img src="images/wf_landing.png" alt="Prototype Halaman Utama" width="600px">
  <br>
  <small><b>Gambar 3.9</b> Prototype Halaman Utama (Welcome / Landing Page)</small>
</p>

Halaman utama merupakan gerbang pertama aplikasi yang dapat diakses baik oleh Pengunjung (_Guest_) maupun Pengguna yang sudah masuk. Halaman ini dirancang dengan pembagian komponen sebagai berikut:

1. **Header/Navigation Bar**: Bagian atas halaman berisi logo aplikasi "SekosWeb" di sebelah kiri. Pada bagian kanan terdapat navigasi untuk menu publik (Katalog Komunitas) dan tombol akses otentikasi. Jika status adalah Pengunjung, tombol yang tampil adalah "Login" dan "Daftar". Jika status adalah Pengguna Terotentikasi, tombol akan berubah menjadi "Dashboard" dan "Logout".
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

Dashboard merupakan halaman beranda utama bagi Pengguna setelah berhasil masuk ke sistem, sedangkan Katalog Komunitas adalah pusat pencarian resep publik. Tata letak dirancang menggunakan struktur tata letak aplikasi modern (_App Layout_):

1. **Sidebar Navigation**: Terletak di sisi kiri halaman, berisi menu navigasi utama yaitu Dashboard, _Meal Planner_, Generator Resep, Resep Saya, Resep Favorit, dan tombol Keluar (_Logout_). Sidebar ini bersifat responsif dan dapat disembunyikan pada layar perangkat seluler.
2. **Content Area**: Terletak di sebelah kanan sidebar sebagai area konten dinamis. Pada beranda Dashboard, area ini menyajikan kartu ringkasan cepat berisi jumlah resep favorit, status rencana makan aktif, dan ucapan selamat datang personal.
3. **Katalog Komunitas**: Pada menu Katalog Komunitas, _content area_ menampilkan kolom pencarian (_search bar_) resep di bagian atas, tombol penyaring (_filter_) berdasarkan bahan atau alat masak, dan kisi-kisi grid yang menampilkan kartu resep komunitas. Pengguna dapat mengeklik ikon bookmark pada kartu untuk menyimpan resep ke favorit mereka.

##### 3.2.6.4 Halaman Generator Rencana Makan (Meal Planner)

<p align="center">
  <img src="images/wf_mealplanner.png" alt="Prototype Halaman Meal Planner" width="600px">
  <br>
  <small><b>Gambar 3.12</b> Prototype Halaman Generator Rencana Makan (Meal Planner)</small>
</p>

Halaman ini digunakan oleh pengguna untuk menyusun jadwal makan mingguan otomatis berdasarkan batas anggaran keuangan mereka:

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

1. **Panel Pemilihan Bahan (Checkbox Grid)**: Menampilkan daftar bahan makanan yang umum dimiliki pengguna (misal: telur, mie instan, nasi, bawang, cabai, tempe) dalam format grid checkbox. Pengguna cukup mencentang bahan-bahan sisa yang tersedia.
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

##### 3.2.6.8 Penerapan Prinsip IMK dan Psikologi Pengguna (HCI & User Psychology)


Dalam merancang antarmuka pengguna aplikasi SekosWeb, penulis mengadopsi berbagai teori Interaksi Manusia dan Komputer (IMK) serta prinsip-prinsip psikologi pengguna guna menciptakan pengalaman pengguna (_user experience_) yang nyaman, intuitif, dan mengurangi beban kognitif. Beberapa hukum dan konsep psikologi antarmuka yang diterapkan dalam sistem ini dijabarkan sebagai berikut:

1. **Hukum Hick (*Hick's Law*)**: Hukum ini menyatakan bahwa waktu yang dibutuhkan seseorang untuk mengambil keputusan berbanding lurus dengan jumlah dan kompleksitas pilihan yang tersedia. SekosWeb menerapkan hukum ini pada modul generator resep AI dengan membatasi masukan bahan makanan sisa yang paling umum dikonsumsi (15-20 pilihan tombol bahan) daripada membanjiri pengguna dengan ribuan pilihan bahan dalam satu layar. Hal ini mereduksi keraguan pengguna dalam memilih bahan sisa di dapur mereka.
2. **Hukum Fitts (*Fitts's Law*)**: Hukum ini menetapkan bahwa waktu yang diperlukan untuk berpindah ke suatu target adalah fungsi dari jarak dan ukuran target tersebut. Pada aplikasi SekosWeb, seluruh tombol panggilan aksi utama (seperti tombol "Hasilkan Resep Demo AI", "Simpan Resep", dan "Mulai Sekarang") dirancang dengan ukuran yang besar, kontras warna yang tinggi, dan ditempatkan pada posisi yang mudah dijangkau, khususnya untuk pengguna perangkat _mobile_ yang mengakses menggunakan jempol tangan.
3. **Hukum Jakob (*Jakob's Law*)**: Hukum ini menyatakan bahwa pengguna mengharapkan aplikasi Anda bekerja dengan cara yang sama seperti aplikasi lain yang sudah mereka ketahui. SekosWeb mengadopsi standar kegunaan industri, seperti penggunaan Navigation Bar di bagian atas untuk navigasi utama, ikon profil di kanan atas, serta penggunaan grid kartu resep yang lazim ditemukan pada platform kuliner populer. Hal ini membuat pengguna tidak perlu belajar dari nol untuk memahami alur aplikasi.
4. **Efek Estetika-Usabilitas (*Aesthetic-Usability Effect*)**: Pengguna cenderung mempersepsikan antarmuka yang estetik sebagai antarmuka yang lebih mudah digunakan dan lebih tepercaya. SekosWeb dirancang dengan visual modern menggunakan harmoni warna emerald green, tata letak kartu yang rapi, tipografi Outfit dan Plus Jakarta Sans yang bersih, serta dukungan mode gelap (*dark mode*) bawaan. Desain visual yang premium ini terbukti meningkatkan kenyamanan mental pengguna selama berinteraksi dengan sistem.
5. **Efek Zeigarnik (*Zeigarnik Effect*)**: Teori psikologi ini menyatakan bahwa seseorang akan mengingat tugas yang belum selesai atau tertunda secara lebih kuat daripada tugas yang sudah selesai. SekosWeb memanfaatkan konsep ini pada fitur **Uji Coba AI Mode Tamu**. Pengunjung umum diberikan kesempatan merancang resep AI, namun resep tersebut ditandai sebagai "belum disimpan" dan disertai banner ajakan untuk mendaftar akun gratis agar dapat menyimpannya secara otomatis. Keadaan "tugas belum selesai" ini memotivasi psikologi pengunjung untuk segera mendaftar akun demi mempertahankan resep yang telah dihasilkan.
6. **Perceived Performance & Progressive Disclosure**: Untuk mengurangi kecemasan pengguna saat menunggu respons API Gemini yang memakan waktu beberapa detik, SekosWeb menerapkan taktik psikologis berupa *Rotating Loading Phrases* ("Mengecek sisa telur...", "Memanggil koki AI SekosWeb...", "Menghitung biaya pasar..."). Frasa yang dinamis ini menghibur pengguna dan memberikan persepsi bahwa sistem sedang bekerja secara aktif di balik layar, sehingga mengurangi durasi tunggu yang dirasakan secara psikologis oleh pengguna.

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
1. **Layanan Koneksi Gemini API (`GeminiService`)**: Bertugas melakukan inisialisasi API Key dari berkas konfigurasi `.env`, merumuskan _prompt_ sistem (instruksi peran koki profesional hemat dan ahli gizi keluarga), mengirimkan data masukan pengguna melalui protokol HTTP POST ke API Google, dan menangani pembersihan format JSON yang dikembalikan sebelum dikirim kembali ke pengendali.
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

Tahap pengujian merupakan fase keempat dalam model _Waterfall_ yang bertujuan untuk memverifikasi dan memvalidasi bahwa seluruh fungsionalitas sistem yang telah diimplementasikan berjalan dengan benar sesuai spesifikasi kebutuhan fungsional yang telah didefinisikan pada sub-bab 3.1 dan bebas dari kesalahan fatal (_critical bug_). Pengujian dilakukan secara sistematis terhadap setiap modul fitur aplikasi SekosWeb sebelum memasuki tahap penerapan (_deployment_).

#### 3.4.1 Rencana Pengujian Black Box Testing

Pengujian pada aplikasi SekosWeb dilaksanakan menggunakan metode _Black Box Testing_ (Pengujian Kotak Hitam) sebagaimana telah diuraikan pada landasan teori sub-bab 2.1.11. Metode ini dipilih karena berfokus pada verifikasi fungsionalitas sistem dari perspektif pengguna akhir (_end-user_), yaitu dengan menguji kesesuaian antara masukan (_input_) yang diberikan dengan keluaran (_output_) yang dihasilkan oleh sistem tanpa memeriksa struktur kode program internal (Pressman & Maxim, 2019).

Teknik pengujian yang diterapkan adalah _Equivalence Partitioning_, di mana setiap skenario pengujian dibagi menjadi dua kelas ekuivalensi, yaitu:

1. **Skenario Valid**: Pengujian dengan data masukan yang benar dan lengkap sesuai aturan validasi sistem, untuk memverifikasi bahwa sistem menghasilkan keluaran yang diharapkan.
2. **Skenario Invalid**: Pengujian dengan data masukan yang salah, kosong, atau tidak memenuhi aturan validasi, untuk memverifikasi bahwa sistem menampilkan pesan kesalahan (_error message_) yang informatif dan tidak mengalami kegagalan sistem (_crash_).

Cakupan pengujian dirancang berdasarkan kebutuhan fungsional pada Tabel 3.1 dan mencakup **7 (tujuh) modul pengujian** berikut:

1. Modul Registrasi Akun (FR-01)
2. Modul Login (FR-01)
3. Modul Reset Password (FR-01)
4. Modul Generator Rencana Makan / _Meal Planner_ (FR-02)
5. Modul Generator Resep AI dari Bahan Sisa (FR-03)
6. Modul Manajemen Resep Kustom — _Create_, _Read_, _Update_, _Delete_ (FR-04)
7. Modul Bookmark / Simpan Resep Favorit (FR-05)

Kriteria keberhasilan pengujian (_pass criteria_) dinyatakan berhasil apabila keluaran aktual sistem (misalnya pesan sukses, perpindahan halaman, penyimpanan data ke basis data, atau pesan kesalahan validasi) sesuai dengan hasil yang diharapkan berdasarkan skenario masukan yang diberikan.

#### 3.4.2 Rencana Pengujian User Acceptance Testing (UAT)

Selain pengujian teknis menggunakan _Black Box Testing_, penelitian ini juga melakukan pengujian kelayakan dan penerimaan sistem dari perspektif pengguna akhir menggunakan metode _User Acceptance Testing_ (UAT) dan Skala Likert 5-titik. Pengujian ini bertujuan untuk mengukur tingkat kepuasan, kemudahan penggunaan, kenyamanan estetika visual, dan ketepatan fungsional platform SekosWeb saat dioperasikan oleh responden.

Pengujian UAT ini melibatkan **30 (tiga puluh) orang responden** yang mewakili masyarakat umum (terdiri dari pekerja profesional, ibu rumah tangga, dan mahasiswa) sebagai representasi target pengguna platform SekosWeb. Sebelum mengisi kuisioner evaluasi, responden diminta untuk menjalankan 5 (lima) skenario tugas uji coba (*task scenarios*) secara berurutan pada sistem. Rincian skenario tugas uji coba tersebut disajikan pada Tabel 3.13 berikut:

<p align="center"><b>Tabel 3.13</b> Skenario Tugas Uji Coba UAT (Task Scenarios)</p>

| ID Tugas | Nama Skenario Tugas | Deskripsi Instruksi Tugas Responden |
| :--- | :--- | :--- |
| **TASK-01** | Otentikasi dan Registrasi | Responden melakukan pendaftaran akun baru dengan data valid, lalu masuk (*login*) ke sistem. |
| **TASK-02** | Rekomendasi Resep AI | Responden memilih bahan makanan sisa yang tersedia (misal: telur dan mie) dan alat masak (misal: kompor gas), lalu menekan tombol generate resep AI. |
| **TASK-03** | Penyimpanan Resep Favorit | Responden menyimpan resep hasil AI ke database pribadi dan membookmark resep dari katalog komunitas. |
| **TASK-04** | Penyusunan Rencana Makan AI | Responden memasukkan batas anggaran mingguan sebesar Rp 150.000,- untuk menyusun rencana menu makan mingguan otomatis. |
| **TASK-05** | Pembuatan Resep Kustom | Responden membuat resep kustom baru secara manual dan mempublikasikannya ke halaman komunitas. |

Setelah menyelesaikan seluruh skenario tugas di atas, responden mengisi kuisioner yang berisi 10 (sepuluh) butir pernyataan instrumen evaluasi. Kisi-kisi instrumen kuisioner UAT ini dibagi menjadi 5 (lima) aspek indikator (Usability, Information Quality, Aesthetic Appeal, Functional Adequacy, dan Overall Satisfaction) sebagaimana dijabarkan pada Tabel 3.14 berikut:

<p align="center"><b>Tabel 3.14</b> Kisi-kisi Instrumen Kuisioner UAT</p>

| Aspek Indikator | ID Pernyataan | Butir Pernyataan Kuisioner Evaluasi UAT |
| :--- | :--- | :--- |
| **Usability (U)** | U1 | Antarmuka aplikasi SekosWeb mudah dipahami oleh pengguna. |
| | U2 | Alur navigasi antar-halaman pada platform berjalan secara logis. |
| **Information Quality (IQ)** | IQ1 | Rekomendasi resep dari AI disajikan dengan langkah memasak yang jelas. |
| | IQ2 | Rencana menu makan mingguan yang dihasilkan memuat menu harian yang variatif. |
| **Aesthetic Appeal (A)** | A1 | Desain tata letak visual platform terlihat estetik bagi pengguna. |
| | A2 | Fitur mode gelap (*dark mode*) memberikan kenyamanan visual saat digunakan. |
| **Functional Adequacy (FA)** | FA1 | Fitur generator resep AI merekomendasikan masakan secara akurat sesuai bahan yang tersedia. |
| | FA2 | Rencana anggaran makan mingguan (*budget constraint*) dipatuhi secara ketat oleh sistem tanpa melebihi batas masukan. |
| **Overall Satisfaction (S)** | S1 | Platform SekosWeb membantu saya menghemat pengeluaran belanja pangan harian. |
| | S2 | Secara keseluruhan, saya merasa puas dengan solusi platform digital SekosWeb. |

Kuisioner diukur menggunakan Skala Likert 5-titik: *Sangat Setuju (SS)* bernilai 5, *Setuju (S)* bernilai 4, *Cukup/Netral (C)* bernilai 3, *Tidak Setuju (TS)* bernilai 2, dan *Sangat Tidak Setuju (STS)* bernilai 1. Persentase skor kelayakan akhir dihitung berdasarkan total jawaban responden dan dikonversi ke dalam persentase indeks kelayakan (Sugiyono, 2019). Hasil persentase tersebut selanjutnya diinterpretasikan ke dalam kriteria kelayakan kualitatif dengan pembagian interval sebagai berikut:
- **81,00% - 100,00%**: Sangat Layak / Sangat Diterima
- **61,00% - 80,00%**: Layak / Diterima
- **41,00% - 60,00%**: Cukup Layak / Cukup Diterima
- **21,00% - 40,00%**: Kurang Layak / Kurang Diterima
- **0,00% - 20,00%**: Sangat Tidak Layak / Sangat Tidak Diterima

Hasil perhitungan data UAT nyata dari responden dibahas lebih lanjut pada Bab IV.

#### 3.4.3 Skenario Pengujian Black Box Testing

Berikut disajikan skenario rencana pengujian untuk setiap modul fitur aplikasi SekosWeb menggunakan metode _Black Box Testing_.

##### a. Pengujian Modul Registrasi Akun

<p align="center"><b>Tabel 3.6</b> Rencana Pengujian Modul Registrasi Akun</p>

| No. | Skenario Pengujian | Data Masukan | Hasil yang Diharapkan |
| :-- | :----------------- | :----------- | :-------------------- |
 | 1 | Registrasi dengan data valid lengkap | Nama: "Budi Santoso", Email: "budi@mail.com", Password: "password123", Konfirmasi Password: "password123" | Sistem menyimpan data akun ke basis data, menampilkan pesan "Akun berhasil dibuat!", dan mengarahkan pengguna ke halaman login. |
 | 2 | Registrasi dengan seluruh kolom dikosongkan | Nama: (kosong), Email: (kosong), Password: (kosong), Konfirmasi Password: (kosong) | Sistem menampilkan pesan kesalahan validasi pada setiap kolom yang wajib diisi dan tidak menyimpan data ke basis data. |
 | 3 | Registrasi dengan email yang sudah terdaftar | Nama: "Andi Pratama", Email: "budi@mail.com" (sudah ada), Password: "password456", Konfirmasi Password: "password456" | Sistem menampilkan pesan kesalahan "Email sudah terdaftar" dan tidak membuat akun baru. |
 | 4 | Registrasi dengan password kurang dari 8 karakter | Nama: "Citra Dewi", Email: "citra@mail.com", Password: "123", Konfirmasi Password: "123" | Sistem menampilkan pesan kesalahan validasi bahwa password minimal 8 karakter. |
 | 5 | Registrasi dengan konfirmasi password tidak cocok | Nama: "Dina Safitri", Email: "dina@mail.com", Password: "password123", Konfirmasi Password: "password999" | Sistem menampilkan pesan kesalahan bahwa konfirmasi password tidak sesuai. |

##### b. Pengujian Modul Login

<p align="center"><b>Tabel 3.7</b> Rencana Pengujian Modul Login</p>

| No. | Skenario Pengujian | Data Masukan | Hasil yang Diharapkan |
| :-- | :----------------- | :----------- | :-------------------- |
 | 1 | Login dengan kredensial valid | Email: "budi@mail.com", Password: "password123" | Sistem memverifikasi kredensial, membuat sesi login, menampilkan pesan "Selamat datang kembali, Budi Santoso!", dan mengarahkan ke halaman utama. |
 | 2 | Login dengan email yang tidak terdaftar | Email: "tidakada@mail.com", Password: "password123" | Sistem menampilkan pesan kesalahan "Email atau password yang Anda masukkan salah." dan tetap di halaman login. |
 | 3 | Login dengan password yang salah | Email: "budi@mail.com", Password: "passwordsalah" | Sistem menampilkan pesan kesalahan "Email atau password yang Anda masukkan salah." dan tetap di halaman login. |
 | 4 | Login dengan kolom email dan password dikosongkan | Email: (kosong), Password: (kosong) | Sistem menampilkan pesan kesalahan validasi pada kolom yang wajib diisi. |
 | 5 | Logout dari sistem | Pengguna menekan tombol "Keluar" pada navigasi | Sistem menghapus sesi login, menampilkan pesan "Anda telah berhasil keluar.", dan mengarahkan ke halaman utama sebagai pengunjung. |

##### c. Pengujian Modul Reset Password

<p align="center"><b>Tabel 3.8</b> Rencana Pengujian Modul Reset Password</p>

| No. | Skenario Pengujian | Data Masukan | Hasil yang Diharapkan |
| :-- | :----------------- | :----------- | :-------------------- |
 | 1 | Mengirim tautan reset password dengan email terdaftar | Email: "budi@mail.com" | Sistem mengirimkan tautan reset password ke email pengguna dan menampilkan pesan "Tautan reset password telah berhasil dikirim ke email Anda." |
 | 2 | Mengirim tautan reset password dengan email tidak terdaftar | Email: "tidakada@mail.com" | Sistem menampilkan pesan kesalahan "Email tidak terdaftar di sistem kami." |
 | 3 | Reset password dengan data valid melalui tautan | Token: (valid), Email: "budi@mail.com", Password Baru: "newpass123", Konfirmasi: "newpass123" | Sistem memperbarui password di basis data, menampilkan pesan "Password Anda berhasil diperbarui!", dan mengarahkan ke halaman login. |
 | 4 | Reset password dengan token yang sudah kedaluwarsa (>60 menit) | Token: (kedaluwarsa), Email: "budi@mail.com", Password Baru: "newpass123", Konfirmasi: "newpass123" | Sistem menampilkan pesan kesalahan "Tautan reset password sudah kedaluwarsa." dan menghapus token dari basis data. |

##### d. Pengujian Modul Generator Rencana Makan (Meal Planner)

<p align="center"><b>Tabel 3.9</b> Rencana Pengujian Modul Generator Rencana Makan</p>

| No. | Skenario Pengujian | Data Masukan | Hasil yang Diharapkan |
| :-- | :----------------- | :----------- | :-------------------- |
 | 1 | Generate rencana makan dengan anggaran valid | Anggaran Mingguan: Rp 150.000 | Sistem mengirimkan permintaan ke Gemini API, menerima respons rencana makan 7 hari (pagi, siang, malam), menyimpan data ke basis data, dan menampilkan jadwal makan lengkap beserta total estimasi biaya. |
 | 2 | Generate rencana makan dengan kolom anggaran dikosongkan | Anggaran Mingguan: (kosong) | Sistem menampilkan pesan kesalahan validasi bahwa kolom anggaran wajib diisi. |
 | 3 | Generate rencana makan dengan nilai anggaran nol atau negatif | Anggaran Mingguan: 0 atau -50000 | Sistem menampilkan pesan kesalahan validasi bahwa anggaran harus bernilai positif (minimal 1). |
 | 4 | Menghapus rencana makan yang sudah tersimpan | Pengguna menekan tombol "Hapus Rencana Makan" pada rencana yang aktif | Sistem menghapus data rencana makan dari basis data dan mengembalikan tampilan ke form input anggaran. |

##### e. Pengujian Modul Generator Resep AI dari Bahan Sisa

<p align="center"><b>Tabel 3.10</b> Rencana Pengujian Modul Generator Resep AI</p>

| No. | Skenario Pengujian | Data Masukan | Hasil yang Diharapkan |
| :-- | :----------------- | :----------- | :-------------------- |
 | 1 | Generate resep dengan bahan dan alat masak valid | Bahan: Telur, Mie Instan, Bawang Merah; Alat Masak: Kompor Gas | Sistem mengirimkan permintaan ke Gemini API dan menampilkan halaman _preview_ resep hasil AI yang berisi judul, deskripsi, daftar bahan, langkah memasak, estimasi biaya, waktu masak, dan informasi gizi. |
 | 2 | Generate resep tanpa memilih bahan makanan sama sekali | Bahan: (tidak ada yang dipilih); Alat Masak: Rice Cooker | Sistem menampilkan pesan kesalahan validasi bahwa minimal harus memilih 1 (satu) bahan makanan. |
 | 3 | Menyimpan resep hasil AI ke basis data | Pengguna menekan tombol "Simpan ke Resep Saya" pada halaman _preview_ resep AI | Sistem menyimpan data resep ke basis data dengan penanda `is_ai_generated = true`, menghapus data sesi sementara, menampilkan pesan "Resep hasil AI berhasil disimpan!", dan mengarahkan ke halaman detail resep. |
 | 4 | Membatalkan penyimpanan resep hasil AI | Pengguna menekan tombol "Batal" pada halaman _preview_ resep AI | Sistem menghapus data resep sementara dari sesi, menampilkan pesan "Resep hasil AI telah dibuang.", dan mengarahkan kembali ke halaman generator resep. |

##### f. Pengujian Modul Manajemen Resep Kustom (CRUD)

<p align="center"><b>Tabel 3.11</b> Rencana Pengujian Modul Manajemen Resep Kustom</p>

| No. | Skenario Pengujian | Data Masukan | Hasil yang Diharapkan |
| :-- | :----------------- | :----------- | :-------------------- |
 | 1 | Membuat resep kustom baru dengan data valid lengkap | Judul: "Nasi Goreng Telur", Deskripsi: "Resep sederhana dan praktis", Bahan: "2 butir telur\n3 sdm kecap manis", Langkah: "Panaskan wajan\nMasukkan telur", Biaya: 8000, Waktu: 10, Alat: "Wajan", Publik: Ya | Sistem menyimpan resep ke basis data dengan status `is_public = true`, menampilkan pesan "Resep kustom Anda berhasil dibagikan!", dan mengarahkan ke halaman detail resep. Resep tampil di katalog komunitas. |
 | 2 | Membuat resep kustom dengan kolom wajib dikosongkan | Judul: (kosong), Bahan: (kosong), Langkah: (kosong), Biaya: (kosong), Waktu: (kosong) | Sistem menampilkan pesan kesalahan validasi pada setiap kolom wajib yang kosong dan tidak menyimpan data ke basis data. |
 | 3 | Membuat resep kustom dengan unggah foto format valid | Judul: "Telur Dadar", data lain lengkap, Foto: "telur_dadar.jpg" (format JPEG, ukuran < 2 MB) | Sistem menyimpan file gambar ke direktori `public/uploads/recipes/`, menyimpan URL gambar ke kolom `image_url` di basis data, dan menampilkan foto resep pada halaman detail. |
 | 4 | Mengedit resep kustom yang sudah ada | Mengubah Judul dari "Nasi Goreng Telur" menjadi "Nasi Goreng Spesial" dan mengubah Biaya dari 8000 menjadi 12000 | Sistem memperbarui data resep di basis data, menampilkan pesan "Resep berhasil diperbarui!", dan menampilkan data yang sudah diperbarui pada halaman detail resep. |
 | 5 | Menghapus resep kustom milik sendiri | Pengguna menekan tombol "Hapus" pada resep kustom yang pernah dibuat | Sistem menghapus data resep dan file gambar terkait dari sistem, menampilkan pesan "Resep berhasil dihapus!", dan mengarahkan ke halaman Resep Saya. |
 | 6 | Mengakses halaman edit resep milik pengguna lain | Pengguna mencoba mengakses URL `/recipes/{id}/edit` untuk resep milik pengguna lain | Sistem menolak akses dengan menampilkan halaman error _403 Forbidden_ dan pesan "Anda tidak memiliki akses untuk mengubah resep ini." |

##### g. Pengujian Modul Bookmark / Simpan Resep Favorit

<p align="center"><b>Tabel 3.12</b> Rencana Pengujian Modul Bookmark Resep Favorit</p>

| No. | Skenario Pengujian | Data Masukan | Hasil yang Diharapkan |
| :-- | :----------------- | :----------- | :-------------------- |
 | 1 | Menyimpan resep ke daftar favorit | Pengguna menekan tombol "Simpan ke Favorit" pada halaman detail resep | Sistem menyimpan relasi _user-recipe_ ke tabel `saved_recipes` di basis data, menampilkan pesan "Resep berhasil ditambahkan ke Favorit Anda.", dan mengubah tampilan tombol menjadi "Hapus dari Favorit". |
 | 2 | Menghapus resep dari daftar favorit | Pengguna menekan tombol "Hapus dari Favorit" pada halaman detail resep atau halaman daftar favorit | Sistem menghapus relasi _user-recipe_ dari tabel `saved_recipes`, menampilkan pesan "Resep dihapus dari Favorit Anda.", dan mengubah tampilan tombol kembali menjadi "Simpan ke Favorit". |
 | 3 | Menyimpan resep yang sudah ada di daftar favorit (duplikat) | Pengguna mencoba menyimpan resep yang sudah ada di daftar favorit melalui manipulasi request | Sistem menggunakan metode `firstOrCreate` sehingga tidak terjadi duplikasi data di basis data. Sistem tetap menampilkan pesan sukses tanpa membuat entri ganda. |

### 3.5 Tahap Penerapan (Deployment / Rilis)

Tahap penerapan (*deployment*) merupakan fase kelima dalam rekayasa perangkat lunak menggunakan model *Waterfall*. Fase ini memfasilitasi transisi aplikasi SekosWeb dari lingkungan pengembangan (*development environment*) lokal menuju lingkungan produksi (*production environment*) agar dapat diakses secara nyata oleh pengguna akhir (Pressman & Maxim, 2019). Penerapan perangkat lunak yang sistematis sangat penting untuk menjamin kestabilan fungsionalitas aplikasi ketika berhadapan dengan beban kerja nyata dan ancaman keamanan eksternal (Sommerville, 2016).

Untuk meminimalkan risiko kegagalan fungsionalitas selama proses transisi, rencana penerapan aplikasi SekosWeb disusun secara terstruktur ke dalam beberapa tahapan, meliputi spesifikasi lingkungan penerapan, langkah-langkah prosedural penerapan, serta verifikasi kelayakan sistem pasca-penerapan.

#### 3.5.1 Spesifikasi Lingkungan Penerapan (Deployment Environment)

Demi menyimulasikan lingkungan produksi secara akurat untuk keperluan evaluasi, demonstrasi, dan pengujian kelayakan fungsional, aplikasi SekosWeb diterapkan pada lingkungan server lokal (*local staging environment*) yang dikonfigurasi dengan karakteristik menyerupai server produksi web sesungguhnya. Spesifikasi perangkat keras (*hardware*) dan perangkat lunak (*software*) yang digunakan untuk mendukung penerapan aplikasi dijabarkan pada Tabel 3.15 berikut:

<p align="center"><b>Tabel 3.15</b> Spesifikasi Lingkungan Penerapan Aplikasi SekosWeb</p>

| Kategori | Komponen | Spesifikasi Minimal / Versi | Peran dalam Penerapan |
| :--- | :--- | :--- | :--- |
| **Perangkat Keras** | Prosesor | Intel Core i5 / AMD Ryzen 5 (2.5 GHz) | Memproses kueri basis data dan logika aplikasi Laravel secara responsif. |
| | Memori Utama (RAM) | 8 GB DDR4 | Menjamin kelancaran eksekusi server web lokal dan pengolahan data masukan. |
| | Penyimpanan | SSD 256 GB | Menyimpan repositori kode program, sistem basis data, dan berkas multimedia. |
| **Perangkat Lunak** | Sistem Operasi | Windows 10/11 atau Linux Ubuntu Server | Lingkungan dasar pengeksekusian server web dan seluruh dependensi aplikasi. |
| | Server Web | Apache Web Server (v2.4+) | Melayani permintaan protokol HTTP/HTTPS dari klien dan mengarahkannya ke Laravel. |
| | Interpreter Bahasa | PHP v8.2+ (dengan ekstensi XML, PDO MySQL, BCMath, OpenSSL) | Menjalankan seluruh instruksi dan logika pemrograman inti framework Laravel. |
| | DBMS | MySQL v8.0+ | Menyimpan data otentikasi pengguna, resep komunitas, dan rencana menu makan. |
| | Build Tool / Package Manager | Node.js v18+ & NPM v9+ / Vite v7.0 | Mengompilasi dan mengoptimalkan aset front-end (CSS & JS) untuk mempercepat muat halaman. |
| | API Eksternal | Google Gemini API (Model Gemini 1.5 Flash) | Menyediakan layanan kecerdasan buatan untuk kalkulasi anggaran dan rekomendasi resep. |

#### 3.5.2 Prosedur dan Langkah-Langkah Penerapan

Prosedur penerapan aplikasi SekosWeb dirancang secara bertahap untuk menjaga integritas data dan keamanan sistem. Setiap langkah dalam prosedur ini dilaksanakan dengan urutan kronologis sebagai berikut:

1. **Konfigurasi Keamanan Berkas Lingkungan (`.env`)**: Berkas konfigurasi lingkungan `.env` pada server produksi disesuaikan secara manual dengan mengonfigurasi beberapa variabel sensitif demi keamanan. Parameter kunci yang disesuaikan meliputi:
   - `APP_ENV=production`: Menginstruksikan framework Laravel untuk beroperasi pada lingkungan produksi penuh.
   - `APP_DEBUG=false`: Menonaktifkan visualisasi pelacakan kesalahan (*debug mode*). Penonaktifkan mode ini sangat krusial dalam lingkup keamanan sistem informasi guna mencegah kebocoran data sensitif berupa *stack trace*, kredensial database, maupun struktur file internal yang rentan dieksploitasi oleh pihak asing saat terjadi galat fungsional (Suryotrisongko *et al.*, 2017).
   - `APP_KEY`: Kunci keamanan enkripsi sesi yang digenerasikan secara acak dengan perintah `php artisan key:generate`.
   - `GEMINI_API_KEY`: Kredensial rahasia untuk otentikasi transaksi data dengan Google Gemini API.
2. **Pemasangan dan Optimasi Dependensi**: Pemasangan modul dependensi pihak ketiga diselesaikan dengan menambahkan instruksi optimasi kompilasi:
   - *Dependensi Back-End*: Dijalankan perintah `composer install --no-dev --optimize-autoloader`. Parameter `--no-dev` membatasi pengunduhan pustaka pengujian (*testing helper*), sedangkan `--optimize-autoloader` mempercepat pemuatan kelas dengan membangun berkas peta kelas (*class map*) statis.
   - *Dependensi Front-End*: Aset-aset antarmuka pengguna seperti CSS dan JavaScript dikompilasi menggunakan Vite dengan menjalankan perintah `npm run build`. Proses ini menggabungkan (*bundling*), mereduksi ukuran berkas (*minify*), serta memberikan kode *hash* unik pada aset keluaran di dalam folder `public/build` untuk mereduksi *overhead* jaringan dan mengoptimalkan kecepatan respons halaman browser klien.
3. **Migrasi Skema Basis Data Relasional**: Untuk merealisasikan rancangan database konseptual ke dalam database fisik, dijalankan migrasi skema tabel pada MySQL server dengan perintah:
   ```bash
   php artisan migrate --force
   ```
   Penggunaan opsi perintah `--force` digunakan untuk melewati prompt persetujuan interaktif sehingga database Laravel dapat terkonstruksi (meliputi pembentukan tabel `users`, `recipes`, `saved_recipes`, `meal_plans`, dsb.) secara otomatis dan efisien di server produksi.
4. **Isolasi Direktori Utama (*Document Root Configuration*)**: Konfigurasi virtual host pada web server Apache diarahkan secara eksklusif ke folder `/public` dari direktori utama aplikasi SekosWeb. Hal ini merupakan praktik isolasi berkas yang vital agar seluruh kode sumber utama Laravel, modul vendor, serta berkas rahasia seperti berkas `.env` tidak dapat diakses secara langsung melalui penelusuran alamat URL peramban web (Stauffer, 2024).

#### 3.5.3 Uji Kelayakan dan Aksesibilitas Pasca-Penerapan

Setelah prosedur penerapan selesai dilaksanakan, dilakukan evaluasi dan uji kelayakan pasca-penerapan (*post-deployment validation*) untuk memvalidasi kestabilan sistem sebelum diserahkan sepenuhnya kepada pengguna akhir. Aspek pengujian tersebut meliputi:

1. **Uji Resolusi URL**: Menguji akses alamat domain utama (seperti `http://localhost:8000` atau URL hosting produksi) untuk memastikan bahwa server mengembalikan kode status *HTTP 200 OK*, memuat seluruh aset Vite secara lengkap, serta merender antarmuka pengguna tanpa adanya kegagalan elemen (*broken link*).
2. **Uji Otentikasi dan Transaksi Basis Data**: Melakukan pengujian alur registrasi dan login pengguna secara langsung pada lingkungan yang baru diterapkan untuk memvalidasi bahwa konektivitas antara Laravel dan server MySQL berjalan lancar dalam memproses kueri penyimpanan dan otentikasi data.
3. **Uji Konektivitas API Gemini**: Menguji pemanggilan fitur AI (seperti generator resep atau penyusun rencana makan) untuk memastikan server dapat berkomunikasi dengan Google Gemini API menggunakan kunci API produksi secara aman dengan waktu tunggu respon (*latency*) yang wajar.


### 3.6 Tahap Pemeliharaan (Maintenance)

Tahap pemeliharaan (*maintenance*) merupakan fase keenam sekaligus fase penutup dalam siklus hidup pengembangan perangkat lunak model *Waterfall*. Pemeliharaan sistem sangat krusial untuk memastikan aplikasi tetap berjalan secara stabil, andal, aman, dan relevan dalam memenuhi kebutuhan pengguna pasca-penerapan di lingkungan produksi (Pressman & Maxim, 2019). Pemeliharaan tidak hanya berfokus pada perbaikan kerusakan, melainkan mencakup adaptasi terhadap perubahan teknologi eksternal dan peningkatan performa sistem secara berkelanjutan (Sommerville, 2016).

Berdasarkan klasifikasi standar rekayasa perangkat lunak, rencana pemeliharaan aplikasi SekosWeb dikategorikan menjadi tiga strategi utama, yaitu pemeliharaan korektif, pemeliharaan adaptif, dan pemeliharaan perfektif.

#### 3.6.1 Pemeliharaan Korektif (Corrective Maintenance)

Pemeliharaan korektif difokuskan pada kegiatan diagnosis dan perbaikan kesalahan logika program (*software bugs*), kegagalan fungsional, atau kerusakan data yang teridentifikasi oleh pengguna akhir setelah aplikasi berjalan secara aktif di lingkungan produksi. Pada aplikasi SekosWeb, pemeliharaan korektif diimplementasikan melalui mekanisme berikut:
1. **Analisis Berkas Log (*Log File Analysis*)**: Memantau berkas pencatatan galat bawaan framework Laravel yang terletak di direktori `storage/logs/laravel.log`. Sistem ini secara otomatis merekam rincian kesalahan teknis (*stack traces*), kegagalan kueri database, atau galat integrasi API pihak ketiga beserta waktu kejadiannya (*timestamp*).
2. **Penanganan Cepat (*Hot-Fixing*)**: Melakukan perbaikan kode secara cepat jika ditemukan celah kesalahan fungsional yang kritis (seperti kegagalan otentikasi atau kalkulasi anggaran) dan langsung menerapkan tambalan (*patch*) kode ke server produksi.

#### 3.6.2 Pemeliharaan Adaptif (Adaptive Maintenance)

Pemeliharaan adaptif dilakukan untuk menyesuaikan aplikasi SekosWeb agar tetap kompatibel dan dapat beroperasi secara optimal dalam menghadapi perubahan lingkungan perangkat keras, sistem operasi, maupun layanan eksternal (API) pihak ketiga. Pemeliharaan adaptif pada SekosWeb meliputi:
1. **Penyesuaian Layanan Google Gemini API**: Model bahasa besar (*Large Language Model*) dari Google terus mengalami pembaruan siklus hidup (*deprecation policy*). Pemeliharaan berkala dilakukan dengan memantau dokumentasi resmi Google AI guna menyesuaikan parameter konfigurasi, mengganti pemanggilan model yang telah usang (*legacy model*) ke model generasi terbaru yang lebih efisien (misalnya transisi ke versi Gemini terbaru), serta menyesuaikan limitasi kuota kueri harian (*rate limit*).
2. **Pembaruan Paket Dependensi (*Dependency Updates*)**: Melakukan audit dan pembaruan terhadap paket dependensi PHP melalui Composer (misalnya pustaka HTTP client) dan paket dependensi JavaScript melalui NPM (seperti pustaka Tailwind CSS dan build tool Vite) secara berkala guna menambal celah keamanan (*security patches*) dan memastikan kompatibilitas terhadap versi interpreter PHP terbaru.

#### 3.6.3 Pemeliharaan Perfektif (Perfective Maintenance)

Pemeliharaan perfektif bertujuan untuk meningkatkan performa operasional, efisiensi penggunaan sumber daya server, kegunaan antarmuka (*usability*), dan kemudahan pemeliharaan kode program (*maintainability*) meskipun tidak ada galat yang ditemukan pada sistem. Langkah pemeliharaan perfektif pada SekosWeb dirancang sebagai berikut:
1. **Mekanisme Penyimpanan Tembolok (*Caching*)**: Mengonfigurasi layanan *Cache* bawaan Laravel untuk menyimpan hasil respons dari Gemini API untuk kueri rencana makan (*meal planner*) atau rekomendasi resep yang bersifat generik. Langkah ini secara signifikan mereduksi waktu tunggu respons (*response latency*) dari rata-rata 5–8 detik pemrosesan API menjadi di bawah 150 milidetik untuk kueri yang sama, sekaligus menghemat konsumsi kuota panggilan API.
2. **Optimasi Kueri dan Indeks Basis Data**: Melakukan optimasi kueri SQL pada modul katalog resep komunitas dan menambahkan indeks (*database index*) pada kolom-kolom tabel MySQL yang sering digunakan dalam proses pencarian (seperti kolom `is_public` pada tabel `recipes`), guna menjamin kecepatan akses data tetap stabil seiring bertambahnya volume data transaksi pengguna.
