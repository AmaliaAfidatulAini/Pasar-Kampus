<?php
declare(strict_types=1);
?>

<?php Component::flush() ?>
<link rel="stylesheet" href="<?= asset('css/support.css') ?>">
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

    <div class="row g-4">
        <div class="col-12 col-lg-8">
            <div class="d-flex flex-column gap-4">
                <!-- Kebijakan 1: Data & Kredibilitas Pengguna -->
                <div class="card pk-support-card pk-support-section" id="data-verifikasi">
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
                            <li>Data pribadi Anda tidak akan pernah dijual atau diserahkan kepada pihak luar tanpa izin.</li>
                        </ul>
                        <div class="alert alert-primary border-0 rounded-3 mb-0" style="background-color: #EEF2FF; color: #1D356D;">
                            <i data-lucide="info" class="pk-icon me-2"></i>
                            <strong>Prinsip Akun:</strong> Satu akun memiliki akses ganda, dapat digunakan sebagai penjual sekaligus pembeli barang preloved.
                        </div>
                    </div>
                </div>

                <!-- Kebijakan 2: Kebijakan Barang & Katalog -->
                <div class="card pk-support-card pk-support-section" id="katalog">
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
                <div class="card pk-support-card pk-support-section" id="proteksi">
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
                <div class="card pk-support-card pk-support-section" id="laporan">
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
            <div class="pk-support-sidebar d-flex flex-column gap-4">
                <?php Component::include('common/support-contact'); ?>
                <?php Component::include('common/support-nav', ['active' => 'kebijakan']); ?>
            </div>
        </div>
    </div>
</main>

<?php Component::include('user/footer'); ?>
