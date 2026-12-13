<?php
Session::role_include('admin');
$userPreferenceCategories = DB::query(
    'SELECT categories_id AS id, category_name AS name FROM categories ORDER BY category_name ASC',
    [],
    'fetchAll'
);
$session = Session::get();
?>
<?php Component::flush(); ?>
    <button type="button" class="btn btn-primary d-inline-flex align-items-center gap-2" onclick="openAddUserModal()">
        <i data-lucide="plus" aria-hidden="true"></i>Tambah Data
    </button>
<?php $actionBtn = Component::endFlush(); ?>

<?php
    Component::include('admin/header', [
        'activeTab' => 'users',
        'title' => 'Manajemen Pengguna',
        'subtitle' => 'Kelola data pengguna terdaftar, hak akses, serta penegakan sanksi pengguna.',
        'actionBtn' => $actionBtn
    ]);
?>

<section id="view-users" class="admin-view-panel active">
    <div class="card rounded-3">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle text-center mb-0" id="admin-table" data-id="<?= (int) ($session['user_id'] ?? 0) ?>" data-query-url="<?= esc(route('/admin/users/get')) ?>">
                    <thead>
                        <tr>
                            <th class="dt-head-center" style="width: 70px;">No.</th>
                            <th class="dt-head-center">Nama</th>
                            <th class="dt-head-center">NIM</th>
                            <th class="dt-head-center">Kampus</th>
                            <th class="dt-head-center">Status</th>
                            <th class="dt-head-center" style="width: 190px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<div class="modal fade" id="userModal" tabindex="-1" aria-labelledby="userModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content rounded-3">
            <div class="modal-header">
                <h2 class="modal-title h5 fw-bold" id="userModalTitle">Tambah Pengguna</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <form method="post" id="userForm" action="<?= esc(route('/admin/users/post')) ?>">
                <div class="modal-body">
                    <input type="hidden" name="target" value="create">
                    <input type="hidden" name="id" value="">
                    <div class="row">
                        <div class="col-12 col-md-6 mb-3">
                            <label class="form-label" for="userEmail">Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" id="userEmail" required class="form-control" placeholder="mahasiswa@student.ub.ac.id">
                        </div>
                        <div class="col-12 col-md-6 mb-3">
                            <label class="form-label" for="userPassword">Kata Sandi <span class="text-danger" id="userPasswordRequired">*</span></label>
                            <input type="password" name="password" id="userPassword" required class="form-control" placeholder="Kata sandi akun">
                        </div>
                    </div>
                    <div class="mb-3" id="userRoleGroup">
                        <span class="form-label d-block mb-3" id="userRoleLabel">Role Akun <span class="text-danger">*</span></span>
                        <div class="d-flex flex-column gap-2" role="group" aria-labelledby="userRoleLabel">
                            <div class="form-check">
                                <input type="radio" class="form-check-input" name="role" value="Mahasiswa" id="userRoleMahasiswa" required checked>
                                <label class="form-check-label" for="userRoleMahasiswa">Pengguna</label>
                            </div>
                            <div class="form-check">
                                <input type="radio" class="form-check-input" name="role" value="Admin" id="userRoleAdmin" required>
                                <label class="form-check-label" for="userRoleAdmin">Admin</label>
                            </div>
                        </div>
                    </div>
                    <hr class="my-3" id="userProfileDivider">
                    <div id="userProfileFields">
                        <div class="row">
                            <div class="col-12 col-md-6 mb-3">
                                <label class="form-label" for="userName">Nama Lengkap</label>
                                <input type="text" name="name" id="userName" maxlength="255" class="form-control" placeholder="Nama lengkap">
                            </div>
                            <div class="col-12 col-md-6 mb-3">
                                <label class="form-label" for="userPhone">Nomor Telepon</label>
                                <input type="tel" name="phone" id="userPhone" maxlength="50" class="form-control" placeholder="Nomor telepon">
                            </div>
                            <div class="col-12 col-md-6 mb-3">
                                <label class="form-label" for="userCampus">Asal Kampus</label>
                                <input type="text" name="campus" id="userCampus" maxlength="255" class="form-control" placeholder="Nama kampus">
                            </div>
                            <div class="col-12 col-md-6 mb-3">
                                <label class="form-label" for="userNim">NIM</label>
                                <input type="text" name="nim" id="userNim" maxlength="50" class="form-control" placeholder="Nomor induk mahasiswa">
                            </div>
                        </div>
                        <div class="mb-3">
                            <span class="form-label d-block mb-3" id="userPreferencesLabel">Preferensi Kategori</span>
                            <div class="d-flex flex-wrap gap-3" role="group" aria-labelledby="userPreferencesLabel">
                                <?php foreach ($userPreferenceCategories as $category): ?>
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="userPreference<?= (int) $category['id'] ?>" name="preference_categories[]" value="<?= (int) $category['id'] ?>">
                                        <label class="form-check-label" for="userPreference<?= (int) $category['id'] ?>"><?= esc($category['name']) ?></label>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <?php if ($userPreferenceCategories === []): ?>
                                <div class="form-text">Belum ada kategori yang tersedia.</div>
                            <?php endif; ?>
                        </div>
                        <div class="row">
                            <div class="col-12 col-md-6 mb-3">
                                <label class="form-label" for="userDistrict">Desa/Kelurahan</label>
                                <input type="text" name="district" id="userDistrict" maxlength="200" class="form-control" placeholder="Desa atau kelurahan">
                            </div>
                            <div class="col-12 col-md-6 mb-3">
                                <label class="form-label" for="userSubdistrict">Kecamatan</label>
                                <input type="text" name="subdistrict" id="userSubdistrict" maxlength="255" class="form-control" placeholder="Kecamatan">
                            </div>
                        </div>
                    </div>
                    <div id="userSanctionFields" hidden>
                        <hr class="my-3">
                        <div class="mb-3 rounded-3 bg-body-tertiary p-3">
                            <span class="form-label d-block mb-3 fw-bold">Ubah Status</span>
                            <div class="d-flex flex-column gap-2">
                                <div class="form-check">
                                    <input type="radio" class="form-check-input" name="status" value="Aktif" id="userStatusAktif">
                                    <label class="form-check-label" for="userStatusAktif"><strong>Aktif</strong> - Akun dapat bertransaksi, pasang barang, dan COD normal</label>
                                </div>
                                <div class="form-check">
                                    <input type="radio" class="form-check-input" name="status" value="Suspend" id="userStatusSuspend">
                                    <label class="form-check-label" for="userStatusSuspend"><strong>Suspend</strong> - Akun dibekukan sementara karena peringatan/pelanggaran. Otomatis aktif kembali setelah 2 minggu</label>
                                </div>
                                <div class="form-check">
                                    <input type="radio" class="form-check-input" name="status" value="Banned" id="userStatusBanned">
                                    <label class="form-check-label" for="userStatusBanned"><strong>Banned</strong> - Blokir permanen akun terkait tindakan penipuan</label>
                                </div>
                            </div>
                        </div>
                        <div class="mb-3"><label class="form-label" for="userReason">Catatan</label><textarea name="reason" id="userReason" class="form-control" placeholder="Tuliskan catatan alasan sanksi..."></textarea>
                            <div class="form-text">Catatan internal untuk tindakan moderasi.</div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Batal
                    </button>
                    <button type="submit" class="btn btn-primary" id="userSaveButton">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php Component::flush() ?>
<script>
    const userForm = document.getElementById('userForm');
    const queryUrl = document.getElementById('admin-table').dataset.queryUrl;

    const setUserModalMode = (editing, user = {}) => {
        const field = name => userForm.elements.namedItem(name);
        field('target').value = editing ? 'update' : 'create';
        field('id').value = editing ? user.id : '';
        field('name').value = editing ? user.name : '';
        field('phone').value = editing ? user.phone : '';
        field('nim').value = editing ? user.nim : '';
        field('campus').value = editing ? user.campus : '';
        const selectedPreferences = new Set(editing && Array.isArray(user.preferences) ? user.preferences.map(String) : []);
        userForm.querySelectorAll('[name="preference_categories[]"]').forEach(checkbox => {
            checkbox.checked = selectedPreferences.has(checkbox.value);
        });
        field('subdistrict').value = editing ? user.subdistrict : '';
        field('district').value = editing ? user.district : '';
        field('email').value = editing ? user.email : '';
        field('password').required = !editing;
        document.getElementById('userPasswordRequired').hidden = editing;
        field('role').forEach(radio => {
            radio.checked = radio.value === (editing ? user.role : 'Mahasiswa');
            radio.disabled = false;
        });
        document.getElementById('userRoleGroup').hidden = false;
        document.getElementById('userModalTitle').textContent = editing ? 'EDIT PENGGUNA' : 'TAMBAH PENGGUNA';
        document.getElementById('userSaveButton').textContent = editing ? 'Simpan' : 'Tambah';
        const syncSanctions = () => {
            const isMahasiswa = field('role').value === 'Mahasiswa';
            const showSanctions = editing && isMahasiswa;
            document.getElementById('userProfileDivider').hidden = !isMahasiswa;
            document.getElementById('userProfileFields').hidden = !isMahasiswa;
            document.getElementById('userSanctionFields').hidden = !showSanctions;
            userForm.querySelectorAll('[name="status"]').forEach(radio => {
                radio.checked = showSanctions && radio.value === user.status;
                radio.disabled = !showSanctions;
                radio.required = showSanctions;
            });
            field('reason').value = showSanctions ? user.reason : '';
            field('reason').disabled = !showSanctions;
        };
        syncSanctions();
        userForm.querySelectorAll('[name="role"]').forEach(radio => radio.onchange = syncSanctions);
    };
    function openAddUserModal() {
        userForm.reset();
        setUserModalMode(false);
        showModal('userModal');
    }
    window.openEditUserModal = user => {
        setUserModalMode(true, user);
        showModal('userModal');
    };
    new DataTable(document.getElementById('admin-table'), {
        processing: true,
        serverSide: true,
        columnDefs: [{ targets: '_all', className: 'dt-center' }],
        ajax: queryUrl + '?query=table',
        columns: [
            { data: null, orderable: false, searchable: false, render: (_data, _type, _row, meta) => Number(meta.settings?._iDisplayStart ?? 0) + Number(meta.row ?? 0) + 1 },
            { data: null, className: 'text-start', render: (_data, _type, row) => row.role === 'Admin'
                ? `<strong>${esc(row.email)}</strong> <span class="badge text-bg-secondary text-uppercase">ADMIN</span>`
                : `<strong>${esc(row.nama || row.email)}</strong>${row.nama ? `<div>${esc(row.email)}</div>` : ''}` },
            { data: 'nim', render: value => esc(value || '-') },
            { data: 'kampus', render: value => esc(value || '-') },
            { data: 'status', render: value => `<span class="badge ${value === 'Aktif' ? 'text-bg-success' : value === 'Suspend' ? 'text-bg-warning' : 'text-bg-danger'}">${esc(value)}</span>` },
            { data: null, orderable: false, searchable: false, render: (_data, _type, row) => {
                const isSelf = Number(row.id) === Number(document.getElementById('admin-table').dataset.id);
                const editButton = `<button type="button" class="btn btn-sm btn-primary rounded-3" data-action="edit" data-id="${Number(row.id)}" data-bs-toggle="tooltip" data-bs-title="Edit" aria-label="Edit"><i data-lucide="pencil" aria-hidden="true"></i></button>`;
                const deleteButton = isSelf
                    ? `<span class="d-inline-flex" data-bs-toggle="tooltip" data-bs-title="Tidak dapat menghapus akun sendiri"><button type="submit" class="btn btn-sm btn-danger rounded-3" aria-label="Hapus" disabled><i data-lucide="trash-2" aria-hidden="true"></i></button></span>`
                    : `<button type="submit" class="btn btn-sm btn-danger rounded-3" data-bs-toggle="tooltip" data-bs-title="Hapus" aria-label="Hapus"><i data-lucide="trash-2" aria-hidden="true"></i></button>`;
                return `<div class="d-inline-flex gap-2">${editButton}<form method="post" action="<?= esc(route('/admin/users/post')) ?>" class="d-inline" data-delete-form><input type="hidden" name="target" value="delete"><input type="hidden" name="id" value="${Number(row.id)}">${deleteButton}</form></div>`;
            } }
        ],
        rowCallback: (row, data) => row.classList.toggle('current-user-row', Number(data.id) === Number(document.getElementById('admin-table').dataset.id)),
        drawCallback: () => {
            lucide.createIcons();
            initTooltips();
            document.querySelectorAll('[data-delete-form]').forEach(form => {
                if (form.dataset.confirmBound) return;
                form.dataset.confirmBound = 'true';
                form.addEventListener('submit', async event => {
                    event.preventDefault();
                    const result = await Swal.fire({ title: 'Hapus pengguna?', text: 'Pengguna ini akan dihapus.', icon: 'warning', showCancelButton: true, confirmButtonText: 'Hapus', cancelButtonText: 'Batal' });
                    if (result.isConfirmed) form.submit();
                });
            });
        },
        layout: { topEnd: 'search', bottomEnd: { paging: { firstLast: false } } },
        language: { emptyTable: 'Belum ada pengguna.', processing: 'Memuat pengguna…' }
    });

    document.getElementById('admin-table').addEventListener('click', async event => {
        const button = event.target.closest('[data-action="edit"][data-id]');
        if (!button) return;
        button.disabled = true;
        try {
            const params = new URLSearchParams({ query: 'single', id: button.dataset.id });
            const response = await fetch(`${queryUrl}?${params}`, {
                headers: { Accept: 'application/json' }
            });
            const user = await response.json();
            if (!response.ok) throw new Error(user.error || 'Gagal memuat pengguna.');
            window.openEditUserModal(user);
        } catch (error) {
            Swal.fire('Gagal memuat pengguna', error.message, 'error');
        } finally {
            button.disabled = false;
        }
    });
</script>
<?php $scripts = Component::endFlush(); ?>

<?php Component::include('admin/footer', ['scripts' => $scripts]); ?>
