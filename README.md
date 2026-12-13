**LAPORAN PRAKTIKUM 11
AUTENTIKASI DAN MANAJEMEN SESI PHP**

Identitas Mahasiswa
- Nama: Anggun Kusuma Wardani
- Kelas: I253A
- Mata Kuliah: Pemrograman Web
- Program Studi: S1 Teknik Informatika
- Praktikum: 11
- Dosen Pengampu: Agung Nugroho, S.Kom., M.Kom., S.Kom., M. Kom

A. PENDAHULUAN
1. Identitas dan Capaian Praktikum
Praktikum 11 membahas penerapan autentikasi dan manajemen sesi menggunakan PHP OOP. Praktikum ini merupakan pengembangan dari Praktikum 10 yang sebelumnya telah menerapkan konsep OOP, database, routing, dan framework modular.

Pada praktikum ini, aplikasi dikembangkan dengan menambahkan fitur registrasi, login, logout, dashboard, session, serta pembatasan hak akses berdasarkan role pengguna.
Tujuan Praktikum
1. Memahami konsep autentikasi, otorisasi, session, dan cookie.
2. Membuat fitur registrasi pengguna dengan password hash.
3. Mengimplementasikan login dan logout.
4. Mengelola session menggunakan PHP.
5. Membatasi akses halaman berdasarkan status login dan role pengguna.
6. Mengintegrasikan autentikasi dengan database dan routing.
2. Base Project dan Struktur Direktori
Praktikum 11 menggunakan project Praktikum 10 sebagai dasar pengembangan. Struktur folder sebelumnya tetap dipertahankan dengan menambahkan class Auth dan beberapa modul autentikasi.

Struktur direktori project:
```
lab10_php_oop/
│
├── class/
│   ├── Database.php
│   └── Auth.php
│
├── module/
│   ├── admin/
│   │   └── kelola.php
│   │
│   ├── auth/
│   │   ├── register.php
│   │   ├── login.php
│   │   └── logout.php
│   │
│   ├── dashboard/
│   │   └── index.php
│   │
│   ├── user/
│   │
│   └── kategori/
│
├── template/
│   ├── header.php
│   ├── sidebar.php
│   └── footer.php
│
├── screenshot/
│   ├── 17.png
│   ├── 18.png
│   ├── 19.png
│   ├── 20.png
│   ├── 21.png
│   ├── 22.png
│   ├── 23.png
│   ├── 24.png
│   ├── 25.png
│   ├── 26.png
│   ├── 27.png
│   ├── 28.png
│   ├── 29.png
│   ├── 30.png
│   ├── 31.png
│   ├── 32.png
│   ├── 33.png
│   ├── 34.png
│   ├── 35.png
│   ├── 36.png
│   ├── 37.png
│   ├── 38.png
│   ├── 39.png
│   ├── 40.png
│   ├── 41.png
│   ├── 42.png
│   ├── 43.png
│   ├── 44.png
│   ├── 45.png
│   └── 46.png
│
├── config.php
├── index.php
├── .htaccess
├── buat_hash.php
├── cek_koneksi.php
├── test_auth_database.php
└── README.md
```
Struktur tersebut digunakan untuk memisahkan class, modul, template, dan konfigurasi agar aplikasi lebih terorganisasi.
3. Konsep Autentikasi dan Session
Autentikasi merupakan proses untuk memastikan identitas pengguna yang ingin masuk ke dalam aplikasi. Sementara itu, otorisasi merupakan proses menentukan hak akses yang dimiliki pengguna.

Beberapa konsep yang dipelajari:
- Autentikasi: Memeriksa identitas pengguna melalui email dan password.
- Otorisasi: Mengatur hak akses pengguna berdasarkan role.
- Session: Menyimpan data sementara pengguna di server selama sesi berlangsung.
- Cookie: Menyimpan informasi kecil pada browser, termasuk identitas session.
- Password Hash: Bentuk penyimpanan password yang telah diproses menggunakan algoritma hashing.
Alur autentikasi dimulai ketika pengguna memasukkan email dan password. Sistem kemudian memeriksa data pengguna pada database dan memverifikasi password. Jika benar, sistem membuat session sehingga pengguna dapat mengakses halaman yang dilindungi.
4. Persiapan Database
Pada tahap ini, tabel users dikembangkan dengan menambahkan kolom password_hash dan role.

Contoh perintah SQL:
ALTER TABLE users
ADD COLUMN password_hash VARCHAR(255) NOT NULL,
ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user';
Struktur tabel users terdiri dari:
Kolom	Keterangan
id	Identitas pengguna
nama	Nama pengguna
email	Email pengguna
password_hash	Password yang telah di-hash
role	Hak akses penggunaKolom email digunakan sebagai identitas login dan sebaiknya memiliki indeks UNIQUE agar tidak ada email yang terdaftar lebih dari satu kali.
5. Memperluas Class Database
Class Database dari Praktikum 10 dikembangkan dengan menambahkan dua method untuk kebutuhan autentikasi.

Method yang ditambahkan:
- findUserByEmail($email) digunakan untuk mencari data pengguna berdasarkan email.
- registerUser($nama, $email, $passwordHash) digunakan untuk menyimpan data pengguna baru ke database.
Pada proses penyimpanan, password tidak disimpan dalam bentuk teks biasa, melainkan menggunakan hasil dari password_hash().

Penggunaan prepared statement juga diterapkan untuk membantu mengamankan query database dari SQL injection.
6. Membuat Class Auth
Class Auth dibuat pada file class/Auth.php.

Class ini berfungsi untuk mengelola pemeriksaan status login dan hak akses pengguna.

Method yang digunakan:
- check() untuk memeriksa apakah pengguna sudah login.
- user() untuk mengambil informasi pengguna dari session.
- requireLogin() untuk mengarahkan pengguna yang belum login ke halaman login.
- requireRole($role) untuk membatasi akses berdasarkan role tertentu.
Dengan adanya class Auth, pemeriksaan autentikasi dapat dilakukan secara terpusat dan digunakan kembali pada berbagai halaman aplikasi.
7. Memperbarui Front Controller dan Routing
File index.php berfungsi sebagai front controller yang mengatur permintaan halaman berdasarkan route yang diakses pengguna.

Pada tahap ini, routing dikembangkan dengan menambahkan route autentikasi dan dashboard ke dalam daftar whitelist.
''''
Daftar route yang digunakan dalam project:
No.	Halaman	Route
1	Data User	/user/index
2	Tambah User	/user/tambah
3	Ubah User	/user/ubah
4	Hapus User	/user/hapus
5	Data Kategori	/kategori/index
6	Tambah Kategori	/kategori/tambah
7	Ubah Kategori	/kategori/ubah
8	Registrasi	/auth/register
9	Login	/auth/login
10	Logout	/auth/logout
11	Dashboard	/dashboard/index
12	Halaman Admin	/admin/kelolaRoute yang membutuhkan autentikasi harus diperiksa terlebih dahulu sebelum halaman ditampilkan. Router juga menggunakan whitelist agar pengguna tidak dapat mengakses file sembarangan melalui URL.
8. Membuat Modul Registrasi
Modul registrasi dibuat pada file module/auth/register.php.
''''

Halaman registrasi digunakan untuk menambahkan pengguna baru dengan mengisi beberapa data, yaitu:
- Nama.
- Email.
- Password.
- Konfirmasi password.
Sistem melakukan validasi terhadap data yang dimasukkan pengguna. Email harus memiliki format yang valid, password minimal 8 karakter, dan konfirmasi password harus sesuai.

Password kemudian diproses menggunakan fungsi password_hash() sebelum disimpan ke database.

Role pengguna baru secara otomatis diatur menjadi user, sehingga pengguna tidak dapat memilih role admin melalui formulir registrasi publik.
9. Membuat Modul Login
Modul login dibuat pada file module/auth/login.php.

Halaman login digunakan untuk memeriksa identitas pengguna berdasarkan email dan password yang dimasukkan.

Sistem mencari data pengguna menggunakan method findUserByEmail(), kemudian memeriksa password menggunakan fungsi password_verify().

Jika email dan password sesuai, sistem akan membuat session pengguna dan mengarahkan pengguna menuju halaman dashboard.

Jika data tidak sesuai, sistem menampilkan pesan bahwa email atau password tidak sesuai.
10. Dashboard dan Logout
10.1 Dashboard
Dashboard dibuat pada file module/dashboard/index.php.

Halaman dashboard hanya dapat diakses oleh pengguna yang sudah berhasil login.

Informasi yang ditampilkan meliputi:
- Nama pengguna.
- Email pengguna.
- Role pengguna.
Informasi tersebut diambil dari session menggunakan class Auth.
10.2 Logout
Logout dibuat pada file module/auth/logout.php.

Fitur logout digunakan untuk mengakhiri sesi pengguna dengan cara:
1. Mengosongkan data session.
2. Menghapus cookie session jika digunakan.
3. Menghentikan session menggunakan session_destroy().
4. Mengarahkan pengguna kembali ke halaman login.
Setelah logout, pengguna tidak dapat lagi mengakses halaman yang membutuhkan autentikasi tanpa melakukan login kembali.
11. Menyesuaikan Navigasi Template
File template/sidebar.php dikembangkan agar menu navigasi dapat menyesuaikan status login pengguna.

Ketika pengguna belum login, menu yang ditampilkan adalah:
- Login.
- Registrasi.
Ketika pengguna sudah login, menu yang ditampilkan adalah:
- Dashboard.
- Data User.
- Tambah User.
- Data Kategori.
- Tambah Kategori.
- Logout.
Selain itu, akses halaman Admin juga dibatasi berdasarkan role pengguna.

Penyembunyian menu hanya berfungsi untuk mengatur tampilan navigasi. Pembatasan akses yang sebenarnya tetap harus dilakukan melalui pemeriksaan di sisi server.
12. Pengujian dan Skenario Praktikum
Pengujian dilakukan untuk memastikan seluruh fitur autentikasi berjalan sesuai dengan tujuan praktikum.
No.	Skenario Pengujian	Hasil yang Diharapkan
1	Mengakses halaman registrasi	Form registrasi tampil.
2	Mengisi data kosong atau email tidak valid	Sistem menolak data.
3	Memasukkan password kurang dari 8 karakter	Registrasi ditolak.
4	Menggunakan email yang sudah terdaftar	Sistem menampilkan pesan email sudah terdaftar.
5	Melakukan registrasi valid	Data tersimpan dan password berbentuk hash.
6	Login menggunakan password salah	Login ditolak.
7	Login menggunakan data benar	Session dibuat dan dashboard terbuka.
8	Membuka dashboard tanpa login	Pengguna diarahkan ke halaman login.
9	Melakukan refresh dashboard	Status login tetap aktif.
10	Logout lalu membuka dashboard	Akses ditolak karena session berakhir.
11	Mengakses route yang tidak terdaftar	Router menampilkan halaman 404.
12	Role user membuka route admin	Server menolak akses dengan status 403.12.1 Pengujian Hash Password
Pengujian hash password dilakukan melalui phpMyAdmin dengan memeriksa isi kolom password_hash pada tabel users.

Password yang tersimpan harus berupa hasil hashing, bukan password asli yang dimasukkan pengguna.
12.2 Pengujian Role
Pengujian role dilakukan untuk memastikan sistem dapat membedakan pengguna dengan role admin dan user.

Role akun pengujian dapat diatur melalui phpMyAdmin menggunakan perintah:
UPDATE users
SET role = 'admin'
WHERE email = 'email_admin@example.com';
Pengguna dengan role admin dapat mengakses halaman khusus admin, sedangkan pengguna dengan role user akan mendapatkan penolakan akses apabila mencoba membuka halaman tersebut.

# B. HASIL PRAKTIKUM DAN DOKUMENTASI

Pada Praktikum 11 dilakukan pengembangan aplikasi berbasis PHP OOP dengan menerapkan autentikasi dan manajemen sesi. Praktikum ini merupakan kelanjutan dari Praktikum 10, sehingga project yang telah dibuat sebelumnya tetap digunakan dan dikembangkan dengan menambahkan fitur registrasi, login, logout, session, serta pembatasan hak akses pengguna.


## 1. Persiapan Database

**Penjelasan:**

Pada tahap ini dilakukan penyesuaian struktur database agar dapat digunakan untuk menyimpan informasi autentikasi pengguna.

Tabel `users` yang sebelumnya digunakan pada Praktikum 10 dikembangkan dengan menambahkan dua kolom, yaitu `password_hash` dan `role`.

Perintah SQL yang digunakan sesuai modul adalah:

```sql
ALTER TABLE users
ADD COLUMN password_hash VARCHAR(255) NOT NULL,
ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user';
```

Keterangan kolom tambahan:

- `password_hash` digunakan untuk menyimpan password yang telah di-hash.
- `role` digunakan untuk menentukan hak akses pengguna, seperti `admin` dan `user`.

Modul juga menjelaskan bahwa jika tabel sudah berisi data, penambahan kolom password harus dilakukan secara bertahap. Password akun lama perlu diisi menggunakan hash sebelum kolom tersebut diubah menjadi `NOT NULL`.

Selain itu, email perlu memiliki indeks `UNIQUE` agar satu alamat email tidak digunakan untuk beberapa akun.

**Hasil Praktikum:**

Struktur tabel `users` berhasil disesuaikan untuk mendukung proses registrasi dan login. Database kini dapat menyimpan identitas pengguna, password hash, serta role pengguna.

**Dokumentasi:**

![screenshot 17](screenshot/17.png)

*Gambar 1. Struktur tabel users pada database setelah penambahan kolom password_hash dan role.*

## 2. Memperluas Class Database

**Penjelasan:**

Pada tahap ini file `class/Database.php` dari Praktikum 10 dikembangkan untuk mendukung proses autentikasi.

Class Database yang sudah ada tetap dipertahankan, termasuk constructor, properti koneksi, konfigurasi database, dan method CRUD sebelumnya.

Kemudian ditambahkan dua method baru, yaitu:

**a. findUserByEmail($email)**

Method ini digunakan untuk mencari data pengguna berdasarkan alamat email. Sistem menggunakan prepared statement agar input email dapat diproses dengan lebih aman.

Data yang diambil meliputi ID, nama, email, password hash, dan role pengguna.

**b. registerUser($nama, $email, $passwordHash)**

Method ini digunakan untuk menyimpan data pengguna baru ke dalam tabel `users`. Role pengguna baru ditentukan secara otomatis menjadi `user`.

Penyimpanan dilakukan menggunakan prepared statement dengan parameter nama, email, password hash, dan role.

**Hasil Praktikum:**

Class Database berhasil diperluas dengan method yang mendukung proses registrasi dan login. Dengan demikian, pengelolaan data pengguna dapat dilakukan melalui satu class database yang digunakan bersama oleh aplikasi.

**Dokumentasi:**

![screenshot 18](screenshot/18.png)

*Gambar 2. Penambahan method findUserByEmail() dan registerUser() pada class Database untuk mendukung proses autentikasi pengguna.*

## 3. Membuat Class Auth

**Penjelasan:**

Pada tahap ini dibuat file `class/Auth.php` yang berfungsi untuk memusatkan pemeriksaan status login dan hak akses pengguna.

Class Auth dibuat agar proses pemeriksaan autentikasi tidak perlu ditulis berulang kali pada setiap halaman aplikasi.

Method yang digunakan dalam class Auth adalah:

**a. check()**

Digunakan untuk memeriksa apakah session pengguna tersedia. Jika terdapat data pengguna dalam session, berarti pengguna sudah login.

**b. user()**

Digunakan untuk mengambil informasi pengguna yang tersimpan di dalam session.

**c. requireLogin()**

Digunakan untuk melindungi halaman tertentu. Jika pengguna belum login, sistem akan mengarahkan pengguna ke halaman login.

**d. requireRole($role)**

Digunakan untuk memeriksa apakah pengguna memiliki role yang sesuai. Jika role tidak sesuai, sistem akan memberikan respons HTTP 403 sebagai tanda bahwa akses ditolak.

Class Auth mengasumsikan bahwa session sudah dimulai sebelumnya oleh file `index.php`.

**Hasil Praktikum:**

Class Auth berhasil dibuat untuk mengatur pemeriksaan login dan hak akses. Class ini kemudian digunakan pada router dan halaman yang memerlukan pembatasan akses.

**Dokumentasi:**

![screenshot 19](screenshot/19.png)
![screenshot 20](screenshot/20.png)

*Gambar 3. Implementasi class Auth yang berisi method check(), user(), requireLogin(), dan requireRole().*

## 4. Memperbarui Front Controller dan Routing

**Penjelasan:**

Pada tahap ini dilakukan pengembangan terhadap file `index.php` yang berfungsi sebagai front controller aplikasi.

Front controller bertugas menerima permintaan halaman dari browser, menentukan route yang diminta, kemudian memanggil file modul sesuai route yang telah terdaftar.

Perubahan yang dilakukan meliputi:

1. Memanggil `session_start()` pada bagian awal file sebelum menghasilkan output.
2. Memuat class Database, Form, dan Auth menggunakan `require_once`.
3. Membaca alamat URL yang diminta pengguna.
4. Menambahkan route autentikasi dan dashboard ke dalam daftar whitelist.
5. Membuat daftar `protectedRoutes` untuk menentukan halaman yang memerlukan login.
6. Menjalankan `Auth::requireLogin()` sebelum halaman yang dilindungi ditampilkan.

Pada project ini, route juga disesuaikan dengan halaman yang tersedia, seperti route user, kategori, auth, dashboard, dan halaman Admin.

Untuk halaman Admin, dilakukan pemeriksaan role menggunakan `Auth::requireRole('admin')`.

**Hasil Praktikum:**

Routing berhasil dikembangkan dengan menambahkan halaman autentikasi dan dashboard. Sistem dapat memeriksa status login sebelum memberikan akses terhadap halaman yang dilindungi.

Penggunaan whitelist juga membantu mencegah input URL digunakan secara langsung untuk menentukan lokasi file yang akan dipanggil.

**Dokumentasi:**

![screenshot 24](screenshot/24.png)

*Gambar 4. Pembaruan file index.php yang memperlihatkan pemanggilan class Auth, penambahan route autentikasi, dan pemeriksaan protectedRoutes.*

## 5. Membuat Modul Registrasi

**Penjelasan:**

Pada tahap ini dibuat halaman registrasi pengguna pada file `module/auth/register.php`.

Halaman registrasi digunakan oleh pengguna baru untuk membuat akun agar dapat menggunakan aplikasi.

Formulir registrasi menyediakan beberapa input, yaitu nama, email, password, dan konfirmasi password.

Ketika formulir dikirim menggunakan metode POST, sistem melakukan beberapa validasi:

1. Memeriksa apakah nama telah diisi.
2. Memeriksa apakah format email valid menggunakan `filter_var()`.
3. Memastikan password memiliki panjang minimal 8 karakter.
4. Memastikan password dan konfirmasi password sama.
5. Memeriksa apakah email sudah terdaftar melalui method `findUserByEmail()`.

Jika seluruh data valid, password diproses menggunakan `password_hash()` dengan algoritma `PASSWORD_DEFAULT`. Hasil hash kemudian disimpan ke database melalui method `registerUser()`.

Apabila registrasi berhasil, sistem menampilkan pesan bahwa registrasi berhasil dan pengguna dapat melanjutkan ke halaman login.

**Hasil Praktikum:**

Halaman registrasi berhasil dibuat dan dapat digunakan untuk menambahkan akun baru. Sistem juga melakukan validasi agar data yang disimpan sesuai dengan ketentuan.

Role pengguna baru ditetapkan menjadi `user` sehingga pengguna tidak dapat memilih role admin melalui registrasi publik.

**Dokumentasi:**

![screenshot 26](screenshot/26.png)

![screenshot 27](screenshot/27.png)

*Gambar 5. Tampilan halaman registrasi yang menyediakan formulir nama, email, password, dan konfirmasi password.*

## 6. Membuat Modul Login

**Penjelasan:**

Pada tahap ini dibuat halaman login pada file `module/auth/login.php`.

Halaman login digunakan oleh pengguna yang telah memiliki akun untuk masuk ke dalam aplikasi.

Formulir login menyediakan input email dan password. Setelah formulir dikirim, sistem mengambil data pengguna berdasarkan email menggunakan method `findUserByEmail()`.

Selanjutnya, password yang dimasukkan pengguna diperiksa menggunakan fungsi `password_verify()` dengan membandingkannya terhadap nilai `password_hash` yang tersimpan pada database.

Jika email dan password sesuai, sistem menjalankan beberapa proses:

1. Membuat session ID baru menggunakan `session_regenerate_id(true)`.
2. Menyimpan ID, nama, email, dan role pengguna ke dalam `$_SESSION["user"]`.
3. Mengarahkan pengguna ke halaman dashboard.

Jika email atau password tidak sesuai, sistem menampilkan pesan umum bahwa email atau password tidak sesuai.

Pesan tersebut digunakan agar sistem tidak membocorkan informasi apakah email tertentu terdaftar atau tidak.

**Hasil Praktikum:**

Halaman login berhasil dibuat dan dapat memverifikasi identitas pengguna menggunakan data yang tersimpan pada database. Jika login berhasil, session dibuat dan pengguna diarahkan menuju dashboard.

**Dokumentasi:**

![screenshot 28](screenshot/28.png)

![screenshot 29](screenshot/29.png)

## 7. Dashboard dan Logout

Pada bagian ini terdapat dua kegiatan utama, yaitu membuat dashboard terproteksi dan menerapkan fitur logout.

### 7.1 Dashboard Terproteksi

**Penjelasan:**

Dashboard dibuat pada file `module/dashboard/index.php`.

Halaman ini berfungsi sebagai halaman utama setelah pengguna berhasil login. Informasi yang ditampilkan diambil dari session menggunakan method `Auth::user()`.

Informasi yang ditampilkan terdiri dari nama pengguna, email, dan role.

Sebelum dashboard ditampilkan, route dashboard harus diperiksa melalui `Auth::requireLogin()`. Dengan demikian, pengguna yang belum login tidak dapat membuka halaman dashboard secara langsung.

**Hasil Praktikum:**

Dashboard berhasil ditampilkan setelah proses login berhasil. Informasi yang ditampilkan sesuai dengan data pengguna yang tersimpan dalam session.

**Dokumentasi:**

![screenshot 32](screenshot/32.png)

![screenshot 33](screenshot/33.png)

*Gambar 7. Tampilan dashboard yang menampilkan nama, email, dan role pengguna setelah berhasil login.*

### 7.2 Logout

**Penjelasan:**

Logout dibuat pada file `module/auth/logout.php`.

Fitur ini digunakan untuk mengakhiri sesi pengguna ketika memilih menu Logout.

Proses logout dilakukan melalui beberapa langkah:

1. Mengosongkan data session menggunakan `$_SESSION = []`.
2. Menghapus cookie session jika session menggunakan cookie.
3. Menghentikan session menggunakan `session_destroy()`.
4. Mengarahkan pengguna kembali ke halaman login.

Setelah proses logout selesai, data session pengguna tidak lagi tersedia sehingga halaman yang memerlukan autentikasi tidak dapat dibuka sebelum pengguna login kembali.

**Hasil Praktikum:**

Fitur logout berhasil digunakan untuk mengakhiri sesi pengguna dan mengarahkan pengguna ke halaman login.

**Dokumentasi:**

![screenshot 34](screenshot/34.png)

![screenshot 35](screenshot/35.png)

*Gambar 7. Proses logout yang dilakukan untuk menghapus session dan mengakhiri sesi pengguna.*

## 8. Menyesuaikan Navigasi Template

**Penjelasan:**

Pada tahap ini dilakukan penyesuaian terhadap file `template/sidebar.php`.

Tujuan penyesuaian adalah agar menu navigasi dapat ditampilkan sesuai dengan status login pengguna.

Pemeriksaan dilakukan menggunakan method `Auth::check()`.

Jika pengguna belum login, sidebar menampilkan menu:
- Login.
- Registrasi.

Jika pengguna sudah login, sidebar menampilkan menu:
- Dashboard.
- Data User.
- Tambah User.
- Data Kategori.
- Tambah Kategori.
- Logout.

Menu yang tersedia juga dapat disesuaikan dengan route yang telah dibuat pada aplikasi.

Modul menekankan bahwa menyembunyikan menu bukan merupakan pengganti pemeriksaan akses di sisi server. Oleh karena itu, halaman yang dilindungi tetap harus menggunakan pemeriksaan autentikasi melalui router.

**Hasil Praktikum:**

Navigasi sidebar berhasil dikembangkan agar dapat menyesuaikan status login pengguna. Pengguna yang belum login hanya melihat menu login dan registrasi, sedangkan pengguna yang sudah login dapat melihat menu aplikasi.

**Dokumentasi:**
![screenshot 36](screenshot/36.png)

![screenshot 37](screenshot/37.png)

*Gambar 8. Tampilan sidebar setelah pengguna login yang memperlihatkan menu Dashboard, Data User, Data Kategori, dan Logout.*

## 9. Pengujian dan Skenario Praktikum

**Penjelasan:**

Tahap terakhir adalah melakukan pengujian terhadap fitur autentikasi dan manajemen sesi yang telah dibuat.

Pengujian dilakukan untuk memastikan setiap fitur berjalan sesuai dengan fungsi dan ketentuan keamanan aplikasi.

Berikut merupakan skenario pengujian sesuai modul Praktikum 11.

| No. | Skenario Pengujian | Hasil yang Diharapkan |
|---|---|---|
| 1 | Mengakses `/auth/register` | Form registrasi tampil. |
| 2 | Registrasi dengan data kosong atau email tidak valid | Sistem menolak data. |
| 3 | Memasukkan password kurang dari 8 karakter | Registrasi ditolak. |
| 4 | Mendaftarkan email yang sudah digunakan | Sistem menampilkan pesan email sudah terdaftar. |
| 5 | Melakukan registrasi dengan data valid | Data tersimpan dan password berbentuk hash. |
| 6 | Login menggunakan password salah | Login ditolak dengan pesan umum. |
| 7 | Login menggunakan data benar | Session dibuat dan dashboard terbuka. |
| 8 | Mengakses dashboard tanpa login | Pengguna diarahkan ke halaman login. |
| 9 | Melakukan refresh dashboard | Status login tetap aktif. |
| 10 | Logout kemudian membuka dashboard | Session berakhir dan akses ditolak. |
| 11 | Mengakses route yang tidak terdaftar | Router menampilkan halaman 404. |
| 12 | Role user membuka route admin | Server menolak akses dengan status 403. |

### 9.1 Pengujian Hash Password

Pengujian dilakukan dengan membuka tabel `users` melalui phpMyAdmin. Pemeriksaan dilakukan pada kolom `password_hash` untuk memastikan password telah disimpan dalam bentuk hash dan bukan teks biasa.

Hasil pengujian menunjukkan bahwa password telah diproses menggunakan fungsi `password_hash()` sebelum disimpan ke database.

**Dokumentasi:**
![screenshot 43](screenshot/43.png)

*Gambar 9. Pemeriksaan kolom password_hash pada tabel users melalui phpMyAdmin.*

### 9.2 Pengayaan Role

Pada tahap pengayaan dilakukan penambahan hak akses berdasarkan role pengguna.

Route `admin/kelola` ditambahkan ke dalam whitelist, kemudian sistem menjalankan pemeriksaan menggunakan `Auth::requireRole('admin')`.

Pengaturan role akun pengujian dilakukan melalui phpMyAdmin. Contoh perintah SQL sesuai modul:

```sql
UPDATE users
SET role = 'admin'
WHERE email = 'admin@example.com';
```

Pengujian dilakukan dengan menggunakan akun admin dan akun user. Akun admin dapat mengakses halaman khusus Admin, sedangkan akun user tidak diperbolehkan membuka halaman tersebut dan mendapatkan respons 403.

**Hasil Praktikum:**

Pengujian menunjukkan bahwa sistem dapat membedakan hak akses berdasarkan role pengguna. Pembatasan akses dilakukan di sisi server sehingga pengguna tidak dapat memperoleh hak administrator hanya dengan mengubah alamat URL.

**Dokumentasi:**

![screenshot 44](screenshot/44.png)

![screenshot 45](screenshot/45.png)

*Gambar 9. Pengujian akses halaman khusus Admin menggunakan akun dengan role admin.*

![screenshot 46](screenshot/46.png)

*Gambar 14. Pengujian akses halaman Admin menggunakan akun dengan role user yang menghasilkan penolakan akses 403.*

# C. JAWABAN PERTANYAAN PEMAHAMAN

## 1. Apa perbedaan autentikasi dan otorisasi?

Autentikasi adalah proses untuk memastikan identitas pengguna yang ingin masuk ke dalam aplikasi. Proses ini biasanya dilakukan dengan memeriksa email dan password yang dimasukkan pengguna.

Sedangkan otorisasi adalah proses untuk menentukan hak akses pengguna setelah identitasnya berhasil diverifikasi.

Contohnya, autentikasi dilakukan ketika pengguna memasukkan email dan password untuk login, sedangkan otorisasi dilakukan untuk menentukan apakah pengguna memiliki hak akses sebagai Admin atau User.

## 2. Mengapa password tidak boleh disimpan sebagai teks biasa?

Password tidak boleh disimpan sebagai teks biasa karena dapat membahayakan keamanan akun pengguna apabila database diakses oleh pihak yang tidak bertanggung jawab.

Jika password disimpan dalam bentuk asli, pihak lain dapat langsung mengetahui password tersebut. Oleh karena itu, password harus disimpan dalam bentuk hash menggunakan fungsi `password_hash()`.

Dengan demikian, password asli tidak disimpan secara langsung di dalam database sehingga keamanan informasi pengguna lebih terjaga.

## 3. Apa perbedaan password_hash() dan password_verify()?

`password_hash()` merupakan fungsi PHP yang digunakan untuk mengubah password menjadi bentuk hash sebelum disimpan ke database.

Sedangkan `password_verify()` digunakan untuk memeriksa apakah password yang dimasukkan pengguna sesuai dengan hash password yang tersimpan di database.

Jadi, `password_hash()` digunakan pada proses registrasi untuk mengamankan password, sedangkan `password_verify()` digunakan pada proses login untuk memverifikasi password pengguna.

## 4. Apa fungsi session_start() dan mengapa dipanggil sebelum output?

Fungsi `session_start()` digunakan untuk memulai session baru atau melanjutkan session yang sudah ada. Session memungkinkan aplikasi menyimpan dan mengakses informasi pengguna selama sesi berlangsung.

Fungsi ini harus dipanggil sebelum menghasilkan output HTML karena PHP perlu mengirimkan header HTTP untuk mengelola session.

Jika `session_start()` dipanggil setelah output dikirimkan, aplikasi dapat mengalami kesalahan seperti `Headers already sent`.

Oleh karena itu, pada aplikasi Praktikum 11, `session_start()` diletakkan di bagian awal file `index.php`.

## 5. Mengapa session_regenerate_id(true) dipanggil setelah login?

Fungsi `session_regenerate_id(true)` digunakan untuk membuat session ID baru setelah pengguna berhasil login dan menghapus session ID yang lama.

Hal ini dilakukan untuk meningkatkan keamanan aplikasi dan membantu mencegah serangan session fixation, yaitu kondisi ketika pihak lain mencoba menggunakan session ID yang telah diketahui sebelumnya.

Dengan mengganti session ID setelah login, pengelolaan sesi pengguna menjadi lebih aman.

## 6. Data apa yang layak disimpan ke session?

Data yang layak disimpan ke session adalah informasi pengguna yang diperlukan selama menggunakan aplikasi.

Contohnya:
- ID pengguna.
- Nama pengguna.
- Email pengguna.
- Role atau hak akses pengguna.

Data tersebut digunakan untuk mengenali pengguna yang sedang login dan menentukan hak aksesnya.

Password asli maupun password hash tidak perlu disimpan ke dalam session karena dapat menimbulkan risiko keamanan.

## 7. Mengapa route dashboard harus diperiksa di sisi server?

Route dashboard harus diperiksa di sisi server agar hanya pengguna yang sudah berhasil login yang dapat mengakses halaman tersebut.

Jika pemeriksaan hanya dilakukan pada tampilan atau menu navigasi, pengguna masih dapat mencoba membuka dashboard secara langsung melalui URL browser.

Oleh karena itu, aplikasi harus menggunakan pemeriksaan autentikasi seperti `Auth::requireLogin()` pada route yang dilindungi.

Dengan pemeriksaan tersebut, pengguna yang belum login akan diarahkan ke halaman login sehingga akses dashboard tetap terlindungi.

## 8. Apa perbedaan menyembunyikan menu dan membatasi akses route?

Menyembunyikan menu merupakan pengaturan tampilan navigasi agar menu tertentu tidak terlihat oleh pengguna yang tidak memiliki hak akses.

Sedangkan membatasi akses route merupakan pemeriksaan keamanan di sisi server untuk memastikan pengguna benar-benar memiliki izin membuka halaman tertentu.

Menyembunyikan menu saja tidak cukup karena pengguna masih dapat mencoba mengakses halaman melalui URL secara langsung.

Oleh karena itu, aplikasi harus tetap menerapkan pemeriksaan autentikasi dan otorisasi pada router atau server menggunakan method seperti `Auth::requireLogin()` dan `Auth::requireRole()`.

## 9. Mengapa role tidak boleh dipilih bebas saat registrasi publik?

Role tidak boleh dipilih bebas saat registrasi publik karena pengguna dapat memilih role Admin dan memperoleh hak akses yang seharusnya hanya dimiliki administrator.

Hal tersebut dapat membahayakan keamanan aplikasi karena pengguna biasa berpotensi mengakses halaman dan fitur khusus Admin.

Oleh karena itu, role pengguna baru sebaiknya ditentukan secara otomatis oleh sistem menjadi `user`. Pengaturan role Admin hanya dilakukan melalui proses yang memiliki otorisasi, misalnya melalui pengelolaan database oleh administrator.

## 10. Jelaskan alur login hingga dashboard ditampilkan.

Alur login hingga dashboard ditampilkan adalah sebagai berikut:

1. Pengguna membuka halaman login melalui browser.
2. Pengguna memasukkan email dan password pada formulir login.
3. Sistem menerima data yang dikirim menggunakan metode POST.
4. Sistem mencari data pengguna berdasarkan email melalui database menggunakan method `findUserByEmail()`.
5. Setelah data pengguna ditemukan, sistem memeriksa password menggunakan fungsi `password_verify()`.
6. Jika password benar, sistem membuat session ID baru menggunakan `session_regenerate_id(true)`.
7. Sistem menyimpan informasi pengguna berupa ID, nama, email, dan role ke dalam `$_SESSION["user"]`.
8. Sistem mengarahkan pengguna ke halaman dashboard.
9. Router memeriksa status login pengguna melalui `Auth::requireLogin()`.
10. Jika autentikasi berhasil, halaman dashboard ditampilkan dengan informasi pengguna yang diambil dari session.

Apabila email atau password tidak sesuai, sistem akan menampilkan pesan kesalahan dan pengguna harus melakukan login kembali menggunakan data yang benar.

---

# D. KESIMPULAN

Berdasarkan pelaksanaan Praktikum 11 tentang Autentikasi dan Manajemen Sesi PHP, dapat disimpulkan bahwa sistem autentikasi merupakan bagian penting dalam pengembangan aplikasi web untuk memastikan identitas pengguna dan mengatur hak akses terhadap halaman tertentu.

Melalui praktikum ini, aplikasi dari Praktikum 10 berhasil dikembangkan dengan menambahkan fitur registrasi, login, logout, pengelolaan session, dashboard, serta pembatasan hak akses berdasarkan role Admin dan User.

Penerapan fungsi `password_hash()` dan `password_verify()` digunakan untuk menjaga keamanan password pengguna. Selain itu, penggunaan `session_start()` dan `session_regenerate_id(true)` membantu mengelola sesi pengguna, sedangkan class Auth digunakan untuk memeriksa status login dan hak akses.

Praktikum ini juga memberikan pemahaman bahwa setiap halaman yang dilindungi harus melakukan pemeriksaan autentikasi di sisi server. Menyembunyikan menu navigasi saja tidak cukup untuk mencegah pengguna mengakses halaman yang tidak memiliki izin.

Dengan menyelesaikan praktikum ini, mahasiswa dapat memahami penerapan autentikasi, manajemen sesi, dan otorisasi menggunakan PHP OOP serta mengintegrasikannya dengan database dan sistem routing modular. Hasil pengembangan tersebut menjadikan aplikasi lebih terstruktur dan memiliki pengaturan akses pengguna yang lebih baik.

---

**AKHIR LAPORAN PRAKTIKUM 11 – AUTENTIKASI DAN MANAJEMEN SESI PHP**
