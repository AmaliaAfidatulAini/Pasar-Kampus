<?php
Session::role_include('admin');
?>

<?php Component::flush(); ?>
    <button type="button" class="btn btn-primary d-inline-flex align-items-center gap-2" onclick="openAddTagModal()">
        <i data-lucide="plus" aria-hidden="true"></i>Tambah Data
    </button>
<?php $actionBtn = Component::endFlush(); ?>

<?php
Component::include('admin/header', [
    'activeTab' => 'tags',
    'title' => 'Manajemen Tag',
    'subtitle' => 'Kelola tag yang digunakan untuk mengelompokkan barang di katalog.',
    'actionBtn' => $actionBtn
]);
?>

<section id="view-tags" class="admin-view-panel active">
    <div class="card rounded-3">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle text-center mb-0" id="admin-tag-table" data-query-url="<?= esc(route('/admin/tag/get')) ?>">
                    <thead>
                        <tr>
                            <th class="dt-head-center" style="width: 70px;">No</th>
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

<div class="modal fade" id="modalTag" tabindex="-1" aria-labelledby="tagModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-3">
            <div class="modal-header">
                <h2 id="tagModalTitle" class="modal-title h5 fw-bold">Tambah Tag</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <form id="tagForm" method="post" action="<?= esc(route('/admin/tag/post')) ?>">
                <div class="modal-body">
                    <input type="hidden" name="target" value="create">
                    <input type="hidden" name="id" value="">
                    <div class="mb-3">
                        <label class="form-label" for="tagNama">Nama Tag <span class="text-danger">*</span></label>
                        <input type="text" name="nama" id="tagNama" required class="form-control" placeholder="#ATK">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" id="tagSaveButton">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php Component::flush(); ?>
<script>
    function openAddTagModal() {
        const form = document.getElementById('tagForm');
        if (!form) return;
        form.reset();
        form.elements.id.value = '';
        form.elements.target.value = 'create';
        document.getElementById('tagModalTitle').textContent = 'TAMBAH TAG';
        document.getElementById('tagSaveButton').textContent = 'Tambah';
        showModal('modalTag');
    }

    function openEditTagModal(tag) {
        const form = document.getElementById('tagForm');
        if (!form) return;
        form.elements.target.value = 'update';
        form.elements.id.value = tag.id;
        form.elements.nama.value = tag.nama;
        document.getElementById('tagModalTitle').textContent = 'EDIT TAG';
        document.getElementById('tagSaveButton').textContent = 'Simpan';
        showModal('modalTag');
    }

    const tagTable = document.getElementById('admin-tag-table');
    const queryUrl = tagTable.dataset.queryUrl;
    new DataTable(tagTable, {
        processing: true,
        serverSide: true,
        columnDefs: [{ targets: '_all', className: 'dt-center' }],
        ajax: queryUrl + '?query=table',
        columns: [
            { data: null, orderable: false, searchable: false, render: (_data, _type, _row, meta) => Number(meta.settings?._iDisplayStart ?? 0) + Number(meta.row ?? 0) + 1 },
            { data: 'nama', className: 'text-start', render: value => esc(value) },
            { data: 'jmlProduk', render: value => esc(value) },
            { data: null, orderable: false, searchable: false, render: (_data, _type, row) => `<div class="d-inline-flex gap-2"><button type="button" class="btn btn-sm btn-primary rounded-3" data-action="edit" data-id="${Number(row.id)}" data-bs-toggle="tooltip" data-bs-title="Edit" aria-label="Edit"><i data-lucide="pencil" aria-hidden="true"></i></button><form method="post" action="<?= esc(route('/admin/tag/post')) ?>" class="d-inline" data-delete-form><input type="hidden" name="target" value="delete"><input type="hidden" name="id" value="${Number(row.id)}"><button type="submit" class="btn btn-sm btn-danger rounded-3" data-bs-toggle="tooltip" data-bs-title="Hapus" aria-label="Hapus"><i data-lucide="trash-2" aria-hidden="true"></i></button></form></div>` }
        ],
        drawCallback: () => {
            lucide.createIcons();
            initTooltips();
            document.querySelectorAll('[data-delete-form]').forEach(form => {
                if (form.dataset.confirmBound) return;
                form.dataset.confirmBound = 'true';
                form.addEventListener('submit', async event => {
                    event.preventDefault();
                    const result = await Swal.fire({ title: 'Hapus tag?', text: 'Tag yang dihapus tidak dapat dipulihkan.', icon: 'warning', showCancelButton: true, confirmButtonText: 'Hapus', cancelButtonText: 'Batal' });
                    if (result.isConfirmed) form.submit();
                });
            });
        },
        layout: { topStart: 'pageLength', topEnd: 'search', bottomStart: 'info', bottomEnd: { paging: { firstLast: false } } },
        language: { emptyTable: 'Belum ada tag.', processing: 'Memuat tag…' }
    });

    tagTable.addEventListener('click', async event => {
        const button = event.target.closest('[data-action="edit"][data-id]');
        if (!button) return;
        button.disabled = true;
        try {
            const response = await fetch(`${queryUrl}?${new URLSearchParams({ query: 'single', id: button.dataset.id })}`, {
                headers: { Accept: 'application/json' }
            });
            const tag = await response.json();
            if (!response.ok) throw new Error(tag.error || 'Gagal memuat tag.');
            openEditTagModal(tag);
        } catch (error) {
            Swal.fire('Gagal memuat tag', error.message, 'error');
        } finally {
            button.disabled = false;
        }
    });
</script>
<?php $scripts = Component::endFlush(); ?>

<?php Component::include('admin/footer', ['scripts' => $scripts]); ?>
