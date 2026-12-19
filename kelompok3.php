<script type="text/javascript" src="jquery-4.1.0.min.js"></script>

<script>
$(document).ready(function(){
    $("#aboutkelompok3").load("about.php");
})
$(document).ready(function(){
    $("#contactkelompok3").load("contact.php");
})
</script>

<?php
$placeholder = "Cari Anime apa?"; //text sebelum di input
$tampilkanMahasiswa = false; //belum muncul dulu
$daftarNim = ['067', '069', '097']; //data nim

$nim = trim((string) ($_GET['kelompok3'] ?? ''));
$searchQuery = trim((string) ($_GET['carikelompok3'] ?? ''));

// ngecek nim
if (in_array($nim, $daftarNim, true)) { //ngambil data yang tersedia
    $tampilkanMahasiswa = true; //di perbolehkan jika muncul jika terpenuhi syaratnya
}

// pencarian
if ($searchQuery !== '') { //nampung text yang di ketik user
    if (in_array($searchQuery, $daftarNim, true)) {
        $nim = $searchQuery;
        $tampilkanMahasiswa = true;
    } else {
        $placeholder = "Tidak menemukan Anime yang dicari";
    }
}
?>

<!DOCTYPE html>
<html lang="eng">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MITENIME</title>
    <link rel="stylesheet" href="src/css/kelompok3root.css">
    <link rel="stylesheet" href="src/css/kelompok3landingpage.css">
    <link rel="stylesheet" href="node_modules/bootstrap/dist/css/bootstrap.min.css">
</head>

<body style="background-color: var(--bg);">
    <section class="container-sm"
        style="display: flex; align-items: center; justify-content: center; gap: 10px; position: sticky; top: 0; background-color: var(--glass-bg); z-index: 1;">
        <img src="src/assets/icon.webp" height="50px">
        <h3 style="color: var(--text);">MITENIME</h3>
    </section>
    <header>
        <nav class="navkelompok3">
            <a href="#homekelompok3" class="nav-iconkelompok3">
                <img src="src/assets/home.webp">
                <span class="tipskelompok3">Home</span>
            </a>
            <a href="#aboutkelompok3" class="nav-iconkelompok3">
                <img src="src/assets/about.webp">
                <span class="tipskelompok3">About</span>
            </a>
            <a href="#contactkelompok3" class="nav-iconkelompok3">
                <img src="src/assets/contact.webp">
                <span class="tipskelompok3">Contact</span>
            </a>
            <a href="#galnimkelompok3" class="nav-iconkelompok3">
                <img src="src/assets/icon.webp">
                <span class="tipskelompok3">Gallery</span>
            </a>
        </nav>
    </header>
    <main>
        <section id="homekelompok3">
            <h1>MITENIME</h1>
            <img src="src/assets/icon.webp" class="iconkelompok3">
            <form action="kelompok3.php" method="GET">
                <input type="text" placeholder="<?= ($placeholder) ?>" name="carikelompok3">
            </form>
            <?php
            if ($tampilkanMahasiswa && $nim != '067') {
                include $nim . '.php'; //ngambil nim yang tersedia
            }
            ?>
            <p class="subtextkelompok3">Explore the anime everyone's talking about. Find exciting stories,
                legendary
                battles, and unforgettable adventures.</p>
        </section>
        <section id="aboutkelompok3">
            <!-- <h1>ABOUT MITENIME</h1>
            <p class="listparagraphkelompok3 pkelompok3">1. Welcome to MITENIME</p>
            <p class="paragraphkelompok3 pkelompok3">Welcome to MITENIME, a place for anime lovers to discover
                stories,
                explore fascinating worlds, and find their next favorite series. Whether you are a longtime
                anime
                enthusiast or a newcomer, MITENIME is here to make your journey through the world of anime
                simple,
                enjoyable, and unforgettable.</p>
            <p class="listparagraphkelompok3 pkelompok3">2. Anime Beyond Animation</p>
            <p class="paragraphkelompok3 pkelompok3">Anime is more than just animation. It is a powerful way to
                tell
                stories, express emotions, and inspire imagination. From breathtaking battles and mysterious
                fantasy
                worlds to heartwarming friendships and quiet moments of everyday life, every anime offers a
                unique
                experience that can leave a lasting impression.</p>
            <p class="listparagraphkelompok3 pkelompok3">3. Discover Something New</p>
            <p class="paragraphkelompok3 pkelompok3">There is always something new waiting to be discovered.
                Explore
                different genres, revisit familiar favorites, and uncover hidden gems you might have missed.
                Whether you
                enjoy thrilling adventures, emotional dramas, lighthearted comedy, or romantic stories, MITENIME
                helps
                you discover anime that matches your interests.</p>
            <p class="listparagraphkelompok3 pkelompok3">4. Your Story, Your World</p>
            <p class="paragraphkelompok3 pkelompok3">Every viewer has a different taste in storytelling, and
                every story
                has something special to offer. At MITENIME, we believe that finding the right anime is more
                than
                choosing what to watch; it is about discovering characters, worlds, and experiences that
                resonate with
                you. Find your story. Explore your world. Discover anime with MITENIME.</p> -->
        </section>
        <section id="contactkelompok3">
            <!-- <h1>CONTACT MITENIME</h1>
            <img src="src/assets/dc.webp" class="dciconkelompok3">
            <p class="paragraphcontactkelompok3 pkelompok3">Have a question, suggestion, or just want to share
                your
                thoughts about anime? We'd love to hear from you. Whether you have feedback about our website,
                recommendations for anime titles, or ideas to make MITENIME better, feel free to reach out.
                Every
                message helps us create a better experience for anime fans.</p> -->
        </section>
        <section id="galnimkelompok3" class="container border p-md-5 p-2">
            <h2 style="color: var(--text);">Explore Our Anime Collection</h2>
            <div class="row g-3 g-md-3">
                <div class="col-sm-6 col-md-4">
                    <img src="src/assets/gallery/animat.webp" alt="Anime Image 1" height="300px">
                </div>
                <div class="col-sm-6 col-md-4">
                    <img src="src/assets/gallery/nextdoor.webp" alt="Anime Image 1" height="300px">
                </div>
                <div class="col-sm-6 col-md-4">
                    <img src="src/assets/gallery/yns.webp" alt="Anime Image 1" height="300px">
                </div>
                <div class="col-sm-6 col-md-4">
                    <img src="src/assets/gallery/kxs.webp" alt="Anime Image 1" height="300px">
                </div>
                <div class="col-sm-6 col-md-4">
                    <img src="src/assets/gallery/comdi.webp" alt="Anime Image 1" height="300px">
                </div>
            </div>
        </section>
        <?php
        if ($nim === '067') {
            include '067.php';
        }
        ?>
    </main>
</body>

</html>