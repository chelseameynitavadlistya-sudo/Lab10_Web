# Lab10Web – PHP OOP dan Framework Modular

**Mata Kuliah:** Pemrograman Web
**Praktikum:** 10 – PHP OOP dan Framework Modular
**Nama:** Chelsea Meynita Vadlistya
**NIM:** 312510447
**Program Studi:** Teknik Informatika

---

## 1. Deskripsi Project

Lab10Web adalah project praktikum yang menerapkan *Object Oriented Programming* (OOP) pada PHP dan menyusunnya menjadi aplikasi modular sederhana. Isinya mencakup:

- Latihan dasar OOP: class dan object (`Mobil`, `Mahasiswa`).
- Class `Form` yang menghasilkan form HTML secara dinamis (text, password, date, radio, select, checkbox, textarea).
- Class `Database` yang membungkus koneksi MySQL dan operasi CRUD memakai *prepared statement*.
- Integrasi form dan database untuk menyimpan data pengguna.
- Struktur modular: **front controller** (`index.php`), **router** dengan whitelist, **module** (`artikel` dan `user`), serta **template** (header, sidebar, footer).
- **CRUD pengguna** yang berjalan lewat URL rapi, misalnya `/Lab10Web/user/index`, berkat `.htaccess`.

## 2. Kebutuhan Perangkat

| Kebutuhan | Keterangan |
|---|---|
| Web server | Apache (XAMPP) dengan modul `mod_rewrite` aktif |
| PHP | PHP 8.x (ekstensi `mysqli` aktif) |
| Database | MySQL / MariaDB (lewat phpMyAdmin) |
| Browser | Google Chrome atau Microsoft Edge |
| Editor | Visual Studio Code |
| Version control | Git dan GitHub |

## 3. Instalasi

1. Pasang XAMPP, lalu jalankan **Apache** dan **MySQL** dari XAMPP Control Panel.
2. Salin atau clone folder project ke direktori `htdocs`:

   ```
   C:\xampp\htdocs\Lab10Web
   ```

3. Pastikan `mod_rewrite` aktif dan `AllowOverride All` diizinkan untuk folder `htdocs`, supaya `.htaccess` terbaca.
4. Buka di browser: `http://localhost/Lab10Web/`

## 4. Konfigurasi Database

Konfigurasi koneksi ada di `config.php`:

```php
$config = [
    "host"     => "localhost",
    "username" => "root",
    "password" => "",
    "db_name"  => "latihan_oop"
];
```

Buat database dan tabel lewat phpMyAdmin (tab **SQL**):

```sql
CREATE DATABASE latihan_oop;
USE latihan_oop;

CREATE TABLE users (
    id    INT AUTO_INCREMENT PRIMARY KEY,
    nama  VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL
);
```

Tampilan tabel `users` di phpMyAdmin:

![Tabel users di phpMyAdmin](screenshots/12-phpmyadmin.png)

## 5. Struktur Folder

```
Lab10Web/
├── .htaccess                      # rewrite URL ke index.php
├── index.php                      # front controller + router
├── config.php                     # konfigurasi koneksi database
├── class/
│   ├── Database.php               # class Database (koneksi + CRUD users)
│   └── Form.php                   # class Form (generator form)
├── module/
│   ├── artikel/
│   │   ├── index.php
│   │   ├── tambah.php
│   │   └── ubah.php
│   └── user/
│       ├── index.php
│       ├── tambah.php
│       ├── ubah.php
│       └── hapus.php
├── template/
│   ├── header.php
│   ├── sidebar.php
│   └── footer.php
├── mobil.php                      # latihan class Mobil
├── mahasiswa.php                  # latihan class Mahasiswa
├── form_input.php                 # latihan penggunaan class Form
├── terima.php                     # menerima data dari form_input.php
├── uji_database.php               # uji koneksi dan insert ke database
└── integrasi_form_database.php    # integrasi Form + Database
```

## 6. Daftar Route

Semua route diakses dengan pola `http://localhost/Lab10Web/{module}/{halaman}` dan didaftarkan di array `$routes` pada `index.php`.

| Route | File yang dimuat | Fungsi |
|---|---|---|
| `/artikel/index` | `module/artikel/index.php` | Halaman daftar artikel (route default) |
| `/artikel/tambah` | `module/artikel/tambah.php` | Form tambah artikel |
| `/artikel/ubah` | `module/artikel/ubah.php` | Form ubah artikel |
| `/user/index` | `module/user/index.php` | Menampilkan daftar pengguna (**Read**) |
| `/user/tambah` | `module/user/tambah.php` | Form tambah pengguna (**Create**) |
| `/user/ubah?id={id}` | `module/user/ubah.php` | Form ubah pengguna (**Update**) |
| `/user/hapus?id={id}` | `module/user/hapus.php` | Menghapus pengguna lalu redirect (**Delete**) |

Route di luar daftar di atas menghasilkan halaman **404**.

## 7. Hasil Praktikum

### 7.1 Class dan Object – `Mobil`

Class `Mobil` punya properti `warna`, `merk`, `harga`, constructor dengan nilai default, method `gantiWarna()`, dan `tampilkanInfo()`. Dua object dibuat: mobil pertama (BMW, warna berubah dari Biru ke Merah) dan mobil kedua (Toyota).

![Hasil class Mobil](screenshots/01-mobil.png)

### 7.2 Class dan Object – `Mahasiswa`

Tiga object `Mahasiswa` dibuat, lalu program studi object pertama diubah lewat method `ubahProgramStudi()`.

![Hasil class Mahasiswa](screenshots/02-mahasiswa.png)

### 7.3 Class `Form` dan Penggunaan Form

Class `Form` (`class/Form.php`) menyimpan daftar field lewat `addField()` dan merender HTML lewat `displayForm()`. Semua output di-escape dengan `htmlspecialchars()`.

Form pertama dengan field Nama, Email, Password, Jenis Kelamin, Agama, Hobi, dan Alamat:

![Form input awal](screenshots/03-form-input-awal.png)

Form yang sudah diisi:

![Form input terisi](screenshots/04-form-input-terisi.png)

Setelah ditambah field **Tanggal Lahir**:

![Form dengan tanggal lahir](screenshots/05-form-input-tanggal.png)

Validasi `required` dari browser ketika field wajib dikosongkan:

![Validasi required](screenshots/06-form-validasi-required.png)

Data yang dikirim diterima dan ditampilkan oleh `terima.php`:

![Hasil terima.php](screenshots/07-terima-data.png)

### 7.4 Koneksi Database dan Integrasi Form

Class `Database` dipakai oleh `uji_database.php` (uji koneksi + insert) dan `integrasi_form_database.php` (form yang menyimpan ke tabel `users`).

Form input user (OOP):

![Integrasi form database](screenshots/08-integrasi-form-database.png)

Validasi sisi server (pesan tampil jika nama kosong atau email tidak valid):

![Validasi server](screenshots/09-validasi-server.png)

Validasi dari browser dan pesan keberhasilan:

![Validasi browser](screenshots/10-validasi-browser.png)

![Data berhasil disimpan](screenshots/11-data-tersimpan.png)

### 7.5 Template dan Routing

Halaman dirakit dari `header.php` + `sidebar.php` + isi modul + `footer.php`. URL `localhost/Lab10Web/artikel/index` diteruskan `.htaccess` ke `index.php`, yang kemudian memuat modul artikel.

![Routing modul artikel](screenshots/13-routing-artikel.png)

### 7.6 Hasil Pengujian CRUD Pengguna

**Read** – daftar pengguna di `/user/index`:

![Daftar pengguna](screenshots/14-crud-daftar.png)

**Update** – form ubah pengguna di `/user/ubah?id=1`:

![Ubah pengguna](screenshots/15-crud-ubah.png)

**Delete** – daftar pengguna setelah data dengan ID 1 dihapus:

![Setelah hapus](screenshots/16-crud-setelah-hapus.png)

**Create** – form tambah pengguna di `/user/tambah`:

![Tambah pengguna](screenshots/17-crud-tambah.png)

## 8. Langkah Pengujian

1. Jalankan Apache dan MySQL di XAMPP.
2. Buat database `latihan_oop` dan tabel `users` (lihat bagian 4).
3. Uji latihan OOP dasar:
   - `http://localhost/Lab10Web/mobil.php`
   - `http://localhost/Lab10Web/mahasiswa.php`
4. Uji class Form:
   - `http://localhost/Lab10Web/form_input.php` → isi form → kirim → hasil tampil di `terima.php`.
5. Uji database:
   - `http://localhost/Lab10Web/uji_database.php` → koneksi berhasil dan data masuk.
   - `http://localhost/Lab10Web/integrasi_form_database.php` → isi nama dan email valid → "Data berhasil disimpan".
6. Uji routing dan template:
   - `http://localhost/Lab10Web/artikel/index`
7. Uji CRUD pengguna:
   - **Read:** `http://localhost/Lab10Web/user/index`
   - **Create:** klik *Tambah Pengguna*, isi nama dan email, simpan.
   - **Update:** klik *Edit* pada salah satu baris, ubah data, klik *Update*.
   - **Delete:** klik *Hapus* pada salah satu baris, data hilang dari tabel.
8. Uji route tidak terdaftar, misalnya `http://localhost/Lab10Web/abc/xyz` → tampil pesan 404.

## 9. Kendala dan Solusi

| Kendala | Solusi |
|---|---|
| URL rapi seperti `/user/index` tidak terbaca dan menghasilkan 404 dari Apache. | Mengaktifkan `mod_rewrite`, memastikan `AllowOverride All`, dan menyesuaikan `RewriteBase /Lab10Web/` di `.htaccess`. |
| Menu navigasi di sidebar tampil ganda (dua blok `<nav>`). | Dua blok menu di `template/sidebar.php` perlu digabung menjadi satu blok agar tidak duplikat. |
| Link dan redirect gagal jika folder project dipindah, karena path ditulis manual (`/Lab10Web/...`). | Path dibuat konsisten memakai nama folder `Lab10Web`; untuk pengembangan lanjut bisa dipusatkan dalam satu konstanta base URL. |
| Class `Database` dan `Form` tidak muncul sebagai halaman saat dibuka langsung. | Class hanya berisi definisi, sehingga harus dimuat dengan `require_once` dari file lain (`index.php`, `uji_database.php`, dll.). |
| Risiko SQL injection saat menyimpan data dari form. | Semua query pada class `Database` memakai *prepared statement* (`prepare`, `bind_param`, `execute`). |

## 10. Jawaban Pertanyaan Pemahaman

**1. Jelaskan perbedaan class dan object dengan contoh.**
Class adalah cetak biru (*blueprint*) yang mendefinisikan properti dan method. Object adalah hasil nyata (instance) dari class tersebut yang dibuat dengan `new`. Contoh: `class Mobil` adalah rancangannya, sedangkan `$mobilA = new Mobil();` (BMW, Biru) dan `$mobilB = new Mobil("Hijau", "Toyota", 250000000);` adalah dua object berbeda dengan data masing-masing.

**2. Apa fungsi constructor dan kapan `__construct()` dijalankan?**
Constructor berfungsi menginisialisasi properti object sejak awal dibuat. `__construct()` otomatis dijalankan sekali pada saat object dibuat dengan `new`. Pada class `Mobil`, constructor mengisi `warna`, `merk`, dan `harga`. Pada class `Database`, constructor langsung membuka koneksi MySQL.

**3. Jelaskan perbedaan public, private, dan protected.**
- `public`: dapat diakses dari mana saja, baik di dalam class, class turunan, maupun dari luar. Contoh: method `tampilkanInfo()`.
- `private`: hanya dapat diakses dari dalam class itu sendiri. Contoh: properti `$warna` pada `Mobil`.
- `protected`: dapat diakses dari dalam class dan class turunannya, tetapi tidak dari luar. Contoh: properti `$conn` pada `Database`.

**4. Apa fungsi `$this` di dalam method class?**
`$this` adalah referensi ke object yang sedang menjalankan method tersebut. Dengan `$this` method dapat mengakses properti dan method milik object itu sendiri, misalnya `$this->warna = $warnaBaru;` pada `gantiWarna()`. Karena itu dua object dari class yang sama tidak saling mengganggu datanya.

**5. Mengapa class library tidak langsung menghasilkan halaman ketika file class dibuka?**
File class hanya berisi definisi (blueprint) tanpa membuat object dan tanpa perintah `echo` atau HTML. Selama class tidak diinstansiasi dan method-nya tidak dipanggil, tidak ada output yang dihasilkan. File ini dimaksudkan untuk dimuat oleh file lain lewat `require_once`.

**6. Jelaskan alur penggunaan class Form dari membuat object hingga menampilkan form.**
1. Muat class dengan `require_once 'class/Form.php';`.
2. Buat object: `$form = new Form("terima.php", "Simpan Data");` (menentukan `action` dan teks tombol).
3. Tambahkan field dengan `addField(nama, label, tipe, opsi, required, default)`; field disimpan di array `$fields`.
4. Panggil `$form->displayForm();`, yang membuat tag `<form>`, merender tiap field sesuai tipenya lewat `switch`, lalu menambahkan tombol submit.
5. Browser menampilkan form, dan data dikirim lewat `POST` ke tujuan `action`.

**7. Apa tanggung jawab class Database?**
Class `Database` bertanggung jawab atas semua urusan data: membuka dan menutup koneksi MySQL, serta menyediakan method akses data seperti `getAllUsers()`, `getUserById()`, `insertUser()`, `updateUser()`, dan `deleteUser()`. Dengan begitu halaman atau modul tidak perlu menulis query dan koneksi sendiri.

**8. Mengapa konfigurasi koneksi dipisahkan dari class Database?**
Agar host, username, password, dan nama database mudah diubah di satu tempat (`config.php`) tanpa menyentuh logika class. Hal ini mempermudah perpindahan lingkungan (lokal ke server), menjaga class tetap reusable, dan membuat data sensitif tidak tersebar di banyak file.

**9. Apa perbedaan module dan template?**
Module adalah bagian fungsional aplikasi yang berisi logika dan isi halaman, misalnya `module/user/index.php` dan `module/artikel/tambah.php`. Template adalah kerangka tampilan yang dipakai bersama oleh semua halaman (header, sidebar, footer). Pada project ini `index.php` memuat header, lalu isi module, lalu footer, sehingga tampilan konsisten dan tidak ditulis ulang.

**10. Apa fungsi `index.php` sebagai front controller?**
`index.php` menjadi satu-satunya pintu masuk semua request. Ia membaca URL, menentukan module dan halaman, memeriksa route yang diizinkan, memuat template, lalu memuat file module yang sesuai. Dengan satu pintu masuk, routing, penanganan 404, dan pemuatan class (`Database`, `Form`) terpusat di satu tempat.

**11. Bagaimana `.htaccess` meneruskan URL ke `index.php`?**
`RewriteEngine On` mengaktifkan mesin rewrite. Dua `RewriteCond` (`!-f` dan `!-d`) memastikan aturan hanya berlaku jika URL bukan file atau folder yang benar-benar ada. Lalu `RewriteRule ^(.*)$ index.php/$1 [QSA,L]` meneruskan path ke `index.php`. Contoh: `/Lab10Web/user/index` menjadi `index.php/user/index`, dan PHP membacanya lewat `$_SERVER["PATH_INFO"]`. Flag `QSA` mempertahankan query string seperti `?id=2`.

**12. Mengapa router perlu whitelist route?**
Whitelist hanya mengizinkan route yang sudah didaftarkan di array `$routes`. Tanpa itu, input URL dari pengguna bisa dipakai langsung untuk memuat file (misalnya `include $module . '/' . $page . '.php'`), yang membuka celah *path traversal* atau *Local File Inclusion*. Dengan whitelist, route tak dikenal ditolak dengan 404 sehingga hanya file modul yang memang disiapkan yang dapat dieksekusi.

**13. Apa risiko SQL injection dan bagaimana prepared statement membantu menguranginya?**
SQL injection terjadi ketika input pengguna disisipkan langsung ke string query sehingga penyerang bisa mengubah struktur query, misalnya membaca, mengubah, atau menghapus data tanpa izin, atau melewati login. *Prepared statement* memisahkan struktur query dari data: query dikirim dulu dengan placeholder (`?`), lalu nilai di-*bind* lewat `bind_param()` sebagai data murni. Dengan begitu input tidak pernah ditafsirkan sebagai perintah SQL, seperti pada `INSERT INTO users (nama, email) VALUES (?, ?)`.

**14. Jelaskan alur request browser hingga konten modul ditampilkan.**
1. Browser meminta `http://localhost/Lab10Web/user/index`.
2. Apache memeriksa bahwa path itu bukan file/folder nyata, lalu `.htaccess` menulis ulang ke `index.php/user/index`.
3. `index.php` dijalankan, memuat `Database.php` dan `Form.php`, lalu membaca `PATH_INFO` (`/user/index`).
4. Path dipecah menjadi `module = user` dan `page = index`, lalu digabung menjadi kunci route `user/index`.
5. Router mengecek kunci tersebut di array `$routes` (whitelist).
6. `template/header.php` dimuat (bersama `sidebar.php`).
7. Jika route valid, `module/user/index.php` dimuat: mengambil data lewat `Database`, lalu menampilkan tabel pengguna. Jika tidak valid, tampil 404.
8. `template/footer.php` dimuat, dan HTML lengkap dikirim ke browser.

---

*Praktikum Pemrograman Web – Lab10Web*
