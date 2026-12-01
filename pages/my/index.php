<?php
$session = session_include('/login');

if (($session['role'] ?? '') === 'admin') {
    redirect('/admin', 302);
}

$userId = (int) ($session['user_id'] ?? 0);

$profile = fetch(executeQuery(
    'SELECT profile_id FROM user_profiles WHERE user_id = ? ORDER BY profile_id DESC LIMIT 1',
    [$userId]
));
if ($profile) {
    redirect('/', 302);
}

$campuses = fetchColumn(executeQuery('SELECT campus_name FROM campuses ORDER BY campus_name'));
$categories = fetchAll(executeQuery(
    'SELECT categories_id AS id, category_name AS name FROM categories ORDER BY categories_id'
));

$onbData = [
    'campuses' => $campuses,
    'geocode' => route('/riwayat/geocode'),
    'wilayah' => asset('js/lib/wilayah.esm.js'),
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PasarKampus - Lengkapi akun</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= asset('css/lib/bootstrap.css') ?>">
    <link rel="stylesheet" href="<?= asset('css/main.css') ?>">
    <link rel="stylesheet" href="<?= asset('css/flasher.css') ?>">
    <link rel="stylesheet" href="<?= asset('css/lib/leaflet.css') ?>">
    <link rel="stylesheet" href="<?= asset('css/onboarding.css') ?>">
</head>

<body class="pk-auth-bg min-vh-100 d-flex align-items-center justify-content-center p-3 p-sm-4">
    <?php Component::include('common/flasher'); ?>

    <main id="onbCard" class="card border-0 rounded-4 shadow-lg overflow-hidden w-100" style="max-width: 540px">
        <div class="progress bg-secondary" style="height: 8px" role="progressbar" aria-label="Kemajuan pengisian" aria-valuemin="1" aria-valuemax="5" aria-valuenow="1">
            <div class="progress-bar bg-success" id="progressFill" style="width: 20%"></div>
        </div>

        <div class="p-3 p-sm-4">
            <div class="d-flex align-items-center justify-content-between gap-3">
                <span class="d-inline-flex align-items-center gap-2">
                    <img src="<?= asset('img/icon-inv.svg') ?>" alt="" width="36" height="32">
                    <span class="fw-bold fs-5">PasarKampus</span>
                </span>
                <p class="pk-onb-count m-0" aria-live="polite">
                    <span class="visually-hidden">Langkah</span>
                    <b class="fs-4 fw-bold text-primary" id="stepNow">1</b><span>/5</span>
                </p>
            </div>

            <form id="onbForm" class="mt-4" novalidate method="post" action="<?= esc(route('/my/post')) ?>">
                <section data-step="1">
                    <h1 class="h4 fw-bold text-center mb-1" tabindex="-1">Biodata</h1>
                    <p class="text-body-secondary small text-center mb-0">Nama dan nomor telepon dipakai penjual untuk menghubungimu.</p>
                    <hr class="my-3">

                    <div class="mb-3">
                        <label class="form-label" for="fullName">Nama lengkap</label>
                        <div class="input-group">
                            <span class="input-group-text text-body-secondary" aria-hidden="true"><i data-lucide="user"></i></span>
                            <input class="form-control" id="fullName" name="name" type="text" maxlength="255" placeholder="Siti Nur Aminah" autocomplete="name" required>
                        </div>
                    </div>

                    <div>
                        <label class="form-label" for="phone">Nomor telepon</label>
                        <div class="input-group">
                            <span class="input-group-text text-body-secondary" aria-hidden="true"><i data-lucide="phone"></i></span>
                            <input class="form-control" id="phone" name="phone" type="tel" inputmode="tel" maxlength="20" autocomplete="tel" placeholder="081234567890" required>
                        </div>
                        <div class="form-text">Dipakai untuk tombol Kontak Penjual.</div>
                    </div>
                </section>

                <section data-step="2" hidden>
                    <h1 class="h4 fw-bold text-center mb-1" tabindex="-1">Kampus</h1>
                    <p class="text-body-secondary small text-center mb-0">Kampus dipakai untuk menyaring katalog di sekitarmu.</p>
                    <hr class="my-3">

                    <div class="mb-3">
                        <label class="form-label" for="campusInput">Kampus</label>
                        <div class="input-group pk-combobox" id="campusBox">
                            <span class="input-group-text text-body-secondary" aria-hidden="true"><i data-lucide="graduation-cap"></i></span>
                            <input class="form-control" id="campusInput" type="text" role="combobox"
                                aria-expanded="false" aria-controls="campusList" aria-autocomplete="list"
                                autocomplete="off" placeholder="Cari nama kampus" required>
                            <ul class="pk-combobox__list list-unstyled bg-white border rounded-3 shadow-sm py-1" id="campusList" role="listbox" aria-label="Daftar kampus" hidden></ul>
                            <input type="hidden" name="campus" id="campusValue">
                        </div>
                    </div>

                    <div>
                        <label class="form-label" for="studentNumber">NIM</label>
                        <div class="input-group">
                            <span class="input-group-text text-body-secondary" aria-hidden="true"><i data-lucide="id-card"></i></span>
                            <input class="form-control" id="studentNumber" name="student_number" type="text" inputmode="numeric" maxlength="20" placeholder="25120830091" required>
                        </div>
                        <div class="form-text">Nomor induk mahasiswa, 6-20 digit.</div>
                    </div>
                </section>

                <section data-step="3" hidden>
                    <h1 class="h4 fw-bold text-center mb-1" tabindex="-1">Domisili</h1>
                    <p class="text-body-secondary small text-center mb-0">Domisili mempersempit hasil pencarian di sekitarmu.</p>
                    <hr class="my-3">

                    <p class="small text-body-secondary mb-3">
                        Wilayah: <span class="fw-semibold text-body">Kota Malang, Jawa Timur</span>
                    </p>

                    <div class="mb-3">
                        <label class="form-label" for="districtInput">Kecamatan</label>
                        <div class="input-group pk-combobox" id="districtBox">
                            <span class="input-group-text text-body-secondary" aria-hidden="true"><i data-lucide="map-pin"></i></span>
                            <input class="form-control" id="districtInput" type="text" role="combobox"
                                aria-expanded="false" aria-controls="districtList" aria-autocomplete="list"
                                autocomplete="off" placeholder="Memuat daftar kecamatan" required disabled>
                            <ul class="pk-combobox__list list-unstyled bg-white border rounded-3 shadow-sm py-1" id="districtList" role="listbox" aria-label="Daftar kecamatan" hidden></ul>
                            <input type="hidden" name="district" id="districtValue">
                        </div>
                        <p class="form-text" id="districtStatus" aria-live="polite" hidden></p>
                    </div>

                    <div>
                        <label class="form-label" for="subdistrictInput">Kelurahan</label>
                        <div class="input-group pk-combobox" id="subdistrictBox">
                            <span class="input-group-text text-body-secondary" aria-hidden="true"><i data-lucide="building-2"></i></span>
                            <input class="form-control" id="subdistrictInput" type="text" role="combobox"
                                aria-expanded="false" aria-controls="subdistrictList" aria-autocomplete="list"
                                autocomplete="off" placeholder="Pilih kecamatan dulu" required disabled>
                            <ul class="pk-combobox__list list-unstyled bg-white border rounded-3 shadow-sm py-1" id="subdistrictList" role="listbox" aria-label="Daftar kelurahan" hidden></ul>
                            <input type="hidden" name="subdistrict" id="subdistrictValue">
                        </div>
                    </div>
                </section>

                <section data-step="4" hidden>
                    <h1 class="h4 fw-bold text-center mb-1" tabindex="-1">Preferensi</h1>
                    <p class="text-body-secondary small text-center mb-0">Kategori ini dipakai untuk menyusun rekomendasi di beranda.</p>
                    <hr class="my-3">

                    <fieldset>
                        <legend class="visually-hidden">Kategori yang kamu minati</legend>
                        <p class="form-text mt-0 mb-2">Pilih minimal satu.</p>
                        <div class="row row-cols-1 row-cols-sm-2 g-2" id="prefGrid">
                            <?php foreach ($categories as $category): ?>
                                <div class="col"><label class="pk-onb-check d-flex align-items-center gap-2 border rounded-3 p-2 mb-0" for="pref-<?= (int) $category['id'] ?>"><input class="form-check-input flex-shrink-0 m-0" id="pref-<?= (int) $category['id'] ?>" type="checkbox" name="preferences[]" value="<?= (int) $category['id'] ?>"> <?= esc($category['name']) ?></label></div>
                            <?php endforeach; ?>
                        </div>
                    </fieldset>
                </section>

                <section data-step="5" hidden>
                    <h1 class="h4 fw-bold text-center mb-1" tabindex="-1">Lokasi default</h1>
                    <p class="text-body-secondary small text-center mb-0">
						<b class="text-warning">Opsional</b>. Tandai titik yang biasa kamu pakai untuk COD.</p>
                    <hr class="my-3">

                    <div id="locMap" class="border rounded-3 overflow-hidden" style="height: 300px" role="application" aria-label="Peta lokasi default"></div>
                    <p class="small text-body-secondary mt-2 mb-0" id="locArea" hidden></p>
                    <p class="small text-body-secondary mb-0" id="locHint" aria-live="polite">Belum ada titik. Klik peta untuk menandai.</p>
                    <input type="hidden" name="location_lat" id="locLat">
                    <input type="hidden" name="location_lng" id="locLng">
                    <button type="button" class="btn btn-outline-secondary btn-sm mt-2" id="locClear" hidden>Hapus titik</button>
                </section>

				<hr class="mb-3 mt-4">

                <div class="pk-onb-actions d-flex flex-column-reverse flex-sm-row align-items-sm-center justify-content-end gap-3">
                    <button type="button" class="btn btn-outline-primary me-sm-auto" id="btnPrev" hidden>
                        <i data-lucide="chevron-left" aria-hidden="true"></i> Kembali
                    </button>
                    <button type="button" class="btn btn-primary" id="btnNext">
                        Lanjut <i data-lucide="chevron-right" aria-hidden="true"></i>
                    </button>
                    <button type="button" class="btn btn-primary" id="btnFinish" hidden>
                        <i data-lucide="check" aria-hidden="true"></i> Selesai
                    </button>
                </div>
            </form>

        </div>
    </main>

    <script type="application/json" id="onbData"><?= json_encode($onbData, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) ?></script>
    <script src="<?= asset('js/lib/lucide.min.js') ?>"></script>
    <script src="<?= asset('js/lib/leaflet.min.js') ?>"></script>
    <script src="<?= asset('js/lib/sweetalert2.min.js') ?>"></script>
    <script src="<?= asset('js/combobox.js') ?>"></script>
    <script src="<?= asset('js/onboarding.js') ?>"></script>
</body>
</html>
