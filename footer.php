<div class="container-fluid text-light footer my-6 mb-0 py-5 wow fadeIn" style="background-color:rgb(247, 196, 196);" data-wow-delay="0.1s">
    <div class="container py-5">
        <div class="row g-5 text-dark">
            <div class="col-lg-3 col-md-6">
                <h4 class="text-dark mb-4">Sociolla Skincare</h4>
                <p class="mb-2">Sociolla Skincare adalah pilihan terbaik bagi kamu yang ingin merawat kulit dengan produk berkualitas dari brand ternama. Sociolla menyediakan berbagai macam produk skincare untuk semua jenis kulit, baik untuk pria maupun wanita.</p>
            </div>

            <div class="col-lg-3 col-md-6">
                <h4 class="text-dark mb-4">Tautan</h4>
                <a class="btn btn-link text-dark" href="index.php">Home</a>
                <a class="btn btn-link text-dark" href="produk.php">Produk</a>
                <a class="btn btn-link text-dark" href="daftar.php">Daftar</a>
                <a class="btn btn-link text-dark" href="login.php">Login</a>
            </div>
            <div class="col-lg-6 col-md-6">
                <h4 class="text-dark mb-4">Kontak</h4>
                <p><a class="text-dark" href="https://wa.me/081112530452"><i class="fab fa-whatsapp me-3"></i>081112530452</a></p>
                <p class="mb-2"><i class="fa fa-envelope me-3"></i>sociolla@gmail.com</p>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid copyright text-light py-4 wow fadeIn" data-wow-delay="0.1s" style="background-color:rgb(214, 122, 137);">
    <div class="container">
        <div class="row">
            <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                &copy; Rekomendasi Sociolla Skincare. All Right Reserved.
            </div>
        </div>
    </div>
</div>
<?php
if (isset($_SESSION["pengguna"])) { ?>
    <?php
    $id = $_SESSION["pengguna"]['id'];
    $ambil = $koneksi->query("SELECT *FROM pengguna WHERE id='$id'");
    $pecah = $ambil->fetch_assoc(); ?>
    <a class="whats-app" href="https://wa.me/081112530452" target="_blank">
        <i class="fab fa-whatsapp my-float"></i>
    </a>
<?php } else { ?>
    <a class="whats-app" href="https://wa.me/081112530452" target="_blank">
        <i class="fab fa-whatsapp my-float"></i>
    </a>
<?php } ?>

<script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="home/lib/wow/wow.min.js"></script>
<script src="home/lib/easing/easing.min.js"></script>
<script src="home/lib/waypoints/waypoints.min.js"></script>
<script src="home/lib/counterup/counterup.min.js"></script>
<script src="home/lib/owlcarousel/owl.carousel.min.js"></script>
<script src="home/js/main.js"></script>
<script>
    $(document).ready(function() {
        $('.scroll-button').click(function() {
            var target = $(this).data('scroll-to');
            var position = 0;

            if (target === 'middle') {
                position = $('.container').offset().top;
            } else if (target === 'bottom') {
                position = $(document).height();
            }

            $('html, body').animate({
                scrollTop: position
            }, 1000);
        });
    });
</script>
</body>

</html>