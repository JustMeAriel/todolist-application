<?php
// ============================================================
//  UPDATE_TASK.PHP — Proses Update Data Tugas
//  Dipanggil saat form di edit_task.php di-submit (method POST)
//  Setelah selesai, redirect kembali ke index.php
// ============================================================

// 1. Koneksi ke database
include '../config/database.php';

// 2. Pastikan request dari method POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php');
    exit;
}

// 3. Ambil & bersihkan semua data dari form
$id       = intval($_POST['id']       ?? 0);
$title    = trim($_POST['title']      ?? '');
$priority = trim($_POST['priority']   ?? 'sedang');
$deadline = trim($_POST['deadline']   ?? '');
$is_done  = intval($_POST['is_done']  ?? 0);

// 4. Validasi id
if ($id <= 0) {
    header('Location: ../index.php?msg=error_invalid');
    exit;
}

// 5. Validasi judul tidak boleh kosong
if (empty($title)) {
    header("Location: ../edit_task.php?id={$id}&msg=error_empty");
    exit;
}

// 6. Validasi panjang judul
if (strlen($title) > 255) {
    header("Location: ../edit_task.php?id={$id}&msg=error_long");
    exit;
}

// 7. Validasi nilai prioritas
$allowed_priority = ['tinggi', 'sedang', 'rendah'];
if (!in_array($priority, $allowed_priority)) {
    $priority = 'sedang';
}

// 8. Validasi nilai is_done hanya boleh 0 atau 1
$is_done = $is_done === 1 ? 1 : 0;

// 9. Jalankan query UPDATE dengan prepared statement
//    Deadline NULL jika dikosongkan
if (empty($deadline)) {
    $stmt = mysqli_prepare($conn,
        "UPDATE tasks SET title = ?, priority = ?, deadline = NULL, is_done = ?
         WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'ssii', $title, $priority, $is_done, $id);
} else {
    $stmt = mysqli_prepare($conn,
        "UPDATE tasks SET title = ?, priority = ?, deadline = ?, is_done = ?
         WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'sssii', $title, $priority, $deadline, $is_done, $id);
}

if (mysqli_stmt_execute($stmt)) {
    header('Location: ../index.php?msg=updated');
} else {
    header("Location: ../edit_task.php?id={$id}&msg=error_db");
}

// 10. Tutup statement & koneksi
mysqli_stmt_close($stmt);
mysqli_close($conn);
exit;
?>
