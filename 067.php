<link rel="stylesheet" href="src/css/kelompok3landingpage.css">
<link rel="stylesheet" href="src/css/kelompok3root.css">
<link rel="stylesheet" href="src/css/kelompok3067.css">

<section id="page067kelompok3">
    <div class="forminputan067">
        <img class="pfp067" src="src/assets/pfp.webp">
        <form action="kelompok3.php?carikelompok3=067#page067kelompok3" method="POST">
            <label>Username : <input type="text" name="pengguna067" class="inputform067" placeholder="Username"
                    required></label>
            <label>Anime Favorit : <input type="text" name="anime067" class="inputform067"
                    placeholder="Masukan Anime Favorite" required></label>
            <button type="submit" name="kirim067" class="btn067">Send</button>
        </form>

        <?php
        if (isset($_POST['kirim067'])) {
            $pengguna = ($_POST['pengguna067'] ?? '');
            $anime = ($_POST['anime067'] ?? '');
            ?>

            <div class="hasil067">
                <p>Nama Pengguna : <?= $pengguna ?></p>
                <p>Anime Favorit : <?= $anime ?></p>
                <p>Data Berhasil Di Input</p>
            </div>

            <?php
        }
        ?>
    </div>
</section>