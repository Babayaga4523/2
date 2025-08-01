<?php
session_start();
include 'koneksi.php';

// Handle form submission BEFORE any HTML output
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['wishlist_action'])) {
    $akun = $_SESSION['pengguna'];
    $idUser = $akun['id'];
    $idProduk = intval($_POST['idproduk']); // Sanitize input
    
    if ($_POST['wishlist_action'] == 'add') {
        $stmt = $koneksi->prepare("INSERT INTO wishlist (id, idproduk) VALUES (?, ?)");
        $stmt->bind_param("ii", $idUser, $idProduk);
        $stmt->execute();
    } elseif ($_POST['wishlist_action'] == 'remove') {
        $stmt = $koneksi->prepare("DELETE FROM wishlist WHERE id = ? AND idproduk = ?");
        $stmt->bind_param("ii", $idUser, $idProduk);
        $stmt->execute();
    }
    
    // Redirect after processing
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// Now include header after handling POST requests
include 'header.php';

if (!empty($_POST['keyword'])) {
    $keyword = $_POST['keyword'];
} else {
    $keyword = "";
}

$akun = $_SESSION['pengguna'];
$idUser = $akun['id'];

$wishlistIds = [];
$stmt = $koneksi->prepare("SELECT idproduk FROM wishlist WHERE id = ?");
$stmt->bind_param("i", $idUser);
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    $wishlistIds[] = $row['idproduk'];
}
?>

<div class="container-fluid page-header py-6 wow fadeIn" data-wow-delay="0.1s">
    <div class="container text-center pt-5 pb-3">
        <h1 class="display-4 text-white animated slideInDown mb-3">Wishlist</h1>
        <nav aria-label="breadcrumb animated slideInDown">
            <ol class="breadcrumb justify-content-center mb-0">
                <li class="breadcrumb-item"><a class="text-white" href="#">Home</a></li>
                <li class="breadcrumb-item text-primary active" aria-current="page">Wishlist</li>
            </ol>
        </nav>
    </div>
</div>

<div class="container-xxl py-6">
    <div class="container">
        <div class="row g-4">
            <?php
            $stmt = $koneksi->prepare("SELECT * FROM wishlist LEFT JOIN produk ON wishlist.idproduk = produk.idproduk LEFT JOIN kategori ON produk.idkategori=kategori.idkategori WHERE id = ?");
            $stmt->bind_param("i", $idUser);
            $stmt->execute();
            $result = $stmt->get_result();

            while ($wishlist = $result->fetch_assoc()) : ?>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="team-item text-center rounded overflow-hidden">
                        <img style="height: 400px; object-fit: cover;" class="img-fluid" src="foto/<?= htmlspecialchars($wishlist['fotoproduk']) ?>" alt="<?= htmlspecialchars($wishlist['namaproduk']) ?>">
                        <div class="team-text">
                            <div class="team-title">
                                <h5><?= htmlspecialchars($wishlist["namaproduk"]) ?></h5>
                                <b><?= htmlspecialchars($wishlist['tipe_kulit']) ?></b>
                                <span><?= htmlspecialchars($wishlist['namakategori']) ?></span>
                                <span>Rp <?= number_format($wishlist['hargaproduk']) ?></span>
                            </div>
                            <div class="team-social">
                                <a href="detail.php?id=<?= $wishlist['idproduk'] ?>" class="btn btn-primary rounded-pill py-3 px-5 w-100">
                                    Detail
                                </a>
                                <form method="post" style="display: inline;">
                                    <input type="hidden" name="idproduk" value="<?= $wishlist['idproduk'] ?>">
                                    <button type="submit" name="wishlist_action" value="remove" style="background:none;border:none;cursor:pointer;" title="Remove from wishlist">
                                        <span style="font-size: 24px; color:red;">❤️</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile ?>
        </div>
    </div>
</div>

<?php
include 'footer.php';
?>
