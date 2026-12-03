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
    .pk-support-sidebar {
        position: -webkit-sticky;
        position: sticky;
        top: 100px;
        z-index: 10;
    }
</style>
<?php $styles = Component::endFlush() ?>

<?php Component::include('user/header', [
    'title' => 'Panduan Keamanan COD',
    'styles' => $styles,
]); ?>

<main class="container py-4 py-lg-5">
    <?php Component::include('common/flasher'); ?>

    <?php Component::include("common/banner", [
        "title" => "Panduan Keamanan COD (Cash On Delivery)",
        "subtitle" => "Panduan resmi serah terima barang langsung dengan aman, nyaman, dan transparan di lingkungan kampus"
    ]); ?>

    <!-- Navigasi Tab Dukungan -->
    <div class="d-flex flex-wrap gap-2 mb-4 p-2 bg-light rounded-pill pk-dukungan-nav" style="width: fit-content; max-width: 100%;">
        <a href="<?= route('/kebijakan') ?>" class="nav-link d-inline-flex align-items-center gap-2">
            <i data-lucide="shield-check" class="pk-icon" aria-hidden="true"></i>
            <span>Kebijakan</span>
        </a>
        <a href="<?= route('/panduan-keamanan-cod') ?>" class="nav-link active d-inline-flex align-items-center gap-2">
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
                <!-- Highlight Banner COD -->
                <div class="card border-0 rounded-4 text-white p-4" style="background: linear-gradient(135deg, #1D356D 0%, #2563EB 100%);">
                    <div class="d-flex align-items-start gap-3">
                        <i data-lucide="shield" class="pk-icon pk-icon--lg flex-shrink-0" aria-hidden="true"></i>
                        <div>
                            <h2 class="h5 fw-bold mb-1">Pengingat Transaksi COD</h2>
                            <p class="small text-white-50 mb-0">
                                <em>"Pembayaran dilakukan langsung saat serah terima. Periksa barang sebelum membayar."</em> Seluruh transaksi pembayaran dan penyerahan dilakukan mandiri antar-mahasiswa secara tatap muka (hyper-local).
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Langkah 1: Koordinasi WhatsApp -->
                <div class="card pk-support-card">
                    <div class="card-header d-flex align-items-center gap-3">
                        <span class="pk-step-badge">1</span>
                        <h2 class="h5 fw-bold text-primary mb-0">Koordinasi Langsung Melalui WhatsApp</h2>
                    </div>
                    <div class="card-body">
                        <p>
                            Setelah pengajuan pembelian dikirimkan, sistem akan memunculkan tautan kontak WhatsApp penjual yang dilengkapi dengan pesan otomatis (<em>autofill message</em>) berisi identitas pengaju, nama barang, dan ID pengajuan.
                        </p>
                        <p class="mb-0">
                            Gunakan pesan tersebut untuk menyepakati waktu dan lokasi titik temu (COD) di sekitar kampus. Pastikan kedua belah pihak merespons dengan sopan dan jelas.
                        </p>
                    </div>
                </div>

                <!-- Langkah 2: Titik Temu Ramai -->
                <div class="card pk-support-card">
                    <div class="card-header d-flex align-items-center gap-3">
                        <span class="pk-step-badge">2</span>
                        <h2 class="h5 fw-bold text-primary mb-0">Pilih Titik Temu Ramai di Lingkungan Kampus</h2>
                    </div>
                    <div class="card-body">
                        <p>
                            Selalu sepakati lokasi pertemuan di area publik kampus yang terang, terbuka, dan memiliki petugas keamanan. Rekomendasi lokasi:
                        </p>
                        <div class="row g-2 mb-3">
                            <div class="col-sm-6">
                                <div class="p-2 border rounded-3 bg-light small">
                                    <i data-lucide="check" class="pk-icon text-success me-1"></i>
                                    Perpustakaan Pusat Kampus
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="p-2 border rounded-3 bg-light small">
                                    <i data-lucide="check" class="pk-icon text-success me-1"></i>
                                    Kantin Utama Mahasiswa
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="p-2 border rounded-3 bg-light small">
                                    <i data-lucide="check" class="pk-icon text-success me-1"></i>
                                    Lobi Fakultas / Student Center
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="p-2 border rounded-3 bg-light small">
                                    <i data-lucide="check" class="pk-icon text-success me-1"></i>
                                    Gedung Kuliah Bersama (GKB)
                                </div>
                            </div>
                        </div>
                        <div class="alert alert-warning border-0 rounded-3 mb-0">
                            <strong>Peringatan Keamanan:</strong> Dilarang keras melakukan transaksi di tempat sepi, lorong terpencil, atau kamar kos pihak yang belum dikenal secara pribadi.
                        </div>
                    </div>
                </div>

                <!-- Langkah 3: Jam Operasional -->
                <div class="card pk-support-card">
                    <div class="card-header d-flex align-items-center gap-3">
                        <span class="pk-step-badge">3</span>
                        <h2 class="h5 fw-bold text-primary mb-0">Lakukan Transaksi Pada Jam Operasional Kampus</h2>
                    </div>
                    <div class="card-body">
                        <p class="mb-0">
                            Jadwalkan pertemuan pada rentang jam perkuliahan aktif kampus (disarankan pukul <strong>08.00 - 17.00 WIB</strong>) di saat aktivitas kampus ramai. Hindari janji temu larut malam untuk meminimalisir potensi risiko kejahatan.
                        </p>
                    </div>
                </div>

                <!-- Langkah 4: Cek Kualitas Barang -->
                <div class="card pk-support-card">
                    <div class="card-header d-flex align-items-center gap-3">
                        <span class="pk-step-badge">4</span>
                        <h2 class="h5 fw-bold text-primary mb-0">Periksa Kondisi Fisik &amp; Kelengkapan Barang</h2>
                    </div>
                    <div class="card-body">
                        <p>
                            Sebelum menyerahkan pembayaran, pembeli berhak memeriksa barang secara menyeluruh:
                        </p>
                        <ul class="mb-3">
                            <li><strong>Buku &amp; Catatan:</strong> Pastikan keutuhan halaman, jilid, dan tingkat kebersihan coretan.</li>
                            <li><strong>Perangkat Elektronik:</strong> Nyalakan perangkat, uji layar, tombol, port, dan pengisi daya (charger).</li>
                            <li><strong>Kesesuaian Deskripsi:</strong> Pastikan kondisi barang sesuai dengan skala kondisi (1-4) yang dicantumkan pada listing PasarKampus.</li>
                        </ul>
                    </div>
                </div>

                <!-- Langkah 5: Pembayaran & Selesai -->
                <div class="card pk-support-card">
                    <div class="card-header d-flex align-items-center gap-3">
                        <span class="pk-step-badge">5</span>
                        <h2 class="h5 fw-bold text-primary mb-0">Pembayaran dan Konfirmasi Transaksi</h2>
                    </div>
                    <div class="card-body">
                        <p class="mb-0">
                            Setelah kedua belah pihak sepakat, lakukan pembayaran tunai (disarankan uang pas) atau transfer langsung di tempat. Penjual kemudian mengonfirmasi status transaksi menjadi <strong>Selesai (Done)</strong> di sistem PasarKampus agar data rekapitulasi penjualan tercatat rapi.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-4">
            <div class="pk-support-sidebar">
                <div class="card pk-support-card mb-4">
                    <div class="card-body">
                        <h3 class="h6 fw-bold text-primary mb-2">Menemukan Masalah?</h3>
                        <p class="small text-secondary mb-3">Jika Anda menemukan indikasi penipuan atau barang bermasalah, gunakan fitur aduan atau hubungi kami.</p>
                        <a href="<?= route('/kontak') ?>" class="btn btn-outline-primary w-100 d-inline-flex align-items-center justify-content-center gap-2">
                            <i data-lucide="message-square" class="pk-icon"></i>
                            <span>Hubungi Kontak Kami</span>
                        </a>
                    </div>
                </div>

                <div class="card pk-support-card">
                    <div class="card-body">
                        <h3 class="h6 fw-bold text-primary mb-3">Menu Dukungan Lainnya</h3>
                        <div class="list-group list-group-flush">
                            <a href="<?= route('/kebijakan') ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center px-0 py-2 border-0">
                                <span class="d-flex align-items-center gap-2 small fw-semibold">
                                    <i data-lucide="shield-check" class="pk-icon text-primary"></i>
                                    Kebijakan Privasi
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
