
<?php

// Memanggil fungsi PHP
require __DIR__ . "/fungsi.php";

$judulHalaman = "Katalog Buku";
$pesan = "";
$kelasPesan = "pesan-sukses";

$kategori = [
    1 => "Pemrograman",
    2 => "Novel",
    3 => "Sejarah",
    4 => "Pengembangan Diri"
];

// Data buku
$buku = [
    [
        "judul" => "Clean Code",
        "penulis" => "Robert C. Martin",
        "kategori" => 1,
        "tahun" => 2008,
        "stok" => 5
    ],
    [
        "judul" => "Laskar Pelangi",
        "penulis" => "Andrea Hirata",
        "kategori" => 2,
        "tahun" => 2005,
        "stok" => 4
    ],
    [
        "judul" => "Bumi Manusia",
        "penulis" => "Pramoedya Ananta Toer",
        "kategori" => 2,
        "tahun" => 1980,
        "stok" => 0
    ],
    [
        "judul" => "Sapiens",
        "penulis" => "Yuval Noah Harari",
        "kategori" => 3,
        "tahun" => 2011,
        "stok" => 3
    ],
    [
        "judul" => "Atomic Habits",
        "penulis" => "James Clear",
        "kategori" => 4,
        "tahun" => 2018,
        "stok" => 6
    ]
];

// Memproses form tambah buku
if (isset($_POST["simpan"])) {

    $judulBaru = trim($_POST["judul"] ?? "");
    $penulisBaru = trim($_POST["penulis"] ?? "");

    if ($judulBaru === "" || $penulisBaru === "") {

        $pesan = "Judul dan penulis wajib diisi.";
        $kelasPesan = "pesan-error";

    } else {

        $buku[] = [
            "judul" => $judulBaru,
            "penulis" => $penulisBaru,
            "kategori" => (int) ($_POST["kategori"] ?? 1),
            "tahun" => (int) ($_POST["tahun"] ?? 0),
            "stok" => (int) ($_POST["stok"] ?? 0)
        ];

        $pesan = "Buku ditambahkan: " .
            htmlspecialchars($judulBaru) . ".";
    }
}

// Mengambil kata kunci pencarian
$kataCari = $_GET["cari"] ?? "";

// Menyaring data buku
$hasil = cariBuku($buku, $kataCari);

// Memanggil header
require __DIR__ . "/partials/header.php";
?>

<main class="konten">

    <h1><?= $judulHalaman ?></h1>

    <p class="ringkas">
        Menampilkan <?= count($hasil) ?>
        dari <?= count($buku) ?> judul.
    </p>

    <?php if ($pesan !== ""): ?>
        <p class="<?= $kelasPesan ?>">
            <?= $pesan ?>
        </p>
    <?php endif; ?>

    <?php if (count($hasil) === 0): ?>

        <p class="ringkas">
            Tidak ada buku yang cocok dengan kata kunci
            "<?= htmlspecialchars($kataCari) ?>".
        </p>

    <?php else: ?>

        <table class="tabel-data">

            <caption>
                Koleksi <?= NAMA_APLIKASI ?>
            </caption>

            <thead>
                <tr>
                    <th>Judul</th>
                    <th>Penulis</th>
                    <th>Kategori</th>
                    <th>Tahun</th>
                    <th>Stok</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($hasil as $b): ?>

                    <tr>
                        <td>
                            <?= htmlspecialchars($b["judul"]) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($b["penulis"]) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($kategori[$b["kategori"]]) ?>
                        </td>

                       <td>
                             <?= labelTahun((int) $b["tahun"]) ?>
                        </td>

                        <td>
                            <?= $b["stok"] ?>
                            &middot;
                            <?= labelStok((int) $b["stok"]) ?>
                        </td>
                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    <?php endif; ?>

</main>

<?php

// Memanggil sidebar dan footer
require __DIR__ . "/partials/sidebar.php";
require __DIR__ . "/partials/footer.php";

?>
