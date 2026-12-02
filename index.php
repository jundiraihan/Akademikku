<?php
if (!defined("AKADEMIKKU_APP")) {
    http_response_code(404);
    exit;
}

require_once __DIR__ . "/partials.php";
pageHeader("Dashboard", $flash);
$exportUrl = "index.php?" . http_build_query(array_merge($filters, [
    "sort" => $sort,
    "direction" => $direction,
    "action" => "export"
]));
$sortUrl = function ($column) use ($filters, $sort, $direction, $section) {
    $nextDirection = ($sort === $column && $direction === "ASC") ? "DESC" : "ASC";
    return "index.php?" . http_build_query(array_merge($filters, [
        "sort" => $column,
        "direction" => $nextDirection,
        "section" => $section === "active" ? "active" : "data"
    ])) . "#data";
};
$maximumSemesterCount = max(1, max($statistics["semesters"]));
?>
<section class="page-heading">
    <div><p class="eyebrow">RINGKASAN AKADEMIK</p><h1>Dashboard</h1>
        <p>Ringkasan dan pengelolaan data mata kuliah dalam satu tempat.</p></div>
    <a class="button primary" href="index.php?action=create"><?= icon("plus") ?> Tambah Mata Kuliah</a>
</section>

<section class="stats-grid" aria-label="Statistik mata kuliah">
    <article class="stat-card"><span class="stat-icon navy"><?= icon("book") ?></span><div><span>Total Mata Kuliah</span><strong><?= e($statistics["total"]) ?></strong><small>Seluruh data terdaftar</small></div></article>
    <article class="stat-card"><span class="stat-icon green"><?= icon("check") ?></span><div><span>Mata Kuliah Aktif</span><strong><?= e($statistics["active"]) ?></strong><small>Sedang ditawarkan</small></div></article>
    <article class="stat-card"><span class="stat-icon amber"><?= icon("grid") ?></span><div><span>Tidak Aktif</span><strong><?= e($statistics["inactive"]) ?></strong><small>Tidak ditawarkan saat ini</small></div></article>
    <article class="stat-card"><span class="stat-icon blue"><?= icon("book") ?></span><div><span>Program Studi</span><strong><?= e($statistics["programs"]) ?></strong><small>Memiliki data mata kuliah</small></div></article>
</section>

<section class="charts-grid" aria-label="Visualisasi data">
    <article class="panel chart-panel">
        <div class="panel-heading"><div><h2>Distribusi per Semester</h2><p>Jumlah mata kuliah pada setiap semester.</p></div><span class="chart-badge">8 semester</span></div>
        <div class="bar-chart" role="img" aria-label="Grafik jumlah mata kuliah per semester">
            <?php foreach ($statistics["semesters"] as $semester => $count): ?>
                <div class="bar-column"><span class="bar-value"><?= e($count) ?></span><div class="bar-track"><span class="bar-fill" style="height: <?= $count ? max(8, (int)round($count / $maximumSemesterCount * 100)) : 0 ?>%"></span></div><span class="bar-label">Sem <?= e($semester) ?></span></div>
            <?php endforeach; ?>
        </div>
    </article>
    <article class="panel chart-panel status-chart-panel">
        <div class="panel-heading"><div><h2>Status Perkuliahan</h2><p>Perbandingan mata kuliah aktif dan tidak aktif.</p></div></div>
        <?php $statusTotal = max(1, $statistics["active"] + $statistics["inactive"]); ?>
        <div class="status-chart" role="img" aria-label="Grafik status mata kuliah: <?= e($statistics["active"]) ?> aktif dan <?= e($statistics["inactive"]) ?> tidak aktif">
            <div class="donut-chart" style="--active-share: <?= (int)round($statistics["active"] / $statusTotal * 100) ?>%"><div><strong><?= e($statistics["total"]) ?></strong><span>mata kuliah</span></div></div>
            <div class="chart-legend"><div><span class="legend-dot active-dot"></span><span>Aktif</span><strong><?= e($statistics["active"]) ?></strong></div><div><span class="legend-dot inactive-dot"></span><span>Tidak Aktif</span><strong><?= e($statistics["inactive"]) ?></strong></div></div>
        </div>
    </article>
</section>

<section class="overview-grid" aria-label="Informasi akademik terbaru">
    <article class="panel latest-panel">
        <div class="panel-heading">
            <div><h2>Baru Ditambahkan</h2><p>Mata kuliah dengan ID data terbaru.</p></div>
            <a class="text-link" href="index.php?section=data#data">Lihat semua <?= icon("list") ?></a>
        </div>
        <?php if ($latestCourses): ?>
            <ul class="latest-list">
                <?php foreach ($latestCourses as $course): ?>
                    <li>
                        <span class="latest-mark"><?= icon("book") ?></span>
                        <span class="latest-copy"><strong><?= e($course["NamaMataKuliah"]) ?></strong><small><?= e($course["KodeMataKuliah"]) ?> <span>·</span> <?= e($course["ProgramStudi"]) ?></small></span>
                        <span class="latest-meta"><span class="badge <?= $course["Status"] === "Aktif" ? "green" : "red" ?>"><span></span><?= e($course["Status"]) ?></span><small>Sem. <?= e($course["Semester"]) ?></small></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <div class="latest-empty">Belum ada mata kuliah. <a href="index.php?action=create">Tambahkan data pertama</a></div>
        <?php endif; ?>
    </article>
    <aside class="panel academic-note">
        <span class="note-kicker">GAMBARAN AKADEMIK</span>
        <h2>Data yang tertata, perkuliahan yang terarah.</h2>
        <p>Saat ini terdapat <strong><?= e($statistics["programs"]) ?> program studi</strong> dengan <?= e($statistics["total"]) ?> mata kuliah terdaftar. <?= e($statistics["active"]) ?> mata kuliah berstatus aktif.</p>
        <div class="note-rule"></div>
        <a class="button secondary" href="index.php?action=create"><?= icon("plus") ?> Entri mata kuliah</a>
    </aside>
</section>

<section class="panel data-panel">
    <div id="data"></div>
    <div class="panel-heading data-heading"><div><h2>Daftar Mata Kuliah</h2><p>Cari, filter, dan kelola data mata kuliah.</p></div><a class="button secondary export-button" href="<?= e($exportUrl) ?>"><?= icon("download") ?> Export CSV</a></div>
    <form class="filter-form" method="GET" action="index.php">
        <input type="hidden" name="section" value="data">
        <label class="search-field"><span class="sr-only">Cari kode atau nama mata kuliah</span><?= icon("search") ?><input type="search" name="search" placeholder="Cari kode atau nama mata kuliah..." value="<?= e($filters["search"]) ?>"></label>
        <label><span class="sr-only">Filter program studi</span><select name="program"><option value="">Semua Program Studi</option><?php foreach ($programs as $program): ?><option value="<?= e($program) ?>" <?= $filters["program"] === $program ? "selected" : "" ?>><?= e($program) ?></option><?php endforeach; ?></select></label>
        <label><span class="sr-only">Filter semester</span><select name="semester"><option value="">Semua Semester</option><?php for ($semester = 1; $semester <= 8; $semester++): ?><option value="<?= e($semester) ?>" <?= $filters["semester"] === (string)$semester ? "selected" : "" ?>>Semester <?= e($semester) ?></option><?php endfor; ?></select></label>
        <label><span class="sr-only">Filter status</span><select name="status"><option value="">Semua Status</option><option value="Aktif" <?= $filters["status"] === "Aktif" ? "selected" : "" ?>>Aktif</option><option value="Tidak Aktif" <?= $filters["status"] === "Tidak Aktif" ? "selected" : "" ?>>Tidak Aktif</option></select></label>
        <button class="button filter-button" type="submit"><?= icon("filter") ?> Filter</button>
        <a class="button reset-button" href="index.php">Reset</a>
    </form>

    <div class="table-summary"><span>Menampilkan <strong><?= e($firstRow) ?>–<?= e($lastRow) ?></strong> dari <strong><?= e($totalRows) ?></strong> mata kuliah</span><?php if ($filters["search"] !== "" || $filters["program"] !== "" || $filters["semester"] !== "" || $filters["status"] !== ""): ?><span class="filter-active"><?= icon("filter") ?> Filter aktif</span><?php endif; ?></div>
    <div class="table-wrap">
        <table>
            <thead><tr>
                <th><a class="sort-link" href="<?= e($sortUrl("kode")) ?>">Kode <?= $sort === "kode" ? ($direction === "ASC" ? "↑" : "↓") : "" ?></a></th>
                <th><a class="sort-link" href="<?= e($sortUrl("nama")) ?>">Nama Mata Kuliah <?= $sort === "nama" ? ($direction === "ASC" ? "↑" : "↓") : "" ?></a></th>
                <th>Program Studi</th>
                <th><a class="sort-link" href="<?= e($sortUrl("semester")) ?>">Semester <?= $sort === "semester" ? ($direction === "ASC" ? "↑" : "↓") : "" ?></a></th>
                <th>SKS</th><th>Status</th><th>Aksi</th>
            </tr></thead>
            <tbody>
            <?php if (!$mata_kuliah): ?>
                <tr><td colspan="7"><div class="empty-state"><span class="empty-icon"><?= icon("search") ?></span><strong><?= $totalRows === 0 && !$filters["search"] && !$filters["program"] && !$filters["semester"] && !$filters["status"] ? "Belum ada data mata kuliah" : "Data tidak ditemukan" ?></strong><span><?= $totalRows === 0 && !$filters["search"] && !$filters["program"] && !$filters["semester"] && !$filters["status"] ? "Tambahkan mata kuliah pertama untuk memulai." : "Coba ubah kata kunci atau reset filter." ?></span><?php if ($totalRows === 0 && !$filters["search"] && !$filters["program"] && !$filters["semester"] && !$filters["status"]): ?><a href="index.php?action=create">Tambah Mata Kuliah</a><?php else: ?><a href="index.php">Reset filter</a><?php endif; ?></div></td></tr>
            <?php else: foreach ($mata_kuliah as $row): ?>
                <tr>
                    <td><span class="code-chip"><?= e($row["KodeMataKuliah"]) ?></span></td>
                    <td><strong class="course-name"><?= e($row["NamaMataKuliah"]) ?></strong></td>
                    <td><?= e($row["ProgramStudi"]) ?></td>
                    <td>Semester <?= e($row["Semester"]) ?></td>
                    <td><?= e($row["SKS"]) ?> SKS</td>
                    <td><span class="badge <?= $row["Status"] === "Aktif" ? "green" : "red" ?>"><span></span><?= e($row["Status"]) ?></span></td>
                    <td><div class="actions">
                        <a class="action-link detail-action" href="index.php?action=detail&id=<?= e($row["IdMataKuliah"]) ?>" aria-label="Detail <?= e($row["NamaMataKuliah"]) ?>" title="Detail"><?= icon("eye") ?></a>
                        <a class="action-link edit-action" href="index.php?action=edit&id=<?= e($row["IdMataKuliah"]) ?>" aria-label="Edit <?= e($row["NamaMataKuliah"]) ?>" title="Edit"><?= icon("edit") ?></a>
                        <form method="POST" action="index.php?action=delete" onsubmit="return confirm('Yakin ingin menghapus mata kuliah ini?')">
                            <?= csrfField() ?><input type="hidden" name="id" value="<?= e($row["IdMataKuliah"]) ?>">
                            <button class="action-link delete-action" type="submit" aria-label="Hapus <?= e($row["NamaMataKuliah"]) ?>" title="Hapus"><?= icon("trash") ?></button>
                        </form>
                    </div></td>
                </tr>
            <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
    <?php if ($totalPages > 1): ?>
    <nav class="pagination" aria-label="Navigasi halaman">
        <span>Halaman <?= e($page) ?> dari <?= e($totalPages) ?></span><div>
        <?php if ($page > 1): ?><a href="<?= e("index.php?" . http_build_query(array_merge($filters, ["sort" => $sort, "direction" => $direction, "page" => $page - 1, "section" => $section === "active" ? "active" : "data"]))) ?>#data">&larr; Sebelumnya</a><?php endif; ?>
        <?php if ($page < $totalPages): ?><a href="<?= e("index.php?" . http_build_query(array_merge($filters, ["sort" => $sort, "direction" => $direction, "page" => $page + 1, "section" => $section === "active" ? "active" : "data"]))) ?>#data">Berikutnya &rarr;</a><?php endif; ?>
        </div>
    </nav>
    <?php endif; ?>
</section>
<?php pageFooter(); ?>
