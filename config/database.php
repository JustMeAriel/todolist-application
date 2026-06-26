<?php
// ============================================================
//  KONFIGURASI KONEKSI DATABASE
// ============================================================
//  Ubah nilai di bawah sesuai pengaturan XAMPP kamu
// ============================================================

define('DB_HOST', 'localhost');   // Server database (default XAMPP)
define('DB_USER', 'root');        // Username MySQL (default XAMPP = root)
define('DB_PASS', '');            // Password MySQL (default XAMPP = kosong)
define('DB_NAME', 'todo_app');    // Nama database yang sudah dibuat

// ============================================================
//  MEMBUAT KONEKSI
// ============================================================

$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Cek apakah koneksi berhasil
if (!$conn) {
    die("
        <div style='
            font-family: sans-serif;
            background: #fee2e2;
            color: #991b1b;
            padding: 16px 20px;
            border-left: 4px solid #dc2626;
            margin: 20px;
            border-radius: 6px;
        '>
            <strong>Koneksi database gagal!</strong><br>
            Error: " . mysqli_connect_error() . "<br><br>
            <small>Pastikan XAMPP sudah berjalan dan database <em>todo_app</em> sudah dibuat.</small>
        </div>
    ");
}

// Set encoding ke UTF-8 agar karakter Indonesia tampil benar
mysqli_set_charset($conn, 'utf8mb4');
