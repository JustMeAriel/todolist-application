<?php
// ============================================================
//  EDIT_TASK.PHP — Halaman Form Edit Tugas
//  Menampilkan form yang sudah terisi data tugas lama
//  URL: edit_task.php?id=X
// ============================================================

// 1. Koneksi ke database
include 'config/database.php';

// 2. Ambil id dari URL, paksa jadi integer
$id = intval($_GET['id'] ?? 0);

// 3. Validasi id
if ($id <= 0) {
    header('Location: index.php?msg=error_invalid');
    exit;
}

// 4. Ambil data tugas dari database berdasarkan id
$stmt = mysqli_prepare($conn, "SELECT * FROM tasks WHERE id = ?");
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$task   = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

// 5. Jika tugas tidak ditemukan, redirect ke halaman utama
if (!$task) {
    header('Location: index.php?msg=error_notfound');
    exit;
}

// 6. Include header
include 'includes/header.php';
?>

<!-- ============================================================
     WRAPPER UTAMA
============================================================ -->
<div class="max-w-2xl mx-auto px-4 py-10">

    <!-- ========================================================
         HEADER HALAMAN
    ======================================================== -->
    <div class="mb-8 animate-fade-in-down">

        <!-- Tombol kembali -->
        <a href="index.php"
           class="inline-flex items-center gap-2 text-sm text-gray-400 hover:text-mint-600
                  transition-colors duration-200 mb-6 group">
            <svg class="w-4 h-4 group-hover:-translate-x-1 transition-transform duration-200"
                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M15 19l-7-7 7-7"/>
            </svg>
            Kembali ke daftar tugas
        </a>

        <!-- Judul halaman -->
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5
                             m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
            </div>
            <div>
                <h1 class="text-2xl font-extrabold text-gray-800">Edit Tugas</h1>
                <p class="text-sm text-gray-400">Perbarui detail tugas di bawah ini</p>
            </div>
        </div>
    </div>

    <!-- ========================================================
         KARTU FORM EDIT
    ======================================================== -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 animate-fade-in-up"
         style="animation-delay: 0.1s">

        <form action="actions/update_task.php" method="POST">

            <!-- Kirim id tugas secara tersembunyi -->
            <!-- Hidden input ini penting agar update_task.php tahu mana tugas yang diedit -->
            <input type="hidden" name="id" value="<?= $task['id'] ?>">

            <!-- ================================================
                 FIELD: JUDUL TUGAS
            ================================================ -->
            <div class="mb-5">
                <label for="title"
                       class="block text-sm font-semibold text-gray-700 mb-1.5">
                    Judul Tugas
                    <span class="text-red-400 ml-0.5">*</span>
                </label>
                <input
                    type="text"
                    id="title"
                    name="title"
                    required
                    maxlength="255"
                    value="<?= htmlspecialchars($task['title']) ?>"
                    class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3
                           text-sm text-gray-700 outline-none
                           focus:ring-2 focus:ring-mint-300 focus:border-mint-400
                           transition-all duration-200"
                    placeholder="Masukkan judul tugas..."
                >
                <!-- Karakter counter -->
                <p class="text-xs text-gray-400 mt-1 text-right"
                   x-data
                   x-text="($el.previousElementSibling.value.length) + ' / 255 karakter'">
                </p>
            </div>

            <!-- ================================================
                 FIELD: PRIORITAS
            ================================================ -->
            <div class="mb-5">
                <label for="priority"
                       class="block text-sm font-semibold text-gray-700 mb-1.5">
                    Prioritas
                </label>

                <!-- Radio button prioritas dengan tampilan visual -->
                <div class="grid grid-cols-3 gap-3" x-data="{ selected: '<?= $task['priority'] ?>' }">

                    <!-- Tinggi -->
                    <label class="cursor-pointer">
                        <input type="radio" name="priority" value="tinggi" class="sr-only"
                               <?= $task['priority'] === 'tinggi' ? 'checked' : '' ?>
                               @change="selected = 'tinggi'">
                        <div :class="selected === 'tinggi'
                                ? 'border-red-400 bg-red-50 text-red-600'
                                : 'border-gray-200 bg-gray-50 text-gray-500 hover:border-red-200'"
                             class="flex flex-col items-center gap-1.5 p-3 rounded-xl border-2
                                    transition-all duration-200 text-center">
                            <span class="text-xl">🔴</span>
                            <span class="text-xs font-semibold">Tinggi</span>
                        </div>
                    </label>

                    <!-- Sedang -->
                    <label class="cursor-pointer">
                        <input type="radio" name="priority" value="sedang" class="sr-only"
                               <?= $task['priority'] === 'sedang' ? 'checked' : '' ?>
                               @change="selected = 'sedang'">
                        <div :class="selected === 'sedang'
                                ? 'border-amber-400 bg-amber-50 text-amber-600'
                                : 'border-gray-200 bg-gray-50 text-gray-500 hover:border-amber-200'"
                             class="flex flex-col items-center gap-1.5 p-3 rounded-xl border-2
                                    transition-all duration-200 text-center">
                            <span class="text-xl">🟡</span>
                            <span class="text-xs font-semibold">Sedang</span>
                        </div>
                    </label>

                    <!-- Rendah -->
                    <label class="cursor-pointer">
                        <input type="radio" name="priority" value="rendah" class="sr-only"
                               <?= $task['priority'] === 'rendah' ? 'checked' : '' ?>
                               @change="selected = 'rendah'">
                        <div :class="selected === 'rendah'
                                ? 'border-mint-500 bg-mint-50 text-mint-600'
                                : 'border-gray-200 bg-gray-50 text-gray-500 hover:border-mint-200'"
                             class="flex flex-col items-center gap-1.5 p-3 rounded-xl border-2
                                    transition-all duration-200 text-center">
                            <span class="text-xl">🟢</span>
                            <span class="text-xs font-semibold">Rendah</span>
                        </div>
                    </label>

                </div>
            </div>

            <!-- ================================================
                 FIELD: DEADLINE
            ================================================ -->
            <div class="mb-5">
                <label for="deadline"
                       class="block text-sm font-semibold text-gray-700 mb-1.5">
                    Deadline
                    <span class="text-gray-400 font-normal text-xs ml-1">(opsional)</span>
                </label>
                <input
                    type="date"
                    id="deadline"
                    name="deadline"
                    value="<?= htmlspecialchars($task['deadline'] ?? '') ?>"
                    class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3
                           text-sm text-gray-700 outline-none
                           focus:ring-2 focus:ring-mint-300 focus:border-mint-400
                           transition-all duration-200"
                >
                <!-- Tombol hapus deadline -->
                <?php if (!empty($task['deadline'])): ?>
                <button type="button"
                        onclick="document.getElementById('deadline').value = ''"
                        class="mt-1.5 text-xs text-gray-400 hover:text-red-400
                               transition-colors duration-150">
                    × Hapus deadline
                </button>
                <?php endif; ?>
            </div>

            <!-- ================================================
                 FIELD: STATUS
            ================================================ -->
            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                    Status Tugas
                </label>
                <div x-data="{ done: <?= $task['is_done'] ? 'true' : 'false' ?> }"
                     class="flex items-center gap-3 p-3.5 bg-gray-50 rounded-xl border border-gray-200 cursor-pointer"
                     @click="done = !done">
                    <input type="hidden" name="is_done" :value="done ? '1' : '0'">
                    <!-- Toggle switch -->
                    <div :class="done ? 'bg-mint-500' : 'bg-gray-300'"
                         class="relative w-10 h-5 rounded-full transition-colors duration-200 flex-shrink-0">
                        <div :class="done ? 'translate-x-5' : 'translate-x-0.5'"
                             class="absolute top-0.5 w-4 h-4 bg-white rounded-full shadow
                                    transition-transform duration-200">
                        </div>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-700"
                           x-text="done ? 'Sudah Selesai' : 'Belum Selesai'"></p>
                        <p class="text-xs text-gray-400"
                           x-text="done ? 'Tugas ini ditandai sebagai selesai' : 'Tugas ini masih dalam pengerjaan'"></p>
                    </div>
                </div>
            </div>

            <!-- ================================================
                 TOMBOL AKSI
            ================================================ -->
            <div class="flex gap-3 pt-2 border-t border-gray-100">

                <!-- Tombol Batal -->
                <a href="index.php"
                   class="flex-1 text-center px-4 py-3 bg-gray-100 hover:bg-gray-200 text-gray-600
                          font-semibold text-sm rounded-xl transition-all duration-200">
                    Batal
                </a>

                <!-- Tombol Simpan -->
                <button type="submit"
                        class="flex-1 px-4 py-3 bg-mint-500 hover:bg-mint-600 active:scale-95
                               text-white font-semibold text-sm rounded-xl shadow-sm shadow-mint-200
                               transition-all duration-200 flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M5 13l4 4L19 7"/>
                    </svg>
                    Simpan Perubahan
                </button>

            </div>

        </form>
    </div>

</div>

<?php
mysqli_close($conn);
include 'includes/footer.php';
?>
