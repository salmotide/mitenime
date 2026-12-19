<link rel="stylesheet" href="src/css/formkelompok3097.css">
<link rel="stylesheet" href="node_modules/bootstrap/dist/css/bootstrap.min.css">

<?php
$hasil097 = false;
if (
    $_SERVER['REQUEST_METHOD'] === 'POST'
    && isset($_POST['hasil097'])
) {
    $pengguna097 = htmlspecialchars(
        trim($_POST['pengguna097'] ?? ''),
    );

    $anime097 = htmlspecialchars(
        trim($_POST['anime097'] ?? ''),
    );

    $rating097 = htmlspecialchars(
        trim($_POST['rating097'] ?? ''),
    );

    $hasil097 = true;
}
?>

<style>
    @media screen and (width <=300px) {
        .bulat097 {
            border-radius: 999px;
        }
    }
</style>

<div class="panelmahasiswa097">
    <h2>097</h2>
    <form action="kelompok3.php?carikelompok3=097" method="POST">
        <img class="bulat097" src="src/assets/salico.webp" alt="salomo icon"
            style="object-fit: cover; object-position: top;">
        <label for="pengguna097">Nama pengguna</label>
        <input type="text" placeholder="Masukan Namamu" id="pengguna097" name="pengguna097" required>

        <label for="anime097">Anime favorit</label>
        <input type="text" placeholder="Contoh: Overflow" id="anime097" name="anime097" required>

        <label for="rating097">Rate</label>
        <input type="number" placeholder="Rate 1-10" id="rating097" name="rating097" min="1" max="10" required>

        <button type="submit" name="hasil097" value="1">
            Kirim
        </button>
    </form>

    <?php if ($hasil097): ?>
        <div class="hasilmahasiswa097">
            <h3>Data berhasil diterima</h3>
            <p>Nama: <?= $pengguna097 ?></p>
            <p>Anime favorit: <?= $anime097 ?></p>
            <p>Rating: <?= $rating097 ?></p>
        </div>
    <?php endif; ?>
</div>