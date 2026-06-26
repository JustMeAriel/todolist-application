<?php
// ============================================================
//  INDEX.PHP — Halaman Utama Aplikasi To-Do List
//  Menampilkan semua tugas dari database dan form tambah tugas
// ============================================================

// 1. Koneksi ke database
include 'config/database.php';

// 2. Ambil parameter filter dari URL (?filter=all|active|done)
//    Gunakan 'all' sebagai default jika tidak ada parameter
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'all';
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$viewAll = isset($_GET['view']) && $_GET['view'] === 'all';
$limit = 10;
$whereClauses = [];

// 3. Bangun filter berdasarkan pilihan dan pencarian
if ($filter === 'active') {
    $whereClauses[] = 'is_done = 0';
} elseif ($filter === 'done') {
    $whereClauses[] = 'is_done = 1';
}
if ($search !== '') {
    $searchEscaped = mysqli_real_escape_string($conn, $search);
    $whereClauses[] = "title LIKE '%{$searchEscaped}%'";
}
$whereSql = count($whereClauses) ? 'WHERE ' . implode(' AND ', $whereClauses) : '';
$orderSql = "ORDER BY is_done ASC, FIELD(priority,'tinggi','sedang','rendah'), created_at DESC";

$query = "SELECT * FROM tasks {$whereSql} {$orderSql}" . ($viewAll ? '' : " LIMIT {$limit}");

// 4. Jalankan query
$result = mysqli_query($conn, $query);

$filtered_count_query = mysqli_query($conn, "SELECT COUNT(*) as filtered_total FROM tasks {$whereSql}");
$filtered_tasks = mysqli_fetch_assoc($filtered_count_query)['filtered_total'];

$searchQuery = $search !== '' ? '&search=' . urlencode($search) : '';
$viewQuery = $viewAll ? '&view=all' : '';

// 5. Hitung statistik untuk ditampilkan di header
$total_query   = mysqli_query($conn, "SELECT COUNT(*) as total FROM tasks");
$active_query  = mysqli_query($conn, "SELECT COUNT(*) as total FROM tasks WHERE is_done = 0");
$done_query    = mysqli_query($conn, "SELECT COUNT(*) as total FROM tasks WHERE is_done = 1");
// Tugas yang belum selesai DAN sudah melewati deadline hari ini
$overdue_query = mysqli_query($conn,
    "SELECT COUNT(*) as total FROM tasks
     WHERE is_done = 0 AND deadline IS NOT NULL AND deadline < CURDATE()");

$total_tasks   = mysqli_fetch_assoc($total_query)['total'];
$active_tasks  = mysqli_fetch_assoc($active_query)['total'];
$done_tasks    = mysqli_fetch_assoc($done_query)['total'];
$overdue_tasks = mysqli_fetch_assoc($overdue_query)['total'];

// 6. Hitung persentase progress
$progress = $total_tasks > 0 ? round(($done_tasks / $total_tasks) * 100) : 0;

// 7. Tampilkan pesan sukses/error dari actions (jika ada)
$message = isset($_GET['msg']) ? $_GET['msg'] : '';

// 8. Include header
include 'includes/header.php';
?>

<!-- ============================================================
     WRAPPER UTAMA
============================================================ -->
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <!-- ========================================================
         HEADER APLIKASI
    ======================================================== -->
    <div class="text-center mb-10 animate-fade-in-down">

        <!-- Icon & Judul -->
        <!-- <div class="inline-flex items-center justify-center w-16 h-16 bg-mint-500 rounded-2xl shadow-lg mb-4
                    shadow-mint-200 rotate-3 hover:rotate-0 transition-transform duration-300">
            <span class="text-3xl">✅</span>
        </div> -->

        <h1 class="text-4xl font-extrabold text-gray-800 tracking-tight">
            To-Do List App
        </h1>
        <p class="text-gray-400 mt-1 text-sm font-medium">
            Selesaikan harimu, satu tugas dalam satu waktu.
        </p>

        <!-- Notifikasi pesan sukses -->
        <?php if ($message === 'added'): ?>
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)"
             x-transition:leave="transition ease-in duration-300"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-2"
             class="mt-4 inline-flex items-center gap-2 bg-mint-100 text-mint-700 text-sm
                    font-medium px-4 py-2 rounded-full border border-mint-200 animate-pop-in">
            <span>🎉</span> Tugas berhasil ditambahkan!
        </div>
        <?php elseif ($message === 'deleted'): ?>
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)"
             x-transition:leave="transition ease-in duration-300"
             x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
             class="mt-4 inline-flex items-center gap-2 bg-red-50 text-red-600 text-sm
                    font-medium px-4 py-2 rounded-full border border-red-100 animate-pop-in">
            <span>🗑️</span> Tugas berhasil dihapus.
        </div>
        <?php elseif ($message === 'updated'): ?>
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)"
             x-transition:leave="transition ease-in duration-300"
             x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
             class="mt-4 inline-flex items-center gap-2 bg-blue-50 text-blue-600 text-sm
                    font-medium px-4 py-2 rounded-full border border-blue-100 animate-pop-in">
            <span>✏️</span> Tugas berhasil diperbarui.
        </div>
        <?php endif; ?>
    </div>

    <!-- ========================================================
         KARTU STATISTIK
    ======================================================== -->
    <div class="grid gap-3 mb-8 animate-fade-in-up <?= $overdue_tasks > 0 ? 'grid-cols-1 sm:grid-cols-2 xl:grid-cols-4' : 'grid-cols-1 sm:grid-cols-2 md:grid-cols-3' ?>"
         style="animation-delay:0.1s">

        <!-- Total tugas -->
        <div class="bg-white rounded-2xl p-4 text-center shadow-sm border border-gray-100
                    hover:shadow-md hover:-translate-y-0.5 transition-all duration-200">
            <p class="text-3xl font-extrabold text-gray-800"><?= $total_tasks ?></p>
            <p class="text-xs text-gray-400 font-medium mt-0.5">Total</p>
        </div>

        <!-- Tugas aktif -->
        <div class="bg-red-500 rounded-2xl p-4 text-center shadow-sm shadow-mint-200
                    hover:shadow-md hover:-translate-y-0.5 transition-all duration-200">
            <p class="text-3xl font-extrabold text-white"><?= $active_tasks ?></p>
            <p class="text-xs text-white font-medium mt-0.5">Belum Selesai</p>
        </div>

        <!-- Tugas selesai -->
        <div class="bg-green-500 rounded-2xl p-4 text-center shadow-sm shadow-green-200
                    hover:shadow-md hover:-translate-y-0.5 transition-all duration-200">
            <p class="text-3xl font-extrabold text-white"><?= $done_tasks ?></p>
            <p class="text-xs text-white font-medium mt-0.5">Selesai</p>
        </div>

        <!-- Tugas terlambat (hanya muncul jika ada) -->
        <?php if ($overdue_tasks > 0): ?>
        <div class="bg-red-500 rounded-2xl p-4 text-center shadow-sm shadow-red-200
                    hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 animate-pop-in">
            <p class="text-3xl font-extrabold text-white"><?= $overdue_tasks ?></p>
            <p class="text-xs text-red-100 font-medium mt-0.5">Terlambat</p>
        </div>
        <?php endif; ?>
    </div>

    <!-- Progress bar -->
    <?php if ($total_tasks > 0): ?>
    <div class="mb-8 animate-fade-in-up" style="animation-delay:0.15s">
        <div class="flex justify-between text-xs text-gray-400 font-medium mb-1.5">
            <span>Progress hari ini</span>
            <span class="text-mint-600 font-semibold"><?= $progress ?>%</span>
        </div>
        <div class="w-full bg-gray-100 rounded-full h-2.5 overflow-hidden">
            <div class="bg-gradient-to-r from-mint-400 to-emerald-500 h-2.5 rounded-full
                        transition-all duration-1000 ease-out"
                 style="width: <?= $progress ?>%">
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- ========================================================
         FORM TAMBAH TUGAS
    ======================================================== -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 mb-6
                animate-fade-in-up" style="animation-delay:0.2s"
         x-data="{ expanded: false }">

        <form action="actions/add_task.php" method="POST">

            <!-- Input utama -->
            <div class="flex flex-col sm:flex-row gap-3">
                <input
                    type="text"
                    name="title"
                    placeholder="Tambah tugas baru..."
                    required
                    @focus="expanded = true"
                    class="flex-1 bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm
                           text-gray-700 placeholder-gray-400 outline-none
                           focus:ring-2 focus:ring-mint-300 focus:border-mint-400
                           transition-all duration-200"
                >
                <button type="submit"
                    class="w-full sm:w-auto bg-mint-500 hover:bg-mint-600 active:scale-95 text-white font-semibold
                           text-sm px-5 py-3 rounded-xl shadow-sm shadow-mint-200
                           transition-all duration-200 whitespace-nowrap">
                    + Tambah
                </button>
            </div>

            <!-- Opsi tambahan (muncul saat input difokus) -->
            <div x-show="expanded"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 -translate-y-2"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 class="mt-3 grid grid-cols-1 sm:grid-cols-2 gap-3">

                <!-- Pilih prioritas -->
                <div>
                    <label class="text-xs text-gray-400 font-medium mb-1 block">Prioritas</label>
                    <select name="priority"
                        class="w-full bg-gray-50 border border-gray-200 rounded-xl px-3 py-2.5
                               text-sm text-gray-600 outline-none
                               focus:ring-2 focus:ring-mint-300 focus:border-mint-400
                               transition-all duration-200">
                        <option value="sedang">🟡 Sedang</option>
                        <option value="tinggi">🔴 Tinggi</option>
                        <option value="rendah">🟢 Rendah</option>
                    </select>
                </div>

                <!-- Pilih deadline -->
                <div>
                    <label class="text-xs text-gray-400 font-medium mb-1 block">Deadline</label>
                    <input type="date" name="deadline"
                        class="w-full bg-gray-50 border border-gray-200 rounded-xl px-3 py-2.5
                               text-sm text-gray-600 outline-none
                               focus:ring-2 focus:ring-mint-300 focus:border-mint-400
                               transition-all duration-200">
                </div>
            </div>

        </form>
    </div>

    <!-- ========================================================
         FILTER & PENCARIAN
    ======================================================== -->
    <div class="mb-5 space-y-4 animate-fade-in-up" style="animation-delay:0.25s">
        <form action="" method="GET" class="flex flex-col sm:flex-row sm:items-center gap-3">
            <input type="hidden" name="filter" value="<?= htmlspecialchars($filter) ?>">
            <?php if ($viewAll): ?>
                <input type="hidden" name="view" value="all">
            <?php endif; ?>
            <div class="flex-1">
                <label for="search" class="sr-only">Cari tugas</label>
                <input id="search" name="search" type="text"
                       value="<?= htmlspecialchars($search) ?>"
                       placeholder="Cari tugas..."
                       class="w-full bg-white border border-gray-200 rounded-xl px-4 py-3 text-sm text-gray-700
                              focus:ring-2 focus:ring-mint-300 focus:border-mint-400 outline-none transition-all duration-200">
            </div>
            <button type="submit"
                    class="w-full sm:w-auto bg-mint-500 hover:bg-mint-600 active:scale-95 text-white font-semibold
                           text-sm px-5 py-3 rounded-xl shadow-sm shadow-mint-200 transition-all duration-200 whitespace-nowrap">
                Cari
            </button>
        </form>

        <?php if ($filtered_tasks > $limit && !$viewAll): ?>
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 text-xs text-gray-500">
            <span>Menampilkan <?= $limit ?> dari <?= $filtered_tasks ?> tugas.</span>
            <a href="?filter=<?= htmlspecialchars($filter) ?><?= $searchQuery ?>&view=all"
               class="text-mint-600 hover:text-mint-700 font-semibold">
                View All
            </a>
        </div>
        <?php elseif ($viewAll): ?>
        <div class="text-xs text-gray-500">
            Menampilkan semua <?= $filtered_tasks ?> tugas.
        </div>
        <?php endif; ?>

        <div class="flex flex-wrap justify-center gap-2">
        <?php
        // Array tab filter beserta label dan jumlah badge
        $tabs = [
            'all'    => ['label' => 'Semua',       'count' => $total_tasks],
            'active' => ['label' => 'Belum Selesai','count' => $active_tasks],
            'done'   => ['label' => 'Selesai',      'count' => $done_tasks],
        ];
        foreach ($tabs as $key => $tab):
            $isActive = $filter === $key;
        ?>
        <a href="?filter=<?= $key ?><?= $searchQuery ?><?= $viewQuery ?>"
           class="flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-medium
                  transition-all duration-200 <?= $isActive
                    ? 'bg-mint-500 text-white shadow-sm shadow-mint-200'
                    : 'bg-white text-gray-500 border border-gray-100 hover:border-mint-300 hover:text-mint-600' ?>">
            <?= $tab['label'] ?>
            <span class="text-xs px-1.5 py-0.5 rounded-full font-semibold
                         <?= $isActive ? 'bg-mint-400 text-white' : 'bg-gray-100 text-gray-400' ?>">
                <?= $tab['count'] ?>
            </span>
        </a>
        <?php endforeach; ?>
    </div>

    <!-- ========================================================
         DAFTAR TUGAS
    ======================================================== -->
    <!-- Banner peringatan overdue (muncul jika ada tugas terlambat) -->
    <?php if ($overdue_tasks > 0 && $filter !== 'done'): ?>
    <div class="mb-5 p-4 bg-red-50 border border-red-200 rounded-2xl
                flex items-center gap-3 animate-pop-in"
         x-data="{ show: true }" x-show="show">
        <div class="w-9 h-9 bg-red-100 rounded-xl flex items-center justify-center flex-shrink-0">
            <span class="text-lg">⚠️</span>
        </div>
        <div class="flex-1">
            <p class="text-sm font-semibold text-red-700">
                <?= $overdue_tasks ?> tugas melewati deadline!
            </p>
            <p class="text-xs text-red-400 mt-0.5">
                Segera selesaikan atau perbarui tanggal deadlinenya.
            </p>
        </div>
        <!-- Tombol tutup banner -->
        <button @click="show = false"
                class="text-red-300 hover:text-red-500 transition-colors flex-shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>
    <?php endif; ?>

    <div class="space-y-3">

        <?php if (mysqli_num_rows($result) === 0): ?>
        <!-- State kosong -->
        <div class="bg-white rounded-2xl border border-dashed border-gray-200 p-12
                    text-center animate-pop-in">
            <p class="text-4xl mb-3">
                <?= $filter === 'done' ? '🏆' : '🌱' ?>
            </p>
            <p class="text-gray-500 font-medium">
                <?php if ($filter === 'done'): ?>
                    Belum ada tugas yang selesai.
                <?php elseif ($filter === 'active'): ?>
                    Semua tugas sudah selesai! 🎉
                <?php else: ?>
                    Belum ada tugas. Yuk mulai tambahkan!
                <?php endif; ?>
            </p>
        </div>

        <?php else: ?>

        <?php
        // Loop semua tugas dari database
        while ($task = mysqli_fetch_assoc($result)):
            $isDone     = $task['is_done'] == 1;

            // Tentukan warna & label badge prioritas
            $priorityMap = [
                'tinggi' => ['bg' => 'bg-red-50',    'text' => 'text-red-500',    'dot' => 'bg-red-400',   'label' => 'Tinggi'],
                'sedang' => ['bg' => 'bg-amber-50',  'text' => 'text-amber-500',  'dot' => 'bg-amber-400', 'label' => 'Sedang'],
                'rendah' => ['bg' => 'bg-mint-50',   'text' => 'text-mint-600',   'dot' => 'bg-mint-400',  'label' => 'Rendah'],
            ];
            $p = $priorityMap[$task['priority']];

            // ── Logika Deadline ──────────────────────────────────
            $deadlineStr   = '';
            $deadlineClass = 'text-gray-400';
            $deadlineBadge = '';
            $badgeClass    = '';
            $isOverdue     = false;
            $diffDays      = null;

            if (!empty($task['deadline'])) {
                $deadlineTs  = strtotime($task['deadline']);
                $today       = strtotime(date('Y-m-d'));
                $diffDays    = (int)(($deadlineTs - $today) / 86400);
                $deadlineStr = date('d M Y', $deadlineTs);

                if (!$isDone) {
                    if ($diffDays < 0) {
                        $isOverdue     = true;
                        $deadlineClass = 'text-red-500 font-semibold';
                        $deadlineBadge = '⚠️ Terlambat ' . abs($diffDays) . ' hari';
                        $badgeClass    = 'bg-red-100 text-red-600 border border-red-200';
                    } elseif ($diffDays === 0) {
                        $deadlineClass = 'text-orange-500 font-semibold';
                        $deadlineBadge = '🔥 Hari ini!';
                        $badgeClass    = 'bg-orange-100 text-orange-600 border border-orange-200';
                    } elseif ($diffDays <= 2) {
                        $deadlineClass = 'text-amber-500 font-medium';
                        $deadlineBadge = '⏳ ' . $diffDays . ' hari lagi';
                        $badgeClass    = 'bg-amber-100 text-amber-600 border border-amber-200';
                    } else {
                        $deadlineClass = 'text-gray-400';
                        $deadlineBadge = $diffDays . ' hari lagi';
                        $badgeClass    = 'bg-gray-100 text-gray-500 border border-gray-200';
                    }
                }
            }
            // ─────────────────────────────────────────────────────
        ?>

        <!-- TASK ITEM -->
        <div class="task-item group bg-white rounded-2xl p-4
                    shadow-sm hover:shadow-md hover:-translate-y-0.5
                    transition-all duration-200 animate-slide-in
                    <?= $isDone    ? 'opacity-60 border border-gray-100' :
                       ($isOverdue ? 'border-2 border-red-300 bg-red-50/30' : 'border border-gray-100') ?>"
             x-data="{ confirmDelete: false }">

            <div class="flex items-start gap-3">

                <!-- Tombol centang (toggle selesai) -->
                <a href="actions/toggle_done.php?id=<?= $task['id'] ?>&filter=<?= $filter ?>"
                   class="mt-0.5 flex-shrink-0 w-5 h-5 rounded-full border-2 flex items-center justify-center
                          transition-all duration-200 cursor-pointer
                          <?= $isDone
                            ? 'bg-mint-500 border-mint-500 text-white'
                            : 'border-gray-300 hover:border-mint-400' ?>">
                    <?php if ($isDone): ?>
                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0
                             01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                              clip-rule="evenodd"/>
                    </svg>
                    <?php endif; ?>
                </a>

                <!-- Konten tugas -->
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-gray-800 leading-snug
                               <?= $isDone ? 'line-through text-gray-400' : '' ?>">
                        <?= htmlspecialchars($task['title']) ?>
                    </p>

                    <!-- Meta: prioritas & deadline -->
                    <div class="flex flex-col sm:flex-row sm:flex-wrap items-start sm:items-center gap-2 mt-1.5">

                        <!-- Badge prioritas -->
                        <span class="inline-flex items-center gap-1 text-xs font-medium px-2 py-0.5
                                     rounded-full <?= $p['bg'] ?> <?= $p['text'] ?>">
                            <span class="w-1.5 h-1.5 rounded-full <?= $p['dot'] ?>"></span>
                            <?= $p['label'] ?>
                        </span>

                        <!-- Deadline -->
                        <?php if ($deadlineStr): ?>
                        <span class="text-xs <?= $deadlineClass ?> flex items-center gap-1">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0
                                     00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <?= $deadlineStr ?>
                        </span>

                        <!-- Badge status deadline (Terlambat / Hari ini / X hari lagi) -->
                        <?php if ($deadlineBadge && !$isDone): ?>
                        <span class="text-xs font-semibold px-2 py-0.5 rounded-full <?= $badgeClass ?>">
                            <?= $deadlineBadge ?>
                        </span>
                        <?php endif; ?>
                        <?php endif; ?>

                    </div>
                </div>

                <!-- Tombol aksi -->
                <div class="flex items-center gap-1 opacity-100 sm:opacity-0 sm:group-hover:opacity-100
                            transition-opacity duration-200 flex-shrink-0">

                    <!-- Tombol Edit -->
                    <a href="edit_task.php?id=<?= $task['id'] ?>"
                       class="p-1.5 text-gray-400 hover:text-blue-500 hover:bg-blue-50
                              rounded-lg transition-all duration-150">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5
                                     m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                    </a>

                    <!-- Tombol Hapus (dengan konfirmasi Alpine.js) -->
                    <button @click="confirmDelete = true"
                            class="p-1.5 text-gray-400 hover:text-red-500 hover:bg-red-50
                                   rounded-lg transition-all duration-150">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0
                                     01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0
                                     00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Modal konfirmasi hapus -->
            <div x-show="confirmDelete"
                 x-transition:enter="transition ease-out duration-150"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 class="mt-3 p-3 bg-red-50 rounded-xl border border-red-100 flex flex-col sm:flex-row items-start sm:items-center
                        justify-between gap-3">
                <p class="text-xs text-red-600 font-medium">Yakin ingin menghapus tugas ini?</p>
                <div class="flex gap-2 flex-shrink-0">
                    <button @click="confirmDelete = false"
                            class="text-xs px-3 py-1.5 bg-white border border-gray-200 text-gray-500
                                   rounded-lg hover:bg-gray-50 transition-colors">
                        Batal
                    </button>
                    <a href="actions/delete_task.php?id=<?= $task['id'] ?>&filter=<?= $filter ?>"
                       class="text-xs px-3 py-1.5 bg-red-500 text-white rounded-lg
                              hover:bg-red-600 transition-colors font-medium">
                        Hapus
                    </a>
                </div>
            </div>

        </div>
        <?php endwhile; ?>
        <?php endif; ?>

    </div><!-- end daftar tugas -->

</div><!-- end wrapper -->

<?php
// Tutup koneksi database
mysqli_close($conn);

// Include footer
include 'includes/footer.php';
?>