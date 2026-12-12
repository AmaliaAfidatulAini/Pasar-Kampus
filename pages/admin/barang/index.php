<?php
Session::role_include('admin');

Component::include('admin/header', [
    'activeTab' => 'barang',
    'title' => 'Manajemen Barang',
    'subtitle' => 'Monitoring barang preloved mahasiswa, verifikasi kelayakan foto, dan take-down barang palsu atau melanggar.'
]);
?>
<section id="view-barang" class="admin-view-panel active">
    <div class="card rounded-3">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle text-center mb-0" id="admin-product-table" data-query-url="<?= esc(route('/admin/barang/get')) ?>">
                    <thead>
                        <tr>
                            <th class="dt-head-center">No</th>
                            <th class="dt-head-center">Nama Barang</th>
                            <th class="dt-head-center">Penjual</th>
                            <th class="dt-head-center">Kategori</th>
                            <th class="dt-head-center">Status</th>
                            <th class="dt-head-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<div class="modal fade" id="modalDetailBarang" tabindex="-1" aria-labelledby="detailBarangTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content rounded-3">
            <div class="modal-header">
                <h2 class="modal-title h5 fw-bold" id="detailBarangTitle">Detail Barang</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="card bg-body-tertiary border-0">
                    <div class="card-body">
                        <p class="fw-semibold mb-2">Informasi Barang</p>
                        <dl class="row small mb-0">
                            <dt class="col-4 fw-normal text-body-secondary mb-2">ID Barang:</dt>
                            <dd class="col-8 mb-2" id="detailBarangId"></dd>
                            <dt class="col-4 fw-normal text-body-secondary mb-2">Nama Barang:</dt>
                            <dd class="col-8 mb-2" id="detailBarangNama"></dd>
                            <dt class="col-4 fw-normal text-body-secondary mb-2">Penjual:</dt>
                            <dd class="col-8 mb-2" id="detailBarangPenjual"></dd>
                            <dt class="col-4 fw-normal text-body-secondary mb-2">Deskripsi:</dt>
                            <dd class="col-8 mb-2" id="detailBarangDescription"></dd>
                            <dt class="col-4 fw-normal text-body-secondary mb-2">Harga:</dt>
                            <dd class="col-8 mb-2" id="detailBarangPrice"></dd>
                            <dt class="col-4 fw-normal text-body-secondary mb-2">Harga Asli:</dt>
                            <dd class="col-8 mb-2" id="detailBarangOriginalPrice"></dd>
                            <dt class="col-4 fw-normal text-body-secondary mb-2">Metode Pengiriman:</dt>
                            <dd class="col-8 mb-2" id="detailBarangDeliveryMethod"></dd>
                            <dt class="col-4 fw-normal text-body-secondary mb-2">Status Barang:</dt>
                            <dd class="col-8 mb-2"><span id="detailBarangStatus"></span></dd>
                        </dl>
                    </div>
                </div>
                <div class="alert alert-info small mb-0 mt-3">Catatan Sistem: Hak akses Admin dibatasi. Admin hanya dapat memantau status transaksi tanpa bisa mengubah keputusan ACC/Tolak penjual.</div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<?php Component::flush(); ?>
<script>
    const productTable = document.getElementById('admin-product-table');
    const queryUrl = productTable.dataset.queryUrl;
    const lifecycleBadge = {
        'Dijual': 'text-bg-success',
        'Pemesanan': 'text-bg-info',
        'Pengambilan': 'text-bg-warning',
        'Terjual': 'text-bg-secondary'
    };

    function openDetailBarang(product) {
        document.getElementById('detailBarangId').textContent = product.id || '-';
        document.getElementById('detailBarangNama').textContent = product.nama || '-';
        document.getElementById('detailBarangPenjual').textContent = product.penjual || '-';
        document.getElementById('detailBarangDescription').textContent = product.description || '-';
        document.getElementById('detailBarangPrice').textContent = product.price == null ? '-' : `Rp ${Number(product.price).toLocaleString('id-ID')}`;
        document.getElementById('detailBarangOriginalPrice').textContent = product.original_price == null ? '-' : `Rp ${Number(product.original_price).toLocaleString('id-ID')}`;
        document.getElementById('detailBarangDeliveryMethod').textContent = product.delivery_method || '-';
        const status = document.getElementById('detailBarangStatus');
        status.textContent = product.lifecycle_label || '-';
        status.className = `badge ${lifecycleBadge[product.lifecycle_label] ?? 'text-bg-danger'}`;
        showModal('modalDetailBarang');
    }

    async function loadProduct(button, callback) {
        button.disabled = true;
        try {
            const response = await fetch(`${queryUrl}?${new URLSearchParams({ query: 'detail', id: button.dataset.id })}`, {
                headers: { Accept: 'application/json' }
            });
            const product = await response.json();
            if (!response.ok) throw new Error(product.error || 'Gagal memuat barang.');
            callback(product);
        } catch (error) {
            Swal.fire('Gagal memuat barang', error.message, 'error');
        } finally {
            button.disabled = false;
        }
    }

    new DataTable(productTable, {
        processing: true,
        serverSide: true,
        columnDefs: [{ targets: '_all', className: 'dt-center' }],
        ajax: queryUrl + '?query=table',
        columns: [
            {
                data: null,
                orderable: false,
                searchable: false,
                render: (_data, _type, _row, meta) => Number(meta.settings?._iDisplayStart ?? 0) + Number(meta.row ?? 0) + 1
            },
            { data: 'nama', className: 'text-start', render: value => esc(value || '-') },
            { data: 'penjual', render: value => esc(value || '-') },
            { data: 'kategori', render: value => esc(value || '-') },
            {
                data: 'lifecycle_label',
                render: value => `<span class="badge ${lifecycleBadge[value] ?? 'text-bg-danger'}">${esc(value || '-')}</span>`
            },
            {
                data: null,
                orderable: false,
                searchable: false,
                render: (_data, _type, row) => `<div class="d-inline-flex gap-2"><button type="button" class="btn btn-sm btn-secondary rounded-3" data-action="detail" data-id="${Number(row.id)}" data-bs-toggle="tooltip" data-bs-title="Detail" aria-label="Detail"><i data-lucide="eye" aria-hidden="true"></i></button><form method="post" action="<?= esc(route('/admin/barang/post')) ?>" class="d-inline" data-delete-form><input type="hidden" name="target" value="delete"><input type="hidden" name="id" value="${Number(row.id)}"><button type="submit" class="btn btn-sm btn-danger rounded-3" data-bs-toggle="tooltip" data-bs-title="Hapus" aria-label="Hapus"><i data-lucide="trash-2" aria-hidden="true"></i></button></form></div>`
            }
        ],
        drawCallback: () => {
            lucide.createIcons();
            initTooltips();
            document.querySelectorAll('[data-delete-form]').forEach(form => {
                if (form.dataset.confirmBound) return;
                form.dataset.confirmBound = 'true';
                form.addEventListener('submit', async event => {
                    event.preventDefault();
                    const result = await Swal.fire({ title: 'Hapus barang?', text: 'Barang akan dihapus dari katalog.', icon: 'warning', showCancelButton: true, confirmButtonText: 'Hapus', cancelButtonText: 'Batal' });
                    if (result.isConfirmed) form.submit();
                });
            });
        },
        layout: { topStart: 'pageLength', topEnd: 'search', bottomStart: 'info', bottomEnd: { paging: { firstLast: false } } },
        language: { emptyTable: 'Belum ada barang di katalog.', processing: 'Memuat barang…' }
    });

    productTable.addEventListener('click', event => {
        const detailButton = event.target.closest('[data-action="detail"][data-id]');
        if (detailButton) loadProduct(detailButton, openDetailBarang);
    });
</script>
<?php $scripts = Component::endFlush(); ?>
<?php Component::include('admin/footer', ['scripts' => $scripts]); ?>
