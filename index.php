<?php
session_start();
include 'koneksi.php';
?>

<?php include 'header.php'; ?>
<div class="container-fluid p-0 pb-5 wow fadeIn" data-wow-delay="0.1s">
    <div class="owl-carousel header-carousel position-relative">
        <div class="owl-carousel-item position-relative">
            <img class="img-fluid" style="height: 800px;object-fit: cover;" src="foto/home.webp"" alt="">
            <div class=" owl-carousel-inner">
            <div class="container">
                <div class="row justify-content-start">
                    <div class="col-lg-8">
                        <p class="text-white text-uppercase fw-bold mb-2">WELCOME TO</p>
                        <h1 class="display-1 text-light mb-4 animated slideInDown">SOCIOLLA</h1>
                        <p class="text-light fs-5 mb-4 pb-3">Rekomendasi Skincare</p>
                        <a href="produk.php" class="btn btn-primary rounded-pill py-3 px-5">Produk</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="owl-carousel-item position-relative">
        <img class="img-fluid" style="height: 800px;object-fit: cover;" src="foto/home.webp" alt="">
        <div class="owl-carousel-inner">
            <div class="container">
                <div class="row justify-content-start">
                    <div class="col-lg-8">
                        <p class="text-white text-uppercase fw-bold mb-2">WELCOME TO</p>
                        <h1 class="display-1 text-light mb-4 animated slideInDown">SOCIOLLA</h1>
                        <p class="text-light fs-5 mb-4 pb-3">Rekomendasi Skincare</p>
                        <a href="produk.php" class="btn btn-primary rounded-pill py-3 px-5">Produk</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>

<div class="container-xxl py-6">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s">
                <div class="row img-twice position-relative h-100">
                    <div class="col-12">
                        <img class="img-fluid rounded" width="100%" src="assets/profil.png" alt="">
                    </div>
                </div>
            </div>
            <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.5s">
                <div class="h-100">
                    <p class="text-primary text-uppercase mb-2">About</p>
                    <h1 class="display-6 mb-4">Rekomendasi Sociolla Skincare</h1>
                    <p>Sociolla Skincare adalah pilihan terbaik bagi kamu yang ingin merawat kulit dengan produk berkualitas dari brand ternama. Sociolla menyediakan berbagai macam produk skincare untuk semua jenis kulit, baik untuk pria maupun wanita. Rekomendasi ini disusun berdasarkan popularitas, ulasan pengguna, serta efektivitas produk dalam membantu permasalahan kulit seperti jerawat, kulit kusam, dan penuaan dini. Produk-produk ini dapat digunakan pada pagi atau malam hari sesuai kebutuhan kulit kamu, dan bisa diperoleh dengan mudah melalui platform resmi Sociolla.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container-xxl py-6">
    <div class="container">
        <div class="text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 500px;">
            <p class="text-primary text-uppercase mb-2">Produk</p>
            <h1 class="display-6 mb-4">Produk</h1>
        </div>
        <div class="row g-4">
            <?php $ambil = $koneksi->query("SELECT *FROM produk LEFT JOIN kategori ON produk.idkategori=kategori.idkategori order by idproduk desc limit 3"); ?>
            <?php while ($perproduk = $ambil->fetch_assoc()) { ?>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="team-item text-center rounded overflow-hidden">
                        <img class="img-fluid" src="foto/<?php echo $perproduk['fotoproduk'] ?>" alt="">
                        <div class="team-text">
                            <div class="team-title p-3" style="font-size: 13px;">
                                <h6><?php echo $perproduk["namaproduk"] ?></h6>
                                <b><?= $perproduk['tipe_kulit'] ?></b>
                                <span><?= $perproduk["namakategori"] ?></span>
                                <span>Rp <?php echo number_format($perproduk['hargaproduk']) ?></span>
                            </div>
                            <div class="team-social">
                                <a href="detail.php?id=<?php echo $perproduk['idproduk']; ?>" class="btn btn-primary rounded-pill py-3 px-5 w-100">Detail</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
</div>

<div class="container">
    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.519469156648!2d106.82049517377966!3d-6.19497976068907!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f5561518a139%3A0x2911f3a14f98eea7!2sBundaran%20HI!5e0!3m2!1sid!2sid!4v1747641309110!5m2!1sid!2sid" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
</div>

<?php
include 'footer.php';
?>