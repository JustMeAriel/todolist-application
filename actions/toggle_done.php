<?php
// ============================================================
//  TOGGLE_DONE.PHP — Proses Tandai Selesai / Belum Selesai
//  Dipanggil saat user klik lingkaran centang di task card
//  URL: actions/toggle_done.php?id=X&filter=all
// ============================================================

// 1. Koneksi ke database
include '../config/database.php';

// 2. Ambil id & filter dari URL
$id     = intval($_GET['id'] ?? 0);
$filter = $_GET['filter'] ?? 'all';

// 3. Validasi id
if ($id <= 0) {
    header('Location: ../index.php?msg=error_invalid');
    exit;
}

// 4. Ambil status is_done saat ini dari database
//    Perlu tahu status sekarang untuk dibalik (toggle)
$stmt = mysqli_prepare($conn, "SELECT is_done FROM tasks WHERE id = ?");
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $current_status);
mysqli_stmt_fetch($stmt);
mysqli_stmt_close($stmt);

// 5. Cek apakah tugas ditemukan
//    Jika $current_status masih NULL, berarti id tidak ada
if ($current_status === null) {
    header('Location: ../index.php?msg=error_notfound');
    exit;
}

// 6. Balik nilai is_done: 0 → 1, atau 1 → 0
//    Tanda ! (NOT) membalik nilai boolean
$new_status = !$current_status ? 1 : 0;

// 7. Update status di database
$update = mysqli_prepare($conn, "UPDATE tasks SET is_done = ? WHERE id = ?");
mysqli_stmt_bind_param($update, 'ii', $new_status, $id);

if (mysqli_stmt_execute($update)) {
    header("Location: ../index.php?filter={$filter}&msg=updated");
} else {
    header("Location: ../index.php?filter={$filter}&msg=error_db");
}

// 8. Tutup statement & koneksi
mysqli_stmt_close($update);
mysqli_close($conn);
exit;
?>
