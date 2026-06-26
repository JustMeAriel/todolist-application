# To-Do App

Aplikasi manajemen tugas berbasis web sederhana yang dibangun menggunakan **PHP**, **MySQL**, **Tailwind CSS**, dan **Alpine.js**.

## Fitur

- **CRUD tugas** — Tambah, lihat, edit, dan hapus tugas
- **Prioritas** — Atur prioritas tugas: Tinggi, Sedang, atau Rendah
- **Deadline** — Tetapkan tenggat waktu dengan notifikasi visual (terlambat, hari ini, mendekati deadline)
- **Status selesai** — Tandai tugas selesai/belum selesai dengan toggle
- **Filter & Cari** — Filter tugas (Semua / Belum Selesai / Selesai) dan cari berdasarkan judul
- **Statistik** — Lihat jumlah total, aktif, selesai, dan tugas terlambat
- **Responsif** — Tampilan mobile-friendly

## Persyaratan Sistem

- **XAMPP** (atau server web dengan PHP & MySQL/MariaDB)
- **PHP** 8.0+
- **MySQL** / **MariaDB**

## Instalasi

1. **Clone atau salin** folder `todo-app` ke direktori `htdocs` XAMPP:
   ```
   C:\xampp\htdocs\todo-app\
   ```

2. **Buat database**:
   - Buka phpMyAdmin (`http://localhost/phpmyadmin`)
   - Buat database baru dengan nama `todo_app`
   - Import file `database/todo_app.sql`

3. **Konfigurasi koneksi** (opsional):
   - Buka `config/database.php`
   - Sesuaikan `DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME` jika diperlukan

4. **Jalankan**:
   - Buka `http://localhost/todo-app` di browser

## Struktur Database

| Kolom       | Tipe                        | Keterangan                     |
|-------------|-----------------------------|--------------------------------|
| `id`        | `int(11)` PK AUTO_INCREMENT | ID unik tugas                  |
| `title`     | `varchar(255)` NOT NULL     | Judul tugas                    |
| `is_done`   | `tinyint(1)` DEFAULT 0      | Status selesai (0 = belum, 1 = selesai) |
| `priority`  | `enum('tinggi','sedang','rendah')` DEFAULT 'sedang' | Tingkat prioritas |
| `deadline`  | `date` DEFAULT NULL         | Tenggat waktu                  |
| `created_at`| `timestamp`                 | Waktu dibuat                   |

## Struktur File

```
todo-app/
├── index.php                 # Halaman utama
├── edit_task.php             # Form edit tugas
├── config/
│   └── database.php          # Konfigurasi koneksi database
├── database/
│   └── todo_app.sql          # Struktur & data database
├── actions/
│   ├── add_task.php          # Proses tambah tugas
│   ├── toggle_done.php       # Proses toggle status selesai
│   ├── delete_task.php       # Proses hapus tugas
│   └── update_task.php       # Proses update tugas
└── includes/
    ├── header.php            # Header HTML (CSS, JS, dll)
    └── footer.php            # Footer HTML
```

## Keamanan

- Menggunakan **prepared statements** (MySQLi) untuk mencegah SQL injection
- Output di-escape dengan `htmlspecialchars()`
- Validasi input di sisi server
- Pengecekan method request (`POST`/`GET`)
