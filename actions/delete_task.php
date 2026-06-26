<?php
// ============================================================
//  DELETE_TASK.PHP — Proses Hapus Tugas
//  Dipanggil saat user klik "Hapus" di konfirmasi Alpine.js
//  URL: actions/delete_task.php?id=X&filter=all
// ============================================================

// 1. Koneksi ke database
include '../config/database.php';

// 2. Ambil id dari parameter URL (?id=X)
//    intval() → paksa jadi integer, cegah injeksi lewat URL
$id     = intval($_GET['id'] ?? 0);
$filter = $_GET['filter'] ?? 'all';

// 3. Validasi: id harus angka positif
if ($id <= 0) {
    header('Location: ../index.php?msg=error_invalid');
    exit;
}

// 4. Cek apakah tugas dengan id tersebut benar-benar ada
//    Mencegah error jika id dimanipulasi di URL
$check = mysqli_prepare($conn, "SELECT id FROM tasks WHERE id = ?");
mysqli_stmt_bind_param($check, 'i', $id);
mysqli_stmt_execute($check);
mysqli_stmt_store_result($check);

if (mysqli_stmt_num_rows($check) === 0) {
    // Tugas tidak ditemukan
    mysqli_stmt_close($check);
    header('Location: ../index.php?msg=error_notfound');
    exit;
}
mysqli_stmt_close($check);

// 5. Jalankan query DELETE dengan prepared statement
$stmt = mysqli_prepare($conn, "DELETE FROM tasks WHERE id = ?");
mysqli_stmt_bind_param($stmt, 'i', $id);

if (mysqli_stmt_execute($stmt)) {
    // Berhasil dihapus → kembali ke filter yang sama
    header("Location: ../index.php?filter={$filter}&msg=deleted");
} else {
    header("Location: ../index.php?filter={$filter}&msg=error_db");
}

// 6. Tutup statement & koneksi
mysqli_stmt_close($stmt);
mysqli_close($conn);
exit;
?>
