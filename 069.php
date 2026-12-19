<link rel="stylesheet" href="src/css/formkelompok3069.css">

<?php

$nama069 = '';
$judul069 = '';
$genre069 = '';
$pesan069 = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['simpan069'])) {
    $nama069 = trim($_POST['nama069'] ?? '');
    $judul069 = trim($_POST['judul069'] ?? '');
    $genre069 = trim($_POST['genre069'] ?? '');

    if ($nama069 !== '' && $judul069 !== '' && $genre069 !== '') {
        $pesan069 = 'Rekomendasi anime berhasil disimpan.';
    } else {
        $pesan069 = 'Silakan lengkapi semua kolom.';
    }
}
?>

<style>
    @media screen and (width <=300px) {
        .pfp069 {
            border-radius: 50%;
        }
    }
</style>

<div class="panelmahasiswa069">
    <h2>Rekomendasi Anime 069</h2>
    <p>Bagikan anime yang menurutmu layak ditonton.</p>

    <form action="kelompok3.php?carikelompok3=069" method="POST">
        <img class="pfp069" src="src/assets/069.webp" alt="069" height="200px" width="200px">
        <label for="nama069">Nama kamu</label>
        <input type="text" id="nama069" name="nama069" placeholder="Masukkan nama"
            value="<?= htmlspecialchars($nama069, ENT_QUOTES, 'UTF-8') ?>" required>

        <label for="judul069">Judul anime pilihan</label>
        <input type="text" id="judul069" name="judul069" placeholder="Contoh: One Piece"
            value="<?= htmlspecialchars($judul069, ENT_QUOTES, 'UTF-8') ?>" required>

        <label for="genre069">Genre anime</label>
        <input type="text" id="genre069" name="genre069" placeholder="Contoh: Action, Comedy"
            value="<?= htmlspecialchars($genre069, ENT_QUOTES, 'UTF-8') ?>" required>

        <button type="submit" name="simpan069" value="1">Simpan Rekomendasi</button>
    </form>

    <?php if ($pesan069 !== ''): ?>
        <div class="hasilmahasiswa069">
            <h3><?= htmlspecialchars($pesan069, ENT_QUOTES, 'UTF-8') ?></h3>
            <?php if ($nama069 !== '' && $judul069 !== '' && $genre069 !== ''): ?>
                <p><strong>Nama:</strong> <?= htmlspecialchars($nama069, ENT_QUOTES, 'UTF-8') ?></p>
                <p><strong>Anime:</strong> <?= htmlspecialchars($judul069, ENT_QUOTES, 'UTF-8') ?></p>
                <p><strong>Genre:</strong> <?= htmlspecialchars($genre069, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>