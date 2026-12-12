<?php
Session::role_include('admin');

Component::include('admin/header', [
    'activeTab' => 'logs',
    'title' => 'Log Aktivitas',
    'subtitle' => 'Riwayat lengkap aktivitas katalog, transaksi, laporan, dan akun.'
]);
?>
<section id="view-logs" class="admin-view-panel active">
    <div class="card rounded-3">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle text-center mb-0" id="admin-log-table" data-query-url="<?= esc(route('/admin/logs/get')) ?>">
                    <thead>
                        <tr>
                            <th class="dt-head-center" style="width: 70px;">No.</th>
                            <th class="dt-head-center" style="width: 150px;">Tipe</th>
                            <th class="dt-head-center">Aktivitas</th>
                            <th class="dt-head-center" style="width: 50%;">Detail</th>
                            <th class="dt-head-center text-end" style="width: 190px;">Waktu</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<?php Component::flush(); ?>
<script>
    const logTable = document.getElementById('admin-log-table');
    const queryUrl = logTable.dataset.queryUrl;
    const logTypeClasses = {
        product_added: 'text-bg-success',
        purchase: 'text-bg-primary',
        offer: 'text-bg-info',
        invoice: 'text-bg-secondary',
        report: 'text-bg-warning',
        user: 'text-bg-dark'
    };

    new DataTable(logTable, {
        processing: true,
        serverSide: true,
        columnDefs: [{ targets: '_all', className: 'dt-center' }],
        order: [[4, 'desc']],
        ajax: queryUrl + '?query=table',
        columns: [
            { data: null, orderable: false, searchable: false, render: (_data, _type, _row, meta) => Number(meta.settings?._iDisplayStart ?? 0) + Number(meta.row ?? 0) + 1 },
            { data: 'type', render: value => `<span class="badge ${logTypeClasses[value] || 'text-bg-secondary'}">${esc(value || '-')}</span>` },
            { data: 'label', render: value => esc(value || '-') },
            { data: 'detail', className: 'text-start', render: value => esc(value || '-') },
            { data: 'happened_at', className: 'text-end', render: value => esc(formatDateTime(value)) }
        ],
        drawCallback: () => lucide.createIcons(),
        layout: { topStart: 'pageLength', topEnd: 'search', bottomStart: 'info', bottomEnd: { paging: { firstLast: false } } },
        language: { emptyTable: 'Belum ada aktivitas tercatat.', processing: 'Memuat log…' }
    });
</script>
<?php $scripts = Component::endFlush(); ?>

<?php Component::include('admin/footer', ['scripts' => $scripts]); ?>
