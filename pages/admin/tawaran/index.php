<?php
Session::role_include('admin');

Component::include('admin/header', [
    'activeTab' => 'tawaran',
    'title' => 'Tawaran',
    'subtitle' => 'Pantau tawaran harga antara pembeli dan penjual di seluruh kampus.'
]);
?>
<section id="view-tawaran" class="admin-view-panel active">
    <div class="card rounded-3">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle text-center mb-0" id="admin-tawaran-table" data-query-url="<?= esc(route('/admin/tawaran/get')) ?>">
                    <thead>
                        <tr>
                            <th class="dt-head-center" style="width: 70px;">No.</th>
                            <th class="dt-head-center">Barang</th>
                            <th class="dt-head-center">Pembeli</th>
                            <th class="dt-head-center">Penjual</th>
                            <th class="dt-head-center">Harga Tawaran</th>
                            <th class="dt-head-center">Status</th>
                            <th class="dt-head-center">Tanggal</th>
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
    const tawaranTable = document.getElementById('admin-tawaran-table');
    const queryUrl = tawaranTable.dataset.queryUrl;
    const tawaranStateClasses = {
        menunggu: 'text-bg-warning',
        balik: 'text-bg-info',
        ditutup: 'text-bg-secondary'
    };
    const tawaranStateLabels = {
        menunggu: 'Menunggu penjual',
        balik: 'Tawaran balik',
        ditutup: 'Ditutup'
    };

    new DataTable(tawaranTable, {
        processing: true,
        serverSide: true,
        columnDefs: [{ targets: '_all', className: 'dt-center' }],
        ajax: queryUrl + '?query=table',
        columns: [
            { data: null, orderable: false, searchable: false, render: (_data, _type, _row, meta) => Number(meta.settings?._iDisplayStart ?? 0) + Number(meta.row ?? 0) + 1 },
            { data: null, render: (_data, _type, row) => `<strong>${esc(row.product_title || '-')}</strong><div class="small text-body-secondary">Harga: Rp ${Number(row.asking_price || 0).toLocaleString('id-ID')}</div>` },
            { data: 'buyer_name', render: value => esc(value || '-') },
            { data: 'seller_name', render: value => esc(value || '-') },
            { data: 'offer_price', render: value => `Rp ${Number(value || 0).toLocaleString('id-ID')}` },
            { data: 'state', render: value => `<span class="badge ${tawaranStateClasses[value] || 'text-bg-secondary'}">${esc(tawaranStateLabels[value] || value || '-')}</span>` },
            {
                data: 'created_at',
                render: value => {
                    if (!value) return '-';
                    const date = new Date(value.replace(' ', 'T'));
                    if (Number.isNaN(date.getTime())) return '-';
                    const pad = number => String(number).padStart(2, '0');
                    return `${date.getDate()}-${date.getMonth() + 1}-${date.getFullYear()} ${pad(date.getHours())}:${pad(date.getMinutes())}`;
                }
            }
        ],
        drawCallback: () => lucide.createIcons(),
        layout: { topStart: 'pageLength', topEnd: 'search', bottomStart: 'info', bottomEnd: { paging: { firstLast: false } } },
        language: { emptyTable: 'Belum ada tawaran.', processing: 'Memuat tawaran…' }
    });
</script>
<?php $scripts = Component::endFlush(); ?>

<?php Component::include('admin/footer', ['scripts' => $scripts]); ?>
