<?php
include 'koneksi.php';
// $id = $_GET['id'];
$id = $_GET['id'];
$produk = mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM produk WHERE idproduk=$id"));
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $produk['nama']; ?> - Detail Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="style.css" rel="stylesheet">
</head>

<body>
    <div class="container py-4 product-detail">
        <a href="index.php" class="btn btn-secondary mb-4"><i class="fas fa-arrow-left me-2"></i>Kembali ke Daftar Produk</a>
        <h4 class="recommendation-heading">Rekomendasi Produk Serupa</h4>
        <div class="row">
            <?php
            // Panggil rekomendasi.py
            $cmd = escapeshellcmd("python rekomendasi.py " . $id);
            $output = shell_exec($cmd);
            $hasil = json_decode($output, true);

            $delay = 0;
            foreach ($hasil as $rec) {
                $rec_produk = mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM produk"));
                $delay += 100;
            ?>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="team-item text-center rounded overflow-hidden">
                        <img style="height: 400px; object-fit: cover;" class="img-fluid" src="foto/<?= $rec_produk['fotoproduk'] ?>" alt="">
                        <div class="team-text">
                            <div class="team-title">
                                <h5><?= $rec_produk["namaproduk"] ?></h5>
                                <span><?= $rec_produk['namakategori'] ?></span>
                                <span>Rp <?= number_format($rec_produk['hargaproduk']) ?></span>
                            </div>
                            <div class="team-social">
                                <a href="detail.php?id=<?= $rec_produk['idproduk'] ?>" class="btn btn-primary rounded-pill py-3 px-5 w-100">
                                    Detail
                                </a>
                                <?php if ($idUser) : ?>
                                    <form method="post">
                                        <input type="hidden" name="idproduk" value="<?= $rec_produk['idproduk'] ?>">
                                        <?php if (in_array($rec_produk['idproduk'], $wishlistIds)) : ?>
                                            <button type="submit" name="wishlist_action" value="remove" style="background:none;border:none;">
                                                <span style="font-size: 24px; color:red;">❤️</span>
                                            </button>
                                        <?php else : ?>
                                            <button type="submit" name="wishlist_action" value="add" style="background:none;border:none;">
                                                <span style="font-size: 24px; color:black;">🖤</span>
                                            </button>
                                        <?php endif ?>
                                    </form>
                                <?php endif ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css">
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            AOS.init({
                duration: 800,
                easing: 'ease-in-out',
                once: true
            });
        });
    </script>
</body>

</html>