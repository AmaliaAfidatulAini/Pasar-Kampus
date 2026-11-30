<?php
declare(strict_types=1);

$session = get_session();
$userId = (int) ($session['user_id'] ?? 0);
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

<?php Component::include('user/header', [
    'title' => 'Kontak Kami',
    'styles' => $styles,
]); ?>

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
