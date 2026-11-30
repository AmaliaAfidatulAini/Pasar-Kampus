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
    'title' => 'Syarat & Ketentuan Layanan',
    'styles' => $styles,
]); ?>

<main class="container py-4 py-lg-5">
    <?php Component::include('common/flasher'); ?>

    <?php Component::include("common/banner", [
        "title" => "Syarat &amp; Ketentuan (Terms &amp; Services)",
        "subtitle" => "Aturan dan pedoman resmi penggunaan layanan marketplace PasarKampus bagi seluruh civitas akademika mahasiswa"
    ]); ?>

    <!-- Navigasi Tab Dukungan -->
    <div class="d-flex flex-wrap gap-2 mb-4 p-2 bg-light rounded-pill pk-dukungan-nav" style="width: fit-content; max-width: 100%;">
        <a href="<?= route('/kebijakan') ?>" class="nav-link d-inline-flex align-items-center gap-2">
            <i data-lucide="shield-check" class="pk-icon" aria-hidden="true"></i>
            <span>Kebijakan</span>
        </a>
        <a href="<?= route('/panduan-keamanan-cod') ?>" class="nav-link d-inline-flex align-items-center gap-2">
            <i data-lucide="map-pin" class="pk-icon" aria-hidden="true"></i>
            <span>Panduan Keamanan COD</span>
        </a>
        <a href="<?= route('/syarat-ketentuan') ?>" class="nav-link active d-inline-flex align-items-center gap-2">
            <i data-lucide="file-text" class="pk-icon" aria-hidden="true"></i>
            <span>Syarat &amp; Ketentuan</span>
        </a>
    </div>

    <div class="row g-4">
        <div class="col-12 col-lg-8">
            <div class="d-flex flex-column gap-4">
                <!-- Pasal 1: Peran Platform -->
                <div class="card pk-support-card">
                    <div class="card-header d-flex align-items-center gap-3">
                        <div class="pk-section-icon"><i data-lucide="layout-grid" class="pk-icon"></i></div>
                        <h2 class="h5 fw-bold text-primary mb-0">1. Peran Platform PasarKampus</h2>
                    </div>
                    <div class="card-body">
                        <p class="mb-0">
                            PasarKampus bertindak secara eksklusif sebagai wadah perantara katalog digital dan alur pengajuan transaksi barang preloved. Pada bagian transaksi pembayaran dan serah terima barang dilakukan secara langsung antar-pengguna (Cash on Delivery / COD) di luar platform tanpa melibatkan sistem perantara pembayaran (<em>no payment gateway/escrow</em>).
                        </p>
                    </div>
                </div>

                <!-- Pasal 2: Kewajiban Penjual -->
                <div class="card pk-support-card">
                    <div class="card-header d-flex align-items-center gap-3">
                        <div class="pk-section-icon"><i data-lucide="tag" class="pk-icon"></i></div>
                        <h2 class="h5 fw-bold text-primary mb-0">2. Kewajiban Penjual (Seller)</h2>
                    </div>
                    <div class="card-body">
                        <ul class="mb-0">
                            <li>Penjual hanya diperbolehkan memposting barang miliknya sendiri secara jujur, mencakup foto asli, deskripsi detail, skala kondisi sebenarnya (1–4: Bekas, Cukup, Baik, Sangat Bagus), dan harga jual yang wajar.</li>
                            <li>Dilarang keras memperjualbelikan barang curian, barang ilegal, barang palsu/bajakan, serta barang berbahaya yang melanggar hukum dan tata tertib kampus.</li>
                            <li>Penjual wajib meninjau antrean pengajuan pembelian masuk untuk disetujui (ACC) atau ditolak/dibatalkan secara tepat waktu.</li>
                            <li>Setelah proses COD selesai dilakukan, penjual wajib mengonfirmasi status transaksi menjadi Selesai (<em>Done</em>).</li>
                        </ul>
                    </div>
                </div>

                <!-- Pasal 3: Kewajiban Pembeli -->
                <div class="card pk-support-card">
                    <div class="card-header d-flex align-items-center gap-3">
                        <div class="pk-section-icon"><i data-lucide="shopping-bag" class="pk-icon"></i></div>
                        <h2 class="h5 fw-bold text-primary mb-0">3. Kewajiban Pembeli (Buyer)</h2>
                    </div>
                    <div class="card-body">
                        <ul class="mb-0">
                            <li>Pembeli hanya mengajukan pembelian pada barang yang benar-benar berminat untuk dibeli.</li>
                            <li><strong>Pembatasan Pengajuan:</strong> Setiap akun pembeli dibatasi maksimal memiliki <strong>3 pengajuan berstatus pending</strong> pada waktu yang bersamaan untuk mencegah penguncian barang dan praktik monopoli.</li>
                            <li>Pembeli wajib berkoordinasi secara aktif dan sopan melalui tautan WhatsApp yang disediakan sistem untuk menyepakati janji temu serah terima fisik (COD).</li>
                            <li>Pembeli dapat membatalkan pengajuan secara mandiri selama status pengajuan masih berstatus <em>Pending</em>.</li>
                        </ul>
                    </div>
                </div>

                <!-- Pasal 4: Ketentuan Status Pengajuan & Transaksi -->
                <div class="card pk-support-card">
                    <div class="card-header d-flex align-items-center gap-3">
                        <div class="pk-section-icon"><i data-lucide="clock" class="pk-icon"></i></div>
                        <h2 class="h5 fw-bold text-primary mb-0">4. Ketentuan Status Pengajuan &amp; Otomatisasi (Timeout)</h2>
                    </div>
                    <div class="card-body">
                        <ul class="mb-0">
                            <li><strong>Auto-Close 1x24 Jam:</strong> Pengajuan berstatus <em>Pending</em> yang tidak ditanggapi penjual otomatis kadaluarsa dan ditutup (<em>closed</em>) setelah 1x24 jam agar ketersediaan barang kembali terbuka bagi pembeli lain.</li>
                            <li><strong>Auto-Done 2x24 Jam:</strong> Transaksi berstatus <em>Process</em> yang tidak dikonfirmasi lanjutan otomatis menjadi <em>Done</em> setelah 2x24 jam untuk mencegah terjadinya penumpukan daftar barang tak bertuan (<em>zombie listing</em>).</li>
                        </ul>
                    </div>
                </div>

                <!-- Pasal 5: Pelaporan & Penegakan Aturan -->
                <div class="card pk-support-card">
                    <div class="card-header d-flex align-items-center gap-3">
                        <div class="pk-section-icon"><i data-lucide="shield-alert" class="pk-icon"></i></div>
                        <h2 class="h5 fw-bold text-primary mb-0">5. Pelaporan &amp; Penegakan Sanksi Pengguna</h2>
                    </div>
                    <div class="card-body">
                        <p class="mb-0">
                            Pengguna dapat melaporkan indikasi kecurangan, penipuan, atau akun bermasalah melalui fitur <em>Report</em> dengan menyertakan lampiran foto bukti. Superadmin berhak melakukan peninjauan dan mengambil tindakan tegas berupa penurunan tayang barang, penangguhan akun (<em>suspend</em>), hingga pemblokiran permanen (<em>ban</em>).
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-4">
            <div class="pk-support-sidebar">
                <div class="card pk-support-card mb-4">
                    <div class="card-body">
                        <h3 class="h6 fw-bold text-primary mb-2">Punya Pertanyaan?</h3>
                        <p class="small text-secondary mb-3">Jika Anda memerlukan bantuan mengenai ketentuan layanan, hubungi tim kami.</p>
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
                            <a href="<?= route('/kebijakan') ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center px-0 py-2 border-0">
                                <span class="d-flex align-items-center gap-2 small fw-semibold">
                                    <i data-lucide="shield-check" class="pk-icon text-primary"></i>
                                    Kebijakan Privasi
                                </span>
                                <i data-lucide="chevron-right" class="pk-icon text-muted"></i>
                            </a>
                            <a href="<?= route('/panduan-keamanan-cod') ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center px-0 py-2 border-0">
                                <span class="d-flex align-items-center gap-2 small fw-semibold">
                                    <i data-lucide="map-pin" class="pk-icon text-primary"></i>
                                    Panduan Keamanan COD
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
