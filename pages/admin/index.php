<?php
Session::role_include('admin');
?>

<?php
Component::include('admin/header', [
    'activeTab' => "dashboard",
    'title' => "Dashboard",
    'subtitle' => "Ringkasan data katalog, transaksi, laporan, dan akun dari basis data."
]);
?>
<section id="view-dashboard" class="admin-view-panel active" data-query-url="<?= esc(route('/admin/get')) ?>">
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card h-100 rounded-3">
                <div class="card-body d-flex flex-column justify-content-between">
                    <span class="admin-stat-title">Barang di katalog</span>
                    <strong class="admin-stat-value" data-stat="products">0</strong>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card h-100 rounded-3">
                <div class="card-body d-flex flex-column justify-content-between">
                    <span class="admin-stat-title">Kategori</span>
                    <strong class="admin-stat-value" data-stat="categories">0</strong>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card h-100 rounded-3">
                <div class="card-body d-flex flex-column justify-content-between">
                    <span class="admin-stat-title">Laporan menunggu</span>
                    <strong class="admin-stat-value" data-stat="report_users">0</strong>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card h-100 rounded-3">
                <div class="card-body d-flex flex-column justify-content-between">
                    <span class="admin-stat-title">Pengguna aktif</span>
                    <strong class="admin-stat-value" data-stat="users">0</strong>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-12 col-lg-4">
            <div class="card h-100 rounded-3">
                <div class="card-body">
                    <div class="pb-3 mb-3 border-bottom">
                        <h2 class="h5 fw-bold mb-1">Analitik Pengguna</h2>
                        <p class="small text-body-secondary mb-0">Data sebaran pengguna berdasarkan kampus</p>
                    </div>
                    <div id="adminCampusChartArea" class="d-flex flex-column align-items-center gap-3">
                        <div class="admin-campus-chart-canvas-wrap">
                            <canvas id="adminCampusChart" role="img" aria-label="Diagram lingkaran sebaran pengguna berdasarkan kampus">
                                Sebaran pengguna berdasarkan kampus.
                            </canvas>
                        </div>
                        <ul id="adminCampusLegend" class="admin-campus-legend w-100" aria-label="Jumlah pengguna berdasarkan kampus"></ul>
                    </div>
                    <p id="adminCampusEmpty" class="admin-data-state d-none">Belum ada pengguna terdaftar untuk ditampilkan.</p>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-8">
            <div class="card h-100 rounded-3">
                <div class="card-body">
                    <div class="d-flex flex-wrap align-items-start justify-content-between gap-3 pb-3 mb-3 border-bottom">
                        <div>
                            <h2 class="h5 fw-bold mb-1">Tren Aktivitas</h2>
                            <p class="small text-body-secondary mb-0">Barang ditambahkan dan invoice dibuat per periode.</p>
                        </div>
                        <div class="d-flex flex-wrap align-items-center gap-2">
                            <label class="small fw-semibold mb-0" for="adminTrendPeriod">Periode :</label>
                            <select id="adminTrendPeriod" class="form-select form-select-sm w-auto">
                                <option value="week">Minggu</option>
                                <option value="month" selected>Bulan</option>
                                <option value="year">Tahun</option>
                            </select>
                            <label class="small fw-semibold mb-0" for="adminTrendCategory">Kategori :</label>
                            <select id="adminTrendCategory" class="form-select form-select-sm w-auto">
                                <option value="0">Semua kategori</option>
                            </select>
                        </div>
                    </div>
                    <div class="admin-trend-chart-wrap">
                        <canvas id="adminTrendChart" role="img" aria-label="Grafik garis barang ditambahkan dan invoice dibuat per periode"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-12">
            <div class="card rounded-3">
                <div class="card-body">
                    <div class="pb-3 mb-3 border-bottom">
                        <h2 class="h5 fw-bold mb-1">Aktivitas terbaru</h2>
                        <p class="small text-body-secondary mb-0">Sepuluh aktivitas terbaru dari katalog, transaksi, dan akun.</p>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle text-center mb-0" id="adminActivityTable">
                            <thead>
                                <tr>
                                    <th class="dt-head-center" style="width: 70px;">No.</th>
                                    <th class="dt-head-center" style="width: 150px;">Tipe</th>
                                    <th class="dt-head-center">Aktivitas</th>
                                    <th class="dt-head-center text-start" style="width: 50%;">Detail</th>
                                    <th class="dt-head-center text-end" style="width: 190px;">Waktu</th>
                                </tr>
                            </thead>
                            <tbody id="adminActivityList"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php Component::flush() ?>
<script src="<?= asset('js/lib/chart.umd.min.js') ?>"></script>
<script src="<?= asset('js/dashboard.js') ?>" defer></script>
<?php $scripts = Component::endFlush() ?>

<?php Component::include('admin/footer', compact('scripts')); ?>
