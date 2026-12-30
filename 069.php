<link rel="stylesheet" href="src/css/formkelompok3069.css">

<?php

$nama069 = '';
$judul069 = '';
$genre069 = '';
$status069 = '';
$alasan069 = '';
$pesan069 = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['simpan069'])) {
    $nama069 = trim($_POST['nama069'] ?? '');
    $judul069 = trim($_POST['judul069'] ?? '');
    $genre069 = trim($_POST['genre069'] ?? '');
    $status069 = trim($_POST['status069'] ?? '');
    $alasan069 = trim($_POST['alasan069'] ?? '');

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


        <fieldset>
            <legend>Status tontonan</legend>
            <label><input type="radio" name="status069" value="Sudah tamat" checked> Sudah tamat</label>
            <label><input type="radio" name="status069" value="Sedang ditonton"> Sedang ditonton</label>
        </fieldset>

        <label for="alasan069">Alasan merekomendasikan</label>
        <textarea id="alasan069" name="alasan069" rows="4" placeholder="Kenapa anime ini layak ditonton?" required></textarea>

        <button type="submit" name="simpan069" value="1">Simpan Rekomendasi</button>
    </form>

    <?php if ($pesan069 !== ''): ?>
        <div class="hasilmahasiswa069">
            <h3><?= htmlspecialchars($pesan069, ENT_QUOTES, 'UTF-8') ?></h3>
            <?php if ($nama069 !== '' && $judul069 !== '' && $genre069 !== ''): ?>
                <p><strong>Nama:</strong> <?= htmlspecialchars($nama069, ENT_QUOTES, 'UTF-8') ?></p>
                <p><strong>Anime:</strong> <?= htmlspecialchars($judul069, ENT_QUOTES, 'UTF-8') ?></p>
                <p><strong>Genre:</strong> <?= htmlspecialchars($genre069, ENT_QUOTES, 'UTF-8') ?></p>
                <p><strong>Status:</strong> <?= htmlspecialchars($status069, ENT_QUOTES, 'UTF-8') ?></p>
                <p><strong>Alasan:</strong> <?= htmlspecialchars($alasan069, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

<div id="output069"></div>
<button type="button" id="hapus069" name="hapus069">Hapus hasil</button>

<style>
    .sukses069 {
        border: 2px solid green;
        background: #e8f7e8;
        color: #000;
        padding: 10px;
    }

    .gagal069 {
        border: 2px solid red;
        background: #fdeaea;
        color: #000;
        padding: 10px;
    }
</style>

<script>
    function hapus069() {
        $("#output069").empty().removeClass("sukses069 gagal069");
    }

    $("#nama069").closest("form").submit(function (e) {
        e.preventDefault(); /* halaman tidak reload */
        hapus069();
        $(this).siblings(".hasilmahasiswa069").remove();

        /* ambil bagian hasil saja dari 069.php, data dikirim dengan POST */
        $("#output069").load("069.php .hasilmahasiswa069", {
            simpan069: "1",
            nama069: $("#nama069").val(),
            judul069: $("#judul069").val(),
            genre069: $("#genre069").val(),
            status069: $("input[name='status069']:checked").val(),
            alasan069: $("#alasan069").val()
        }, function (responseTxt, statusTxt, xhr) {
            if (statusTxt == "error") {
                $(this).addClass("gagal069").text("Error: " + xhr.status + " " + xhr.statusText);
            } else if ($(this).find("p").length == 0) {
                $(this).addClass("gagal069");
            } else {
                $(this).addClass("sukses069");
            }
        });
    });

    $("#hapus069").click(function () {
        hapus069();
        $("#nama069").closest("form")[0].reset();
    });
</script>