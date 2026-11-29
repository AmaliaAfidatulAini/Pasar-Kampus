<?php
declare(strict_types=1);

$session = get_session();
$userId = (int) ($session['user_id'] ?? 0);

$pageView = trim((string) ($_GET['page'] ?? $_GET['view'] ?? ''));
if ($pageView === 'kontak-kami') {
    $pageView = 'kontak';
} elseif ($pageView === 'panduan-keamanan-cod') {
    $pageView = 'panduan-cod';
}

// =============================================================
// 1. VIEW: KONTAK KAMI
// =============================================================
if ($pageView === 'kontak') {
    $defaultName = '';
    $defaultEmail = (string) ($session['email'] ?? '');

    if ($userId > 0) {
        $userRow = executeQuery(
            'SELECT name FROM user_profiles WHERE user_id = ? ORDER BY profile_id DESC LIMIT 1',
            [$userId],
            'fetch'
        );
        if (is_array($userRow)) {
            $defaultName = (string) ($userRow['name'] ?? '');
        }
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name = trim((string) ($_POST['name'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $message = trim((string) ($_POST['message'] ?? ''));

        if ($name === '' || $email === '' || $message === '') {
            flash('error', 'Mohon isi semua kolom yang tersedia.');
            redirect('/kontak', 302);
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            flash('error', 'Format alamat email tidak valid.');
            redirect('/kontak', 302);
        }

        flash('success', 'Terima kasih, pesan Anda berhasil dikirim! Tim PasarKampus akan segera menghubungi Anda.');
        redirect('/kontak', 302);
    }
?>
    <?php Component::flush() ?>
    <style>
        .pk-contact-card {
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 24px;
            box-shadow: 0 4px 20px -2px rgba(29, 53, 109, 0.05);
            padding: 2.5rem;
        }
        @media (min-width: 992px) {
            .pk-contact-card {
                padding: 3.5rem 4rem;
            }
        }
        .pk-contact-title {
            color: #1D356D;
            font-weight: 700;
            font-size: 2.25rem;
            letter-spacing: -0.02em;
        }
        .pk-contact-subtitle {
            color: #64748B;
            font-size: 1.05rem;
            line-height: 1.6;
        }
        .pk-contact-form .form-label {
            font-weight: 600;
            color: #1E293B;
            margin-bottom: 0.5rem;
            font-size: 0.95rem;
        }
        .pk-contact-form .form-control {
            border-radius: 12px;
            border: 1.5px solid #CBD5E1;
            padding: 0.65rem 1rem;
            font-size: 0.95rem;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }
        .pk-contact-form .form-control:focus {
            border-color: #2563EB;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
        }
        .pk-contact-form textarea.form-control {
            border-radius: 16px;
            resize: vertical;
            min-height: 150px;
        }
        .pk-btn-kirim {
            background-color: #2563EB;
            border: none;
            color: #ffffff;
            font-weight: 600;
            padding: 0.55rem 2rem;
            border-radius: 10px;
            transition: background-color 0.2s ease, transform 0.1s ease;
        }
        .pk-btn-kirim:hover {
            background-color: #1D4ED8;
            color: #ffffff;
        }
        .pk-btn-kirim:active {
            transform: scale(0.98);
        }
    </style>
    <?php $styles = Component::endFlush() ?>

    <?php Component::include('user/header', ['title' => 'Kontak Kami', 'styles' => $styles]); ?>

    <main class="container py-4 py-lg-5">
        <?php Component::include('common/flasher'); ?>

        <div class="pk-contact-card my-2 my-lg-4">
            <div class="row align-items-center g-4 g-lg-5">
                <div class="col-12 col-lg-5">
                    <div class="pe-lg-3">
                        <h1 class="pk-contact-title mb-2">Kontak Kami</h1>
                        <p class="pk-contact-subtitle mb-4">
                            Silahkan tinggalkan pesan anda, pada kolom yang tersedia
                        </p>
                    </div>
                </div>

                <div class="col-12 col-lg-7">
                    <form method="POST" action="<?= esc(route('/kontak')) ?>" class="pk-contact-form">
                        <div class="mb-3">
                            <label for="contactName" class="form-label">Nama Anda:</label>
                            <input
                                type="text"
                                class="form-control"
                                id="contactName"
                                name="name"
                                placeholder="Masukkan Nama"
                                value="<?= esc($defaultName) ?>"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label for="contactEmail" class="form-label">E-mail Anda:</label>
                            <input
                                type="email"
                                class="form-control"
                                id="contactEmail"
                                name="email"
                                placeholder="Masukkan Email"
                                value="<?= esc($defaultEmail) ?>"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label for="contactMessage" class="form-label">Pesan Anda:</label>
                            <textarea
                                class="form-control"
                                id="contactMessage"
                                name="message"
                                rows="6"
                                placeholder=""
                                required
                            ></textarea>
                        </div>

                        <div>
                            <button type="submit" class="pk-btn-kirim">
                                Kirim
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <?php Component::include('user/footer'); ?>
<?php
    return;
}

// =============================================================
// 2. VIEW: DUKUNGAN (KEBIJAKAN, PANDUAN COD, SYARAT & KETENTUAN)
// =============================================================
if (in_array($pageView, ['kebijakan', 'panduan-cod', 'syarat-ketentuan'], true)) {
    $titles = [
        'kebijakan' => 'Kebijakan Privasi & Platform',
        'panduan-cod' => 'Panduan Keamanan COD',
        'syarat-ketentuan' => 'Syarat & Ketentuan Layanan',
    ];
    $subtitles = [
        'kebijakan' => 'Komitmen PasarKampus dalam melindungi privasi data mahasiswa dan menjaga keamanan ekosistem transaksi',
        'panduan-cod' => 'Panduan resmi serah terima barang langsung dengan aman, nyaman, dan transparan di lingkungan kampus',
        'syarat-ketentuan' => 'Aturan dan pedoman penggunaan layanan marketplace PasarKampus bagi seluruh mahasiswa',
    ];
    $currentTitle = $titles[$pageView];
    $currentSubtitle = $subtitles[$pageView];
?>
    <?php Component::flush() ?>
    <style>
        .pk-dukungan-nav .nav-link {
            font-weight: 600;
            color: #64748B;
            border-radius: 9999px;
            padding: 0.6rem 1.25rem;
            transition: all 0.2s ease;
        }
        .pk-dukungan-nav .nav-link:hover {
            color: #1D356D;
            background-color: #EEF2FF;
        }
        .pk-dukungan-nav .nav-link.active {
            color: #ffffff;
            background-color: #1D356D;
        }
        .pk-support-card {
            background-color: #ffffff;
            border: 1px solid #E2E8F0;
            border-radius: 16px;
            box-shadow: 0 2px 8px -2px rgba(29, 53, 109, 0.05);
        }
        .pk-support-card .card-header {
            background-color: transparent;
            border-bottom: 1px solid #E2E8F0;
            padding: 1.25rem 1.75rem;
        }
        .pk-support-card .card-body {
            padding: 1.75rem;
            color: #334155;
            line-height: 1.7;
        }
        .pk-section-icon {
            width: 38px;
            height: 38px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            background-color: #EEF2FF;
            color: #1D356D;
            flex-shrink: 0;
        }
        .pk-step-badge {
            width: 36px;
            height: 36px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background-color: #1D356D;
            color: #ffffff;
            font-weight: 700;
            flex-shrink: 0;
        }
    </style>
    <?php $styles = Component::endFlush() ?>

    <?php Component::include('user/header', ['title' => $currentTitle, 'styles' => $styles]); ?>

    <main class="container py-4 py-lg-5">
        <?php Component::include('common/flasher'); ?>

        <?php Component::include("common/banner", [
            "title" => $currentTitle,
            "subtitle" => $currentSubtitle
        ]); ?>

        <!-- Navigasi Tab Dukungan -->
        <div class="d-flex flex-wrap gap-2 mb-4 p-2 bg-light rounded-pill pk-dukungan-nav" style="width: fit-content; max-width: 100%;">
            <a href="<?= route('/kebijakan') ?>" class="nav-link <?= $pageView === 'kebijakan' ? 'active' : '' ?> d-inline-flex align-items-center gap-2">
                <i data-lucide="shield-check" class="pk-icon" aria-hidden="true"></i>
                <span>Kebijakan</span>
            </a>
            <a href="<?= route('/panduan-keamanan-cod') ?>" class="nav-link <?= $pageView === 'panduan-cod' ? 'active' : '' ?> d-inline-flex align-items-center gap-2">
                <i data-lucide="map-pin" class="pk-icon" aria-hidden="true"></i>
                <span>Panduan Keamanan COD</span>
            </a>
            <a href="<?= route('/syarat-ketentuan') ?>" class="nav-link <?= $pageView === 'syarat-ketentuan' ? 'active' : '' ?> d-inline-flex align-items-center gap-2">
                <i data-lucide="file-text" class="pk-icon" aria-hidden="true"></i>
                <span>Syarat &amp; Ketentuan</span>
            </a>
        </div>

        <div class="row g-4">
            <div class="col-12 col-lg-8">
                <div class="d-flex flex-column gap-4">

                    <?php if ($pageView === 'kebijakan'): ?>
                        <!-- Bagian Kebijakan 1 -->
                        <div class="card pk-support-card">
                            <div class="card-header d-flex align-items-center gap-3">
                                <div class="pk-section-icon"><i data-lucide="lock" class="pk-icon"></i></div>
                                <h2 class="h5 fw-bold text-primary mb-0">1. Privasi Data &amp; Identitas Mahasiswa</h2>
                            </div>
                            <div class="card-body">
                                <p>PasarKampus menjamin kerahasiaan identitas dan data setiap mahasiswa. Informasi pribadi seperti NIM, email institusi, nomor telepon, dan data kampus hanya digunakan untuk validasi akun, memfasilitasi transaksi aman, serta mencegah akun fiktif.</p>
                                <div class="alert alert-primary border-0 rounded-3 mb-0" style="background-color: #EEF2FF; color: #1D356D;">
                                    <i data-lucide="info" class="pk-icon me-2"></i>
                                    <strong>Jaminan:</strong> Data identitas pribadi Anda tidak diperjualbelikan kepada pihak ketiga.
                                </div>
                            </div>
                        </div>

                        <!-- Bagian Kebijakan 2 -->
                        <div class="card pk-support-card">
                            <div class="card-header d-flex align-items-center gap-3">
                                <div class="pk-section-icon"><i data-lucide="package-check" class="pk-icon"></i></div>
                                <h2 class="h5 fw-bold text-primary mb-0">2. Kebijakan Barang yang Boleh dan Dilarang</h2>
                            </div>
                            <div class="card-body">
                                <p>PasarKampus memprioritaskan sirkulasi barang keperluan kuliah bagi mahasiswa:</p>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="p-3 rounded-3 border bg-light h-100">
                                            <h3 class="h6 fw-bold text-success mb-2 d-flex align-items-center gap-1">
                                                <i data-lucide="check-circle" class="pk-icon text-success"></i>
                                                Diperbolehkan
                                            </h3>
                                            <ul class="small mb-0 ps-3">
                                                <li>Buku perkuliahan, modul, catatan kuliah</li>
                                                <li>Alat perkuliahan, kalkulator ilmiah, ATK</li>
                                                <li>Perangkat elektronik perkuliahan (laptop, monitor, mouse)</li>
                                                <li>Perlengkapan kos mahasiswa</li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="p-3 rounded-3 border bg-light h-100">
                                            <h3 class="h6 fw-bold text-danger mb-2 d-flex align-items-center gap-1">
                                                <i data-lucide="x-circle" class="pk-icon text-danger"></i>
                                                Dilarang Keras
                                            </h3>
                                            <ul class="small mb-0 ps-3">
                                                <li>Barang ilegal atau curian</li>
                                                <li>Senjata tajam, miras, dan rokok</li>
                                                <li>Jasa joki akademik dan tugas kuliah</li>
                                                <li>Barang yang melanggar hak cipta</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Bagian Kebijakan 3 -->
                        <div class="card pk-support-card">
                            <div class="card-header d-flex align-items-center gap-3">
                                <div class="pk-section-icon"><i data-lucide="alert-octagon" class="pk-icon"></i></div>
                                <h2 class="h5 fw-bold text-primary mb-0">3. Moderasi &amp; Penegakan Aturan</h2>
                            </div>
                            <div class="card-body">
                                <p class="mb-0">Tim administrator secara berkala memantau barang yang terdaftar. Pengguna yang melanggar aturan akan dikenakan sanksi penghapusan listing hingga pemblokiran akun secara permanen.</p>
                            </div>
                        </div>

                    <?php elseif ($pageView === 'panduan-cod'): ?>
                        <!-- Panduan COD -->
                        <div class="card border-0 rounded-4 text-white p-4" style="background: linear-gradient(135deg, #1D356D 0%, #2563EB 100%);">
                            <div class="d-flex align-items-start gap-3">
                                <i data-lucide="shield" class="pk-icon pk-icon--lg flex-shrink-0"></i>
                                <div>
                                    <h2 class="h5 fw-bold mb-1">Prinsip COD Aman di Kampus</h2>
                                    <p class="small text-white-50 mb-0">Transaksi COD (tatap muka langsung) memastikan Anda bisa memeriksa kondisi barang secara nyata sebelum membayar. Ikuti langkah aman berikut.</p>
                                </div>
                            </div>
                        </div>

                        <div class="card pk-support-card">
                            <div class="card-header d-flex align-items-center gap-3">
                                <span class="pk-step-badge">1</span>
                                <h2 class="h5 fw-bold text-primary mb-0">Pilih Titik Temu Ramai di Kampus</h2>
                            </div>
                            <div class="card-body">
                                <p>Selalu janjian di lokasi publik yang terang dan ramai orang di dalam lingkungan kampus, misalnya: Perpustakaan Pusat, Kantin Utama Mahasiswa, Lobi Fakultas, atau Student Center.</p>
                                <div class="alert alert-warning border-0 rounded-3 mb-0">
                                    <strong>Peringatan:</strong> Hindari bertransaksi di tempat sepi atau kamar kos pihak yang belum dikenal.
                                </div>
                            </div>
                        </div>

                        <div class="card pk-support-card">
                            <div class="card-header d-flex align-items-center gap-3">
                                <span class="pk-step-badge">2</span>
                                <h2 class="h5 fw-bold text-primary mb-0">Janjian Pada Jam Operasional Kampus</h2>
                            </div>
                            <div class="card-body">
                                <p class="mb-0">Sebaiknya lakukan meetup pada jam perkuliahan aktif (08.00 - 17.00 WIB) saat situasi kampus ramai dan terdapat petugas keamanan.</p>
                            </div>
                        </div>

                        <div class="card pk-support-card">
                            <div class="card-header d-flex align-items-center gap-3">
                                <span class="pk-step-badge">3</span>
                                <h2 class="h5 fw-bold text-primary mb-0">Periksa Kondisi Fisik &amp; Fungsi Barang</h2>
                            </div>
                            <div class="card-body">
                                <p class="mb-0">Periksa buku, tes barang elektronik (nyalakan dan coba charger), serta pastikan kondisi barang sesuai dengan foto dan deskripsi listing sebelum melakukan pembayaran.</p>
                            </div>
                        </div>

                        <div class="card pk-support-card">
                            <div class="card-header d-flex align-items-center gap-3">
                                <span class="pk-step-badge">4</span>
                                <h2 class="h5 fw-bold text-primary mb-0">Pembayaran yang Aman</h2>
                            </div>
                            <div class="card-body">
                                <p class="mb-0">Gunakan uang pas atau transfer bank langsung setelah memastikan barang dalam kondisi baik dan sesuai kesepakatan.</p>
                            </div>
                        </div>

                    <?php elseif ($pageView === 'syarat-ketentuan'): ?>
                        <!-- Syarat & Ketentuan -->
                        <div class="card pk-support-card">
                            <div class="card-header d-flex align-items-center gap-3">
                                <div class="pk-section-icon"><i data-lucide="file-text" class="pk-icon"></i></div>
                                <h2 class="h5 fw-bold text-primary mb-0">1. Ketentuan Pengguna</h2>
                            </div>
                            <div class="card-body">
                                <p>Pengguna PasarKampus adalah mahasiswa yang telah mendaftar dengan identitas yang sah. Setiap pengguna bertanggung jawab penuh atas aktivitas yang dilakukan menggunakan akunnya.</p>
                            </div>
                        </div>

                        <div class="card pk-support-card">
                            <div class="card-header d-flex align-items-center gap-3">
                                <div class="pk-section-icon"><i data-lucide="tag" class="pk-icon"></i></div>
                                <h2 class="h5 fw-bold text-primary mb-0">2. Ketentuan Penjual (Seller)</h2>
                            </div>
                            <div class="card-body">
                                <ul class="mb-0">
                                    <li>Penjual wajib mengunggah foto asli dan memberikan deskripsi barang yang jujur.</li>
                                    <li>Penjual menjamin kepemilikan sah atas barang yang diperjualbelikan.</li>
                                    <li>Harga barang yang dicantumkan merupakan harga yang wajar untuk lingkungan mahasiswa.</li>
                                </ul>
                            </div>
                        </div>

                        <div class="card pk-support-card">
                            <div class="card-header d-flex align-items-center gap-3">
                                <div class="pk-section-icon"><i data-lucide="handshake" class="pk-icon"></i></div>
                                <h2 class="h5 fw-bold text-primary mb-0">3. Ketentuan Pembeli &amp; Negosiasi</h2>
                            </div>
                            <div class="card-body">
                                <ul class="mb-0">
                                    <li>Pembeli wajib menawar secara bertanggung jawab dan menghargai keputusan penjual.</li>
                                    <li>Setelah kesepakatan harga tercapai, kedua pihak wajib menepati janji serah terima COD.</li>
                                    <li>Pembatalan sepihak berulang kali dapat berakibat pada pembatasan akun.</li>
                                </ul>
                            </div>
                        </div>

                        <div class="card pk-support-card">
                            <div class="card-header d-flex align-items-center gap-3">
                                <div class="pk-section-icon"><i data-lucide="shield-alert" class="pk-icon"></i></div>
                                <h2 class="h5 fw-bold text-primary mb-0">4. Batasan Tanggung Jawab</h2>
                            </div>
                            <div class="card-body">
                                <p class="mb-0">PasarKampus merupakan platform penghubung antar-mahasiswa. Transaksi pembayaran dan pemeriksaan fisik barang merupakan kesepakatan langsung kedua pihak saat bertemu di kampus.</p>
                            </div>
                        </div>
                    <?php endif; ?>

                </div>
            </div>

            <div class="col-12 col-lg-4">
                <div class="sticky-top" style="top: 90px;">
                    <div class="card pk-support-card mb-4">
                        <div class="card-body">
                            <h3 class="h6 fw-bold text-primary mb-2">Butuh Bantuan?</h3>
                            <p class="small text-secondary mb-3">Jika Anda memiliki pertanyaan lebih lanjut, jangan ragu untuk menghubungi kami.</p>
                            <a href="<?= route('/kontak') ?>" class="btn btn-primary w-100 d-inline-flex align-items-center justify-content-center gap-2">
                                <i data-lucide="message-square" class="pk-icon"></i>
                                <span>Hubungi Kontak Kami</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <?php Component::include('user/footer'); ?>
<?php
    return;
}

// =============================================================
// 3. VIEW: BERANDA UTAMA (DEFAULT HOME)
// =============================================================
$preferredRow = executeQuery('SELECT user_preferred_category_ids(?) AS ids', [$userId], 'fetch');
$preferredIds = is_array($preferredRow) ? (string) $preferredRow['ids'] : '[]';

$barang = fetchAll(executeQuery(
    "SELECT * FROM search_catalog(
        p_exclude_user_id => ?,
        p_prefer_category_ids => CAST(? AS jsonb),
        p_seed => ?,
        p_limit => 12
    )",
    [$userId, $preferredIds, (string) random_int(100000, 999999)]
));
?>

<?php Component::flush() ?>
<link rel="stylesheet" href="<?= asset("css/index.css") ?>">
<link rel="stylesheet" href="<?= asset("css/card.css") ?>">
<?php $styles = Component::endFlush() ?>

<?php Component::include("user/header", ["title" => "Beranda", "styles" => $styles]); ?>

<main class="flex-grow-1">
    <!-- ================= 1. HERO SECTION - Pusat Jual-Beli Barang Bekas ================= -->
    <section class="pk-hero py-6 border-bottom">
        <div class="container">
            <div class="row align-items-center gx-4 gy-5">
                <div class="col-lg-6">
                    <h1 class="display-5 fw-bold text-primary">
                        Pusat <u>Jual-Beli</u><br>
                        Barang Bekas
                    </h1>
                    <p class="fs-5 text-body-secondary mt-3 mb-4">
                        Temukan barang preloved yang sesuai kebutuhanmu, mulai dari perlengkapan kuliah hingga kebutuhan sehari-hari.
                    </p>
                    <a href="<?= route('/explore') ?>" class="btn btn-primary btn-lg d-inline-flex align-items-center gap-3">
                        <i data-lucide="shopping-cart" class="pk-icon pk-icon--md" aria-hidden="true"></i>
                        Mulai Belanja
                    </a>
                </div>

                <div class="col-lg-6">
                    <div class="pk-orbit">
                        <svg class="pk-orbit-rings" viewBox="0 0 520 440" fill="none" aria-hidden="true">
                            <g transform="rotate(-22 260 220)">
                                <ellipse cx="260" cy="220" rx="230" ry="110" stroke="#191A23" stroke-width="1.6"/>
                                <ellipse cx="260" cy="220" rx="192" ry="90" stroke="#191A23" stroke-width="1.6"/>
                                <ellipse cx="258" cy="222" rx="154" ry="72" stroke="#191A23" stroke-width="1.6"/>
                                <ellipse cx="254" cy="224" rx="116" ry="54" stroke="#191A23" stroke-width="1.5"/>
                            </g>
                        </svg>
                        <span class="pk-orbit-dot pk-orbit-dot--1"></span>
                        <span class="pk-orbit-dot pk-orbit-dot--lime pk-orbit-dot--2"></span>
                        <span class="pk-orbit-dot pk-orbit-dot--lime-sm pk-orbit-dot--3"></span>
                        <span class="pk-orbit-star pk-orbit-star--1"><svg viewBox="0 0 48 48" fill="#191A23"><path d="M24 0C24 13.25 13.25 24 0 24C13.25 24 24 34.75 24 48C24 34.75 34.75 24 48 24C34.75 24 24 13.25 24 0Z"/></svg></span>
                        <span class="pk-orbit-star pk-orbit-star--sm pk-orbit-star--2"><svg viewBox="0 0 24 24" fill="#191A23"><path d="M12 0C12 6.63 6.63 12 0 12C6.63 12 12 17.37 12 24C12 17.37 17.37 12 24 12C17.37 12 12 6.63 12 0Z"/></svg></span>
                        <img class="pk-orbit-cart" src="<?= asset('img/icon-inv.svg') ?>" alt="Keranjang belanja PasarKampus">
                        <span class="pk-bubble pk-bubble--dark pk-bubble--heart"><i data-lucide="heart"></i></span>
                        <span class="pk-bubble pk-bubble--lime pk-bubble--share"><i data-lucide="share-2"></i></span>
                        <span class="pk-bubble pk-bubble--dark pk-bubble--play"><i data-lucide="play"></i></span>
                        <span class="pk-bubble pk-bubble--lime pk-bubble--pin"><i data-lucide="map-pin"></i></span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= 2. BARANG TERBARU (Pilihan Barang) ================= -->
    <section class="py-6 border-bottom">
        <div class="container">
            <div class="row mb-4">
                <div class="col-lg-8">
                    <h2 class="fs-2 fw-bold text-primary mb-2">Barang Terbaru</h2>
                    <p class="text-body-secondary mb-0">Daftar item terkini yang siap kamu bawa pulang hari ini.</p>
                </div>
            </div>

            <div class="position-relative">
                <button type="button" class="pk-scroll-btn pk-scroll-btn--prev" data-pk-scroll="-1" data-pk-target="#pkBarangTerbaru" aria-label="Geser ke kiri">
                    &#10094;
                </button>

                <div id="pkBarangTerbaru" class="pk-scroll-strip">
                    <?php foreach ($barang as $item): ?>
                        <?php 
                        Component::include("common/card", [
                            "id" => $item['id'],
                            "title" => $item['title'],
                            "description" => $item['short_desc'] ?? $item['description'] ?? '',
                            "category" => $item['category'],
                            "location" => $item['location'],
                            "condition" => $item['condition'],
                            "o_price" => $item['original_price'],
                            "price" => $item['price'],
                            "foto" => $item['image'],
                            "sold" => ($item['lifecycle'] ?? '') === 'Done',
                        ]);
                        ?>
                    <?php endforeach; ?>
                </div>

                <button type="button" class="pk-scroll-btn pk-scroll-btn--next" data-pk-scroll="1" data-pk-target="#pkBarangTerbaru" aria-label="Geser ke kanan">
                    &#10095;
                </button>
            </div>
        </div>
    </section>

    <!-- ================= 3. BERI BARANG KESEMPATAN KEDUA ================= -->
    <section id="tentang-kami" class="py-6 border-bottom bg-body-tertiary">
        <div class="container">
            <div class="row align-items-center gx-4 gy-5">
                <div class="col-lg-6">
                    <div class="pk-orbit pk-orbit--box">
                        <svg class="pk-orbit-rings" viewBox="0 0 520 440" fill="none" aria-hidden="true">
                            <g transform="rotate(18 260 220)">
                                <ellipse cx="260" cy="220" rx="225" ry="126" stroke="#191A23" stroke-width="1.6"/>
                                <ellipse cx="260" cy="220" rx="198" ry="108" stroke="#191A23" stroke-width="1.6"/>
                                <ellipse cx="260" cy="220" rx="171" ry="90" stroke="#191A23" stroke-width="1.6"/>
                                <ellipse cx="260" cy="220" rx="144" ry="72" stroke="#191A23" stroke-width="1.5"/>
                            </g>
                        </svg>
                        <span class="pk-orbit-dot pk-orbit-dot--1"></span>
                        <span class="pk-orbit-dot pk-orbit-dot--lime pk-orbit-dot--2"></span>
                        <span class="pk-orbit-dot pk-orbit-dot--lime-sm pk-orbit-dot--3"></span>
                        <span class="pk-orbit-star pk-orbit-star--1"><svg viewBox="0 0 48 48" fill="#191A23"><path d="M24 0C24 13.25 13.25 24 0 24C13.25 24 24 34.75 24 48C24 34.75 34.75 24 48 24C34.75 24 24 13.25 24 0Z"/></svg></span>
                        <span class="pk-orbit-star pk-orbit-star--sm pk-orbit-star--2"><svg viewBox="0 0 24 24" fill="#191A23"><path d="M12 0C12 6.63 6.63 12 0 12C6.63 12 12 17.37 12 24C12 17.37 17.37 12 24 12C17.37 12 12 6.63 12 0Z"/></svg></span>
                        <img class="pk-orbit-cart pk-orbit-cart--box" src="<?= asset('img/box.png') ?>" alt="Kotak paket berisi barang preloved yang siap diberikan kepada pemilik baru">
                        <span class="pk-bubble pk-bubble--dark pk-bubble--heart"><i data-lucide="heart"></i></span>
                        <span class="pk-bubble pk-bubble--lime pk-bubble--tag"><i data-lucide="tag"></i></span>
                        <span class="pk-bubble pk-bubble--lime pk-bubble--pin"><i data-lucide="map-pin"></i></span>
                        <span class="pk-bubble pk-bubble--dark pk-bubble--user"><i data-lucide="user-round"></i></span>
                    </div>
                </div>

                <div class="col-lg-6">
                    <h2 class="fs-2 fw-bold text-primary mb-3">Beri Barang Kesempatan Kedua</h2>
                    <p class="text-body-secondary mb-3">
                        Barang yang sudah tidak kamu gunakan mungkin masih dibutuhkan orang lain. Bagi mahasiswa, barang preloved menjadi alternatif untuk memenuhi kebutuhan dengan harga lebih terjangkau.
                    </p>
                    <p class="text-body-secondary mb-0">
                        Namun, penawarannya masih tersebar di berbagai tempat. Mulai dari toko thrift, grup chat, hingga story media sosial. PasarKampus menyatukan penawaran tersebut dalam satu platform jual-beli, tempat kamu bisa mencari maupun menawarkan barang preloved dengan lebih mudah.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= 4. CARA MENGGUNAKAN PLATFORM INI ================= -->
    <section class="py-6 border-bottom">
        <div class="container">
            <div class="row gx-4 gy-5">
                <div class="col-lg-4">
                    <span class="pk-feature-icon d-inline-flex align-items-center justify-content-center bg-primary-subtle rounded-1 text-primary mb-3">
                        <i data-lucide="list-checks" class="pk-icon pk-icon--lg"></i>
                    </span>
                    <h2 class="fs-2 fw-bold text-primary">Cara Menggunakan Platform Ini</h2>
                    <p class="text-body-secondary mb-0">
                        Ikuti beberapa langkah sederhana ini untuk memulai transaksi di PasarKampus.
                    </p>
                </div>

                <div class="col-lg-8 d-grid gap-3">
                    <div class="pk-step">
                        <span class="pk-step-number">1</span>
                        <div>
                            <h3 class="h6 fw-bold mb-1">Masuk/Buat Akun</h3>
                            <p class="small text-body-secondary mb-0">Buat akun atau masuk jika sudah terdaftar.</p>
                        </div>
                    </div>

                    <div class="pk-step">
                        <span class="pk-step-number">2</span>
                        <div>
                            <h3 class="h6 fw-bold mb-1">Cari atau Posting Barang</h3>
                            <p class="small text-body-secondary mb-0">Jelajahi katalog barang atau posting barang bekas yang ingin kamu jual.</p>
                        </div>
                    </div>

                    <div class="pk-step">
                        <span class="pk-step-number">3</span>
                        <div>
                            <h3 class="h6 fw-bold mb-1">Ajukan Pembelian</h3>
                            <p class="small text-body-secondary mb-0">Lakukan negosiasi dengan penjual/pembeli.</p>
                        </div>
                    </div>

                    <div class="pk-step">
                        <span class="pk-step-number">4</span>
                        <div>
                            <h3 class="h6 fw-bold mb-1">Konfirmasi dan Serah Terima</h3>
                            <p class="small text-body-secondary mb-0">Lanjutkan dengan mengatur jadwal serah terima barang.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= 5. KENAPA PASAR KAMPUS ================= -->
    <section class="py-6 border-bottom bg-body-tertiary">
        <div class="container">
            <div class="row justify-content-center text-center mb-5">
                <div class="col-lg-8">
                    <h2 class="fs-2 fw-bold text-primary mb-2">Kenapa Pasar Kampus?</h2>
                    <p class="text-body-secondary mb-0">
                        PasarKampus menyatukan kebutuhan pembeli dan penjual dalam satu platform yang praktis, dengan penawaran yang lebih mudah dijelajahi dan peluang transaksi langsung di area terdekat.
                    </p>
                </div>
            </div>

            <div class="row row-cols-1 row-cols-md-3 g-4">
                <div class="col">
                    <div class="pk-feature">
                        <span class="pk-feature-icon d-inline-flex align-items-center justify-content-center rounded-3 bg-primary-subtle text-primary mb-3">
                            <i data-lucide="user-round" class="pk-icon pk-icon--lg"></i>
                        </span>
                        <h3 class="h5 fw-bold mb-2">Satu Akun untuk Semua</h3>
                        <p class="small text-body-secondary mb-0">Tidak perlu akun khusus penjual. Gunakan satu akun untuk mencari barang yang kamu inginkan maupun menawarkan barang yang sudah tidak terpakai.</p>
                    </div>
                </div>

                <div class="col">
                    <div class="pk-feature">
                        <span class="pk-feature-icon d-inline-flex align-items-center justify-content-center rounded-3 bg-danger-subtle text-danger mb-3">
                            <i data-lucide="map-pin" class="pk-icon pk-icon--lg"></i>
                        </span>
                        <h3 class="h5 fw-bold mb-2">Temukan Penjual di Sekitarmu</h3>
                        <p class="small text-body-secondary mb-0">Lihat informasi lokasi penjual pada penawaran untuk membantu menemukan barang di sekitar dan merencanakan serah terima secara langsung.</p>
                    </div>
                </div>

                <div class="col">
                    <div class="pk-feature">
                        <span class="pk-feature-icon d-inline-flex align-items-center justify-content-center rounded-3 bg-success-subtle text-success mb-3">
                            <i data-lucide="layout-grid" class="pk-icon pk-icon--lg"></i>
                        </span>
                        <h3 class="h5 fw-bold mb-2">Semua Penawaran dalam Satu Katalog</h3>
                        <p class="small text-body-secondary mb-0">Jelajahi penawaran yang tersusun dalam satu katalog. Informasi barang lebih mudah ditemukan tanpa bergantung pada pesan grup atau story media sosial.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= 6. FAQ SECTION ================= -->
    <section id="faq" class="py-6 border-bottom">
        <div class="container">
            <div class="row justify-content-center text-center mb-5">
                <div class="col-lg-8">
                    <h2 class="fs-2 fw-bold text-primary mb-2">FAQ</h2>
                    <p class="text-body-secondary mb-0">
                        Pertanyaan yang sering diajukan mengenai layanan PasarKampus
                    </p>
                </div>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="accordion" id="pkFaq">
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#pkFaq1" aria-expanded="true" aria-controls="pkFaq1">
                                    Mengapa harga barang di PasarKampus bisa lebih terjangkau?
                                </button>
                            </h3>
                            <div id="pkFaq1" class="accordion-collapse collapse show" data-bs-parent="#pkFaq">
                                <div class="accordion-body">
                                    <p class="mb-0">
                                        Karena barang yang dijual berasal langsung dari sesama mahasiswa atau pengguna tangan pertama yang ingin melepas barang preloved mereka tanpa perantara komersial atau biaya sewa toko, sehingga harga jauh lebih ekonomis dan bersahabat bagi kantong mahasiswa.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#pkFaq2" aria-expanded="false" aria-controls="pkFaq2">
                                    Bagaimana PasarKampus menjamin keamanan transaksi dari penipuan?
                                </button>
                            </h3>
                            <div id="pkFaq2" class="accordion-collapse collapse" data-bs-parent="#pkFaq">
                                <div class="accordion-body">
                                    <p class="mb-0">
                                        PasarKampus menerapkan sistem verifikasi identitas kampus untuk setiap pengguna terdaftar. Metode transaksi diutamakan melalui Meetup / COD di area publik kampus, sehingga pembeli dapat memeriksa keaslian dan kondisi fisik barang terlebih dahulu sebelum membayarkan uang kepada penjual.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#pkFaq3" aria-expanded="false" aria-controls="pkFaq3">
                                    Apakah aplikasi ini terbatas untuk mahasiswa dari satu kampus saja?
                                </button>
                            </h3>
                            <div id="pkFaq3" class="accordion-collapse collapse" data-bs-parent="#pkFaq">
                                <div class="accordion-body">
                                    <p class="mb-0">
                                        Tidak. PasarKampus dapat digunakan oleh mahasiswa dari berbagai universitas dan politeknik. Anda dapat memfilter katalog barang berdasarkan kampus tertentu maupun wilayah kecamatan domisili kos Anda untuk menemukan rekan transaksi yang paling dekat.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#pkFaq4" aria-expanded="false" aria-controls="pkFaq4">
                                    Barang apa saja yang bisa diperjualbelikan di platform ini?
                                </button>
                            </h3>
                            <div id="pkFaq4" class="accordion-collapse collapse" data-bs-parent="#pkFaq">
                                <div class="accordion-body">
                                    <p class="mb-0">
                                        Segala kebutuhan perkuliahan dan perlengkapan harian mahasiswa, termasuk: buku diktat & referensi mata kuliah, modul praktikum, kalkulator & alat tulis, perangkat elektronik (laptop, tablet, monitor), perabot perlengkapan kost (meja lipat, rak buku, dispenser), serta pakaian perkuliahan yang bersih dan layak pakai.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php Component::include("user/footer"); ?>
