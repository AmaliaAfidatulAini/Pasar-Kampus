<?php
declare(strict_types=1);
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
    .pk-support-sidebar {
        position: -webkit-sticky;
        position: sticky;
        top: 100px;
        z-index: 10;
    }
</style>
<?php $styles = Component::endFlush() ?>

<?php Component::include('user/header', [
    'title' => 'Kebijakan Privasi & Platform',
    'styles' => $styles,
]); ?>

<main class="container py-4 py-lg-5">
    <?php Component::include('common/flasher'); ?>

    <?php Component::include("common/banner", [
        "title" => "Kebijakan Privasi &amp; Platform",
        "subtitle" => "Pedoman resmi platform PasarKampus dalam melindungi data mahasiswa, menjaga integritas katalog, dan keamanan transaksi"
    ]); ?>

    <!-- Navigasi Tab Dukungan -->
    <div class="d-flex flex-wrap gap-2 mb-4 p-2 bg-light rounded-pill pk-dukungan-nav" style="width: fit-content; max-width: 100%;">
        <a href="<?= route('/kebijakan') ?>" class="nav-link active d-inline-flex align-items-center gap-2">
            <i data-lucide="shield-check" class="pk-icon" aria-hidden="true"></i>
            <span>Kebijakan</span>
        </a>
        <a href="<?= route('/panduan-keamanan-cod') ?>" class="nav-link d-inline-flex align-items-center gap-2">
            <i data-lucide="map-pin" class="pk-icon" aria-hidden="true"></i>
            <span>Panduan Keamanan COD</span>
        </a>
        <a href="<?= route('/syarat-ketentuan') ?>" class="nav-link d-inline-flex align-items-center gap-2">
            <i data-lucide="file-text" class="pk-icon" aria-hidden="true"></i>
            <span>Syarat &amp; Ketentuan</span>
        </a>
    </div>

    <div class="row g-4">
        <div class="col-12 col-lg-8">
            <div class="d-flex flex-column gap-4">
                <!-- Kebijakan 1: Data & Kredibilitas Pengguna -->
                <div class="card pk-support-card">
                    <div class="card-header d-flex align-items-center gap-3">
                        <div class="pk-section-icon"><i data-lucide="user-check" class="pk-icon"></i></div>
                        <h2 class="h5 fw-bold text-primary mb-0">1. Privasi Data &amp; Verifikasi Akun Mahasiswa</h2>
                    </div>
                    <div class="card-body">
                        <p>
                            PasarKampus dibangun sebagai wadah perantara terpercaya untuk transaksi barang preloved di lingkungan perguruan tinggi (khususnya area Malang: Polinema, UB, UMM, UM, dan sekitarnya).
                        </p>
                        <ul class="mb-3">
                            <li>Data identitas yang diisi pengguna (nama lengkap, email, nomor telepon WhatsApp, NIM, nama kampus, dan lokasi domisili kecamatan) hanya dimanfaatkan untuk verifikasi status kemahasiswaan serta koordinasi serah terima transaksi.</li>
                            <li>Pengguna diwajibkan mencantumkan akun media sosial aktif (Instagram, X, atau LinkedIn) pada profil guna meningkatkan kredibilitas dan rasa saling percaya antar-pengguna.</li>
                            <li>Data pribadi Anda tidak akan pernah dijual atau diserahkan kepada pihak luar tanpa izin.</li>
                        </ul>
                        <div class="alert alert-primary border-0 rounded-3 mb-0" style="background-color: #EEF2FF; color: #1D356D;">
                            <i data-lucide="info" class="pk-icon me-2"></i>
                            <strong>Prinsip Akun:</strong> Satu akun memiliki akses ganda, dapat digunakan sebagai penjual sekaligus pembeli barang preloved.
                        </div>
                    </div>
                </div>

                <!-- Kebijakan 2: Kebijakan Barang & Katalog -->
                <div class="card pk-support-card">
                    <div class="card-header d-flex align-items-center gap-3">
                        <div class="pk-section-icon"><i data-lucide="package" class="pk-icon"></i></div>
                        <h2 class="h5 fw-bold text-primary mb-0">2. Kebijakan Barang &amp; Katalog Preloved</h2>
                    </div>
                    <div class="card-body">
                        <p>
                            Barang yang diperjualbelikan pada PasarKampus diprioritaskan untuk mendukung kebutuhan perkuliahan dan kehidupan mahasiswa:
                        </p>
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <div class="p-3 rounded-3 border bg-light h-100">
                                    <h3 class="h6 fw-bold text-success mb-2 d-flex align-items-center gap-1">
                                        <i data-lucide="check-circle" class="pk-icon text-success"></i>
                                        Barang yang Diperbolehkan
                                    </h3>
                                    <ul class="small mb-0 ps-3">
                                        <li>Buku perkuliahan, diktat, modul praktikum</li>
                                        <li>Alat perkuliahan, alat tulis (ATK), kalkulator ilmiah</li>
                                        <li>Peralatan elektronik belajar (laptop, monitor, mouse)</li>
                                        <li>Pakaian layak pakai (jaket almamater, kemeja kuliah, jas)</li>
                                        <li>Perlengkapan kos (meja lipat, rak buku, dispenser)</li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="p-3 rounded-3 border bg-light h-100">
                                    <h3 class="h6 fw-bold text-danger mb-2 d-flex align-items-center gap-1">
                                        <i data-lucide="x-circle" class="pk-icon text-danger"></i>
                                        Barang Dilarang Keras
                                    </h3>
                                    <ul class="small mb-0 ps-3">
                                        <li>Barang ilegal, curian, atau tidak sah kepemilikannya</li>
                                        <li>Senjata tajam, miras, rokok, dan zat terlarang</li>
                                        <li>Jasa joki tugas kuliah, skripsi, atau kecurangan akademik</li>
                                        <li>Produk bajakan atau barang palsu yang melanggar hak cipta</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <p class="small text-secondary mb-0">
                            Penjual wajib mencantumkan skala kondisi yang jujur (1 = Bekas, 2 = Cukup, 3 = Baik, 4 = Sangat Bagus) beserta foto asli barang.
                        </p>
                    </div>
                </div>

                <!-- Kebijakan 3: Proteksi Sistem & Anti-Monopoli -->
                <div class="card pk-support-card">
                    <div class="card-header d-flex align-items-center gap-3">
                        <div class="pk-section-icon"><i data-lucide="shield" class="pk-icon"></i></div>
                        <h2 class="h5 fw-bold text-primary mb-0">3. Proteksi Sistem &amp; Pembatasan Pengajuan</h2>
                    </div>
                    <div class="card-body">
                        <p>Untuk mencegah penguncian stok dan menjaga integritas ekosistem marketplace:</p>
                        <ul>
                            <li><strong>Batas Maksimal 3 Pengajuan:</strong> Setiap akun pembeli dibatasi maksimal memiliki 3 pengajuan berstatus <em>Pending</em> aktif dalam waktu yang sama guna mencegah praktik monopoli barang.</li>
                            <li><strong>Auto-Close 1x24 Jam:</strong> Pengajuan pending yang tidak direspons penjual dalam kurun waktu 1x24 jam akan otomatis ditutup (closed), sehingga slot pengajuan pembeli kembali bebas.</li>
                            <li><strong>Auto-Done 2x24 Jam:</strong> Transaksi berstatus <em>Process</em> yang tidak dikonfirmasi lebih lanjut oleh penjual otomatis disesuaikan menjadi <em>Done</em> setelah 2x24 jam untuk mencegah penumpukan daftar barang tak bertuan (zombie listing).</li>
                        </ul>
                    </div>
                </div>

                <!-- Kebijakan 4: Pelaporan & Sanksi -->
                <div class="card pk-support-card">
                    <div class="card-header d-flex align-items-center gap-3">
                        <div class="pk-section-icon"><i data-lucide="alert-octagon" class="pk-icon"></i></div>
                        <h2 class="h5 fw-bold text-primary mb-0">4. Penanganan Laporan (Report) &amp; Sanksi Pelanggaran</h2>
                    </div>
                    <div class="card-body">
                        <p>
                            Pengguna dapat mengirimkan laporan aduan terhadap indikasi penipuan atau barang bermasalah dengan melampirkan berkas foto bukti. Superadmin berhak meninjau aduan dan mengambil tindakan tegas:
                        </p>
                        <ul class="mb-0">
                            <li>Penurunan tayang atau penghapusan produk bermasalah dari katalog.</li>
                            <li>Penangguhan (suspend) sementara akun pengguna yang dilaporkan.</li>
                            <li>Pemblokiran permanen (ban) bagi akun yang terbukti melakukan kecurangan berulang atau pelanggaran berat.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-4">
            <div class="pk-support-sidebar">
                <div class="card pk-support-card mb-4">
                    <div class="card-body">
                        <h3 class="h6 fw-bold text-primary mb-2">Butuh Bantuan?</h3>
                        <p class="small text-secondary mb-3">Jika Anda menemui pertanyaan seputar kebijakan atau mengalami kendala transaksi, tim kami siap membantu.</p>
                        <a href="<?= route('/kontak') ?>" class="btn btn-primary w-100 d-inline-flex align-items-center justify-content-center gap-2">
                            <i data-lucide="message-square" class="pk-icon"></i>
                            <span>Hubungi Kontak Kami</span>
                        </a>
                    </div>
                </div>

                <div class="card pk-support-card">
                    <div class="card-body">
                        <h3 class="h6 fw-bold text-primary mb-3">Menu Dukungan Lainnya</h3>
                        <div class="list-group list-group-flush">
                            <a href="<?= route('/panduan-keamanan-cod') ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center px-0 py-2 border-0">
                                <span class="d-flex align-items-center gap-2 small fw-semibold">
                                    <i data-lucide="map-pin" class="pk-icon text-primary"></i>
                                    Panduan Keamanan COD
                                </span>
                                <i data-lucide="chevron-right" class="pk-icon text-muted"></i>
                            </a>
                            <a href="<?= route('/syarat-ketentuan') ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center px-0 py-2 border-0">
                                <span class="d-flex align-items-center gap-2 small fw-semibold">
                                    <i data-lucide="file-text" class="pk-icon text-primary"></i>
                                    Syarat &amp; Ketentuan
                                </span>
                                <i data-lucide="chevron-right" class="pk-icon text-muted"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php Component::include('user/footer'); ?>
