<?php
// ============================================================
//  ADD_TASK.PHP — Proses Tambah Tugas Baru
//  Dipanggil saat form di index.php di-submit (method POST)
//  Setelah selesai, redirect kembali ke index.php
// ============================================================

// 1. Koneksi ke database
//    Pakai '../' karena file ini berada di dalam folder actions/
include '../config/database.php';

// 2. Cek apakah request datang dari method POST
//    Mencegah file ini diakses langsung lewat URL
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php');
    exit;
}

// 3. Ambil & bersihkan data dari form
//    trim()  → hapus spasi di awal/akhir
//    htmlspecialchars() → cegah XSS (karakter berbahaya)
$title    = trim($_POST['title'] ?? '');
$priority = trim($_POST['priority'] ?? 'sedang');
$deadline = trim($_POST['deadline'] ?? '');

// 4. Validasi: judul tidak boleh kosong
if (empty($title)) {
    header('Location: ../index.php?msg=error_empty');
    exit;
}

// 5. Validasi: judul maksimal 255 karakter
if (strlen($title) > 255) {
    header('Location: ../index.php?msg=error_long');
    exit;
}

// 6. Validasi: nilai prioritas harus salah satu dari enum yang valid
$allowed_priority = ['tinggi', 'sedang', 'rendah'];
if (!in_array($priority, $allowed_priority)) {
    $priority = 'sedang'; // fallback ke default
}

// 7. Tangani deadline — jika kosong, simpan sebagai NULL di database
//    NULL lebih baik daripada string kosong untuk kolom DATE
if (empty($deadline)) {
    $deadline_value = 'NULL';
    $query = "INSERT INTO tasks (title, priority, deadline)
              VALUES (?, ?, NULL)";
    // Gunakan prepared statement: 2 parameter (ss = string, string)
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, 'ss', $title, $priority);
} else {
    $query = "INSERT INTO tasks (title, priority, deadline)
              VALUES (?, ?, ?)";
    // Gunakan prepared statement: 3 parameter (sss = string, string, string)
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, 'sss', $title, $priority, $deadline);
}

// 8. Jalankan query
//    Prepared statement otomatis mencegah SQL Injection
if (mysqli_stmt_execute($stmt)) {
    // Berhasil → redirect dengan pesan sukses
    header('Location: ../index.php?msg=added');
} else {
    // Gagal → redirect dengan pesan error
    header('Location: ../index.php?msg=error_db');
}

// 9. Tutup statement & koneksi
mysqli_stmt_close($stmt);
mysqli_close($conn);
exit;
?>
