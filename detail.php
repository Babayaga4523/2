<?php
session_start();
include 'koneksi.php';
$id = $_GET['id'];
$idProduk = $_GET["id"];
$ambil = $koneksi->query("SELECT*FROM produk JOIN kategori ON produk.idkategori = kategori.idkategori WHERE idproduk='$idProduk'");
$detail = $ambil->fetch_assoc();
$kategori = $detail["idkategori"];

$akun = $_SESSION['pengguna'] ?? null;
$idUser = $akun['id'] ?? 0;

if ($idUser) {
    $result = $koneksi->query("SELECT * FROM wishlist WHERE id = '$idUser' AND idproduk = $idProduk");
}
     
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['wishlist_action'])) {
    if ($_POST['wishlist_action'] == 'add') {
        $query = "INSERT INTO wishlist (id, idproduk) VALUES ($idUser, $idProduk)";
        $koneksi->query($query);
    } elseif ($_POST['wishlist_action'] == 'remove') {
        $query = "DELETE FROM wishlist WHERE id = $idUser AND idproduk = $idProduk";
        $koneksi->query($query);
    }

    header("Location: " . $_SERVER['PHP_SELF'] . "?id=$idProduk");
    exit;
}

include 'header.php';
?>
<div class="container-fluid page-header py-6 wow fadeIn" data-wow-delay="0.1s">
    <div class="container text-center pt-5 pb-3">
        <h1 class="display-4 text-white animated slideInDown mb-3">Detail</h1>
        <nav aria-label="breadcrumb animated slideInDown">
            <ol class="breadcrumb justify-content-center mb-0">
                <li class="breadcrumb-item"><a class="text-white" href="#">Home</a></li>
                <li class="breadcrumb-item text-primary active" aria-current="page">Detail</li>
            </ol>
        </nav>
    </div>
</div>

<div class="container-xxl py-6">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s">
                <div class="row position-relative h-100">
                    <img style="height: 500px;object-fit: cover;" class="img-fluid rounded" src="foto/<?php echo $detail["fotoproduk"]; ?>" alt="">
                </div>
            </div>
            <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.5s">
                <div class="h-100">
                    <h3><?php echo $detail["namaproduk"] ?></h3>
                    <p class="price"><span>Rp. <?php echo number_format($detail["hargaproduk"]); ?></span></p>
                    <?php if ($idUser) : ?>
                        <div>
                            <form method="post">
                                <?php if (mysqli_num_rows($result) > 0) : ?>
                                    <button type="submit" name="wishlist_action" value="remove" style="background:none;border:none;">
                                        <span style="font-size: 24px; color:red;">❤️</span>
                                    </button>
                                <?php else : ?>
                                    <button type="submit" name="wishlist_action" value="add" style="background:none;border:none;">
                                        <span style="font-size: 24px; color:black;">🖤</span>
                                    </button>
                                <?php endif ?>
                            </form>
                        </div>
                        <br>
                    <?php endif ?>
                    <b><?= $detail['namakategori'] ?></b>
                    <b><?= $detail['tipe_kulit'] ?></b>
                    <span style="color: #000;font-size:15pt !important;"><?php echo $detail["deskripsiproduk"]; ?></span>
                    <div class="row mt-4">
                        <div class="w-100"></div>
                        <div class="col-md-12">
                            <p style="color: #000;font-size:15pt !important;">Brand : <br><?php echo $detail["brand"]; ?></p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="w-100"></div>
                        <div class="col-md-12">
                            <p style="color: #000;font-size:15pt !important;">Ingredient : <br><?php echo $detail["komposisi"]; ?></p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="d-flex justify-content-start">
                            <a href="<?= $detail['link'] ?>">
                                <button class="btn btn-primary btn"><i class="fas fa-shopping-cart"></i> Buy Now</button>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php
        if ($idUser) {
        ?>
            <div class="row mt-5">
                <?php
                // Ambil wishlist user
                $wishlistIds = [];
                $wishlistResult = $koneksi->query("SELECT idproduk FROM wishlist WHERE id = '$idUser'");
                while ($row = $wishlistResult->fetch_assoc()) {
                    $wishlistIds[] = $row['idproduk'];
                }

                // Jalankan rekomendasi.py via batch agar support Windows
                $cmd = __DIR__ . DIRECTORY_SEPARATOR . "run_rekomendasi.bat " . escapeshellarg($idProduk) . " " . escapeshellarg($idUser) . " 2>&1";
                $output = shell_exec($cmd);
                $hasil = json_decode($output, true);

                if (is_array($hasil) && count($hasil) > 0) {
                    echo "<div class='d-flex justify-content-between align-items-center mb-3'>";
                    echo "<h4 class='mt-4'>Rekomendasi Produk Untuk Kamu</h4>";
                    echo "<button type='button' class='btn btn-primary' data-bs-toggle='modal' data-bs-target='#evaluationModal'>";
                    echo "<i class='fas fa-table me-2'></i>Lihat Tabel Evaluasi";
                    echo "</button>";
                    echo "</div>";
                    echo "<hr class='mb-3 mt-2'>";
                    foreach ($hasil as $rec) {
                        if (!isset($rec['idproduk'])) continue;
                        $idRec = (int)$rec['idproduk'];
                        $queryProduk = "SELECT * FROM produk JOIN kategori ON produk.idkategori = kategori.idkategori WHERE idproduk = $idRec";
                        $resProduk = $koneksi->query($queryProduk);
                        if (!$resProduk || $resProduk->num_rows == 0) continue;
                        $rec_produk = $resProduk->fetch_assoc();
                ?>
                        <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                            <div class="team-item text-center rounded overflow-hidden">
                                <img style="height: 400px; object-fit: cover;" class="img-fluid" src="foto/<?= htmlspecialchars($rec_produk['fotoproduk']) ?>" alt="<?= htmlspecialchars($rec_produk['namaproduk']) ?>">
                                <div class="team-text">
                                    <div class="team-title p-3" style="font-size: 13px;">
                                        <h6><?= htmlspecialchars($rec_produk["namaproduk"]) ?></h6>
                                        <b><?= $rec_produk['tipe_kulit'] ?></b>
                                        <span><?= htmlspecialchars($rec_produk['namakategori']) ?></span>
                                        <span>Rp <?= number_format($rec_produk['hargaproduk']) ?></span>
                                    </div>
                                    <div class="team-social p-2">
                                        <a href="detail.php?id=<?= $rec_produk['idproduk'] ?>" class="btn btn-primary rounded-pill py-3 px-5 w-100">
                                            Detail
                                        </a>
                                        <form method="post" style="display:inline;">
                                            <input type="hidden" name="idproduk" value="<?= $rec_produk['idproduk'] ?>">
                                            <?php if (in_array($rec_produk['idproduk'], $wishlistIds)) : ?>
                                                <button type="submit" name="wishlist_action" value="remove" style="background:none;border:none; cursor:pointer;">
                                                    <span style="font-size: 24px; color:red;">❤️</span>
                                                </button>
                                            <?php else : ?>
                                                <button type="submit" name="wishlist_action" value="add" style="background:none;border:none; cursor:pointer;">
                                                    <span style="font-size: 24px; color:black;">🖤</span>
                                                </button>
                                            <?php endif ?>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                <?php
                    }
                ?>
                <!-- Modal for Evaluation Analysis -->
                <div class="modal fade" id="evaluationModal" tabindex="-1" aria-labelledby="evaluationModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="evaluationModalLabel">Analisa Rekomendasi</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped">
                                        <thead class="table-light">
                                            <tr>
                                                <th>No</th>
                                                <th>Referensi</th>
                                                <th>Rekomendasi</th>
                                                <th style="white-space: nowrap;">Cosine Similarity</th>
                                                <th>Persentase</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            foreach ($hasil as $index => $rec) {
                                                if (!isset($rec['idproduk'])) continue;
                                                $idRec = (int)$rec['idproduk'];
                                                $resProduk = $koneksi->query("SELECT * FROM produk WHERE idproduk = $idRec");
                                                if (!$resProduk || $resProduk->num_rows == 0) continue;
                                                $rec_produk = $resProduk->fetch_assoc();
                                                $similarity = isset($rec['score']) ? $rec['score'] : 0;
                                                $percentage = round($similarity * 100, 2);
                                            ?>
                                                <tr>
                                                    <td><?= $index + 1 ?></td>
                                                    <td><?= htmlspecialchars($detail['namaproduk']) ?></td>
                                                    <td><?= htmlspecialchars($rec_produk['namaproduk']) ?></td>
                                                    <td><?= number_format($similarity, 4) ?></td>
                                                    <td><?= $percentage ?>%</td>
                                                </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
                } else {
                    echo "<p>Rekomendasi Tidak Tersedia</p>";
                }
                ?>
            </div>
        <?php
        }
        ?>
    </div>
</div>

<?php
include 'footer.php';
?>