<?php
Session::role_include('admin');
?>

<?php Component::flush(); ?>
    <button type="button" class="btn btn-primary d-inline-flex align-items-center gap-2" onclick="openAddKategoriModal()">
        <i data-lucide="plus" aria-hidden="true"></i>Tambah Data
    </button>
<?php $actionBtn = Component::endFlush(); ?>

<?php
Component::include('admin/header', [
    'activeTab' => 'kategori',
    'title' => 'Manajemen Kategori',
    'subtitle' => 'Kelola kategori yang digunakan untuk mengatur katalog barang.',
    'actionBtn' => $actionBtn
]);
?>

<section id="view-kategori" class="admin-view-panel active">
    <div class="card rounded-3">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle text-center mb-0" id="admin-category-table" data-query-url="<?= esc(route('/admin/kategori/get')) ?>">
                    <thead>
                        <tr>
                            <th class="dt-head-center" style="width: 70px;">No.</th>
                            <th class="dt-head-center">Nama</th>
                            <th class="dt-head-center">Jumlah</th>
                            <th class="dt-head-center" style="width: 170px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<div class="modal fade" id="modalKategori" tabindex="-1" aria-labelledby="kategoriModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-3">
            <div class="modal-header">
                <h2 id="kategoriModalTitle" class="modal-title h5 fw-bold">Tambah Kategori</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <form id="kategoriForm" method="post" action="<?= esc(route('/admin/kategori/post')) ?>">
                <div class="modal-body">
                    <input type="hidden" name="target" value="create">
                    <input type="hidden" name="id" value="">
                    <div class="mb-3">
                        <label class="form-label" for="kategoriNama">Nama Kategori <span class="text-danger">*</span></label>
                        <input type="text" name="nama" id="kategoriNama" required class="form-control" placeholder="Buku">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" id="kategoriSaveButton">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php Component::flush(); ?>
<script>
    function openAddKategoriModal() {
        const form = document.getElementById('kategoriForm');
        if (!form) return;
        form.reset();
        form.elements.id.value = '';
        form.elements.target.value = 'create';
        document.getElementById('kategoriModalTitle').textContent = 'TAMBAH KATEGORI';
        document.getElementById('kategoriSaveButton').textContent = 'Tambah';
        showModal('modalKategori');
    }

    function openEditKategoriModal(category) {
        const form = document.getElementById('kategoriForm');
        if (!form) return;
        form.elements.target.value = 'update';
        form.elements.id.value = category.id;
        form.elements.nama.value = category.nama;
        document.getElementById('kategoriModalTitle').textContent = 'EDIT KATEGORI';
        document.getElementById('kategoriSaveButton').textContent = 'Simpan';
        showModal('modalKategori');
    }

    const categoryTable = document.getElementById('admin-category-table');
    const queryUrl = categoryTable.dataset.queryUrl;
    new DataTable(categoryTable, {
        processing: true,
        serverSide: true,
        columnDefs: [{ targets: '_all', className: 'dt-center' }],
        ajax: queryUrl + '?query=table',
        columns: [
            { data: null, orderable: false, searchable: false, render: (_data, _type, _row, meta) => Number(meta.settings?._iDisplayStart ?? 0) + Number(meta.row ?? 0) + 1 },
            { data: 'nama', className: 'text-start', render: value => esc(value) },
            { data: 'jmlBarang', render: value => esc(value) },
            { data: null, orderable: false, searchable: false, render: (_data, _type, row) => `<div class="d-inline-flex gap-2"><button type="button" class="btn btn-sm btn-primary rounded-3" data-action="edit" data-id="${Number(row.id)}" data-bs-toggle="tooltip" data-bs-title="Edit" aria-label="Edit"><i data-lucide="pencil" aria-hidden="true"></i></button><form method="post" action="<?= esc(route('/admin/kategori/post')) ?>" class="d-inline" data-delete-form><input type="hidden" name="target" value="delete"><input type="hidden" name="id" value="${Number(row.id)}"><button type="submit" class="btn btn-sm btn-danger rounded-3" data-bs-toggle="tooltip" data-bs-title="Hapus" aria-label="Hapus"><i data-lucide="trash-2" aria-hidden="true"></i></button></form></div>` }
        ],
        drawCallback: () => {
            lucide.createIcons();
            initTooltips();
            document.querySelectorAll('[data-delete-form]').forEach(form => {
                if (form.dataset.confirmBound) return;
                form.dataset.confirmBound = 'true';
                form.addEventListener('submit', async event => {
                    event.preventDefault();
                    const result = await Swal.fire({ title: 'Hapus kategori?', text: 'Kategori hanya dapat dihapus jika belum dipakai barang.', icon: 'warning', showCancelButton: true, confirmButtonText: 'Hapus', cancelButtonText: 'Batal' });
                    if (result.isConfirmed) form.submit();
                });
            });
        },
        layout: { topStart: 'pageLength', topEnd: 'search', bottomStart: 'info', bottomEnd: { paging: { firstLast: false } } },
        language: { emptyTable: 'Belum ada kategori.', processing: 'Memuat kategori…' }
    });

    categoryTable.addEventListener('click', async event => {
        const button = event.target.closest('[data-action="edit"][data-id]');
        if (!button) return;
        button.disabled = true;
        try {
            const response = await fetch(`${queryUrl}?${new URLSearchParams({ query: 'single', id: button.dataset.id })}`, {
                headers: { Accept: 'application/json' }
            });
            const category = await response.json();
            if (!response.ok) throw new Error(category.error || 'Gagal memuat kategori.');
            openEditKategoriModal(category);
        } catch (error) {
            Swal.fire('Gagal memuat kategori', error.message, 'error');
        } finally {
            button.disabled = false;
        }
    });
</script>
<?php $scripts = Component::endFlush(); ?>
<?php Component::include('admin/footer', ['scripts' => $scripts]); ?>
