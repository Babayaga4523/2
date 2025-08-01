<?php
session_start();
include 'koneksi.php';
include 'header.php';

// Inisialisasi variabel filter
$keyword = $_POST['keyword'] ?? "";
$jenisFilter = $_POST['jenis'] ?? [];
$hargaMin = $_POST['harga_min'] ?? null;
$hargaMax = $_POST['harga_max'] ?? null;
$useMySkinType = isset($_POST['tipekulit']) && $_POST['tipekulit'] == 'on' ? true : false;

$akun = $_SESSION['pengguna'] ?? null;
$idUser = $akun['id'] ?? 0;

$wishlistIds = [];
$my_tipe_kulit = "";

if ($idUser) {
    // Query wishlist
    $query = "SELECT idproduk FROM wishlist WHERE id = $idUser";
    $result = $koneksi->query($query);
    while ($row = mysqli_fetch_assoc($result)) {
        $wishlistIds[] = $row['idproduk'];
    }

    // Query tipe kulit pengguna
    $query = "SELECT tipekulit FROM pengguna WHERE id = $idUser";
    $result = $koneksi->query($query);
    if ($row = mysqli_fetch_assoc($result)) {
        $my_tipe_kulit = $row['tipekulit'];
    }
}

$type_s = [];
$query = "SELECT * FROM kategori";
$result = $koneksi->query($query);
while ($row = mysqli_fetch_assoc($result)) {
    $type_s[] = $row['namakategori'];
}

// Handle wishlist action
if ($idUser && $_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['wishlist_action'])) {
    $idProduk = $_POST['idproduk'];

    if ($_POST['wishlist_action'] == 'add') {
        $query = "INSERT INTO wishlist (id, idproduk) VALUES ($idUser, $idProduk)";
        $koneksi->query($query);
    } elseif ($_POST['wishlist_action'] == 'remove') {
        $query = "DELETE FROM wishlist WHERE id = $idUser AND idproduk = $idProduk";
        $koneksi->query($query);
    }

    echo "<script>alert('Berhasil di masukkan kedalam wishlist');</script>";
    echo "<script>location ='wishlist.php';</script>";
}

// Membangun query dengan filter
$query = "SELECT * FROM produk LEFT JOIN kategori ON produk.idkategori=kategori.idkategori WHERE 1=1";

// Filter keyword
if (!empty($keyword)) {
    $query .= " AND (namaproduk LIKE '%$keyword%' OR hargaproduk LIKE '%$keyword%' OR namakategori LIKE '%$keyword%')";
}

// Filter jenis produk
if (!empty($jenisFilter)) {
    $jenisList = "'" . implode("','", $jenisFilter) . "'";
    $query .= " AND namakategori IN ($jenisList)";
}

// Filter tipe kulit
if ($useMySkinType && !empty($my_tipe_kulit)) {
    $query .= " AND tipe_kulit LIKE '%$my_tipe_kulit%'";
}

// Filter harga
if (!empty($hargaMin)) {
    $query .= " AND hargaproduk >= $hargaMin";
}
if (!empty($hargaMax)) {
    $query .= " AND hargaproduk <= $hargaMax";
}

$query .= " ORDER BY idproduk DESC";
$ambil = $koneksi->query($query);
?>

    <style>
        .form-check {
            margin-left: 10px;
        }
        .team-item {
            transition: transform 0.3s;
        }
        .team-item:hover {
            transform: translateY(-5px);
        }
        .heart-btn {
            background: none;
            border: none;
            cursor: pointer;
            padding: 0;
            margin-top: 10px;
        }
    </style>
    <div class="container-fluid page-header py-6 wow fadeIn" data-wow-delay="0.1s">
        <div class="container text-center pt-5 pb-3">
            <h1 class="display-4 text-white animated slideInDown mb-3">Produk</h1>
            <nav aria-label="breadcrumb animated slideInDown">
                <ol class="breadcrumb justify-content-center mb-0">
                    <li class="breadcrumb-item"><a class="text-white" href="#">Home</a></li>
                    <li class="breadcrumb-item text-primary active" aria-current="page">Produk</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="container-xxl py-6">
        <div class="container">
            <div class="text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 500px;">
                <p class="text-primary text-uppercase mb-2">Produk</p>
                <h1 class="display-6 mb-4">Produk Kami</h1>
            </div>
            <div class="row mb-5">
                <div class="col-md-12">
                    <form method="post">
                        <div class="row">
                            <div class="col-md-10 my-auto">
                                <div class="form-group">
                                    <div class="input-group">
                                        <input type="text" name="keyword" value="<?= htmlspecialchars($keyword) ?>" placeholder="Masukkan kata pencarian" class="form-control" autocomplete="off">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-2 d-flex gap-2">
                                <div>
                                    <button class="btn btn-outline-secondary" type="button" id="filterButton" data-bs-toggle="modal" data-bs-target="#filterModal" style="white-space: nowrap;">
                                        <i class="fas fa-filter"></i> Filter
                                    </button>
                                </div>
                                <button type="submit" name="cari" value="cari" class="btn btn-primary w-100">
                                    <i class="fas fa-search"></i> Cari
                                </button>
                            </div>
                        </div>

                        <!-- Filter Modal -->
                        <div class="modal fade" id="filterModal" tabindex="-1" aria-labelledby="filterModalLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="filterModalLabel">Filter Pencarian</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="form-group">
                                            <label><strong>Find Your Skincare</strong></label>
                                            <?php foreach($type_s as $item): ?>
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="jenis[]" value="<?= htmlspecialchars($item) ?>" id="<?= htmlspecialchars($item) ?>Check" 
                                                    <?= in_array($item, $jenisFilter) ? 'checked' : '' ?>>
                                                <label class="form-check-label" for="<?= htmlspecialchars($item) ?>Check">
                                                    <?= htmlspecialchars($item) ?>
                                                </label>
                                            </div>
                                            <?php endforeach ?>
                                        </div>
                                        <?php if($idUser): ?>
                                        <div class="form-group mt-2">
                                            <label><strong>Tipe Kulit</strong></label>
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="tipekulit" id="tipekulit" 
                                                    <?= $useMySkinType ? 'checked' : '' ?>>
                                                <label class="form-check-label" for="tipekulit">
                                                    Gunakan Tipe Kulit Saya (<?= htmlspecialchars($my_tipe_kulit) ?>)
                                                </label>
                                            </div>
                                        </div>
                                        <?php endif ?>

                                        <div class="form-group mt-2">
                                            <label><strong>Range Harga</strong></label>
                                            <div class="row">
                                                <div class="col-md-6" style="padding-right: 5px;">
                                                    <input type="number" name="harga_min" class="form-control" placeholder="Harga Minimum" 
                                                        value="<?= !empty($hargaMin) ? htmlspecialchars($hargaMin) : '' ?>">
                                                </div>
                                                <div class="col-md-6" style="padding-left: 5px;">
                                                    <input type="number" name="harga_max" class="form-control" placeholder="Harga Maksimum" 
                                                        value="<?= !empty($hargaMax) ? htmlspecialchars($hargaMax) : '' ?>">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                        <button type="submit" name="filter" class="btn btn-primary">Search</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            
            <?php if ($ambil->num_rows == 0): ?>
                <div class="alert alert-info text-center">
                    Tidak ada produk yang ditemukan dengan filter yang dipilih.
                </div>
            <?php endif ?>
            
            <div class="row g-4">
                <?php
                while ($produk = $ambil->fetch_assoc()) : ?>
                    <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                        <div class="team-item text-center rounded overflow-hidden">
                            <img style="height: 400px; object-fit: cover;" class="img-fluid" src="foto/<?= $produk['fotoproduk'] ?>" alt="">
                            <div class="team-text">
                                <div class="team-title p-3" style="font-size: 13px;">
                                    <h6><?= $produk["namaproduk"] ?></h6>
                                    <b><?= $produk['tipe_kulit'] ?></b>
                                    <span><?= $produk['namakategori'] ?></span>
                                    <span>Rp <?= number_format($produk['hargaproduk']) ?></span>
                                </div>
                                <div class="team-social">
                                    <a href="detail.php?id=<?= $produk['idproduk'] ?>" class="btn btn-primary rounded-pill py-3 px-5 w-100">
                                        Detail
                                    </a>
                                    <?php if ($idUser) : ?>
                                        <form method="post">
                                            <input type="hidden" name="idproduk" value="<?= $produk['idproduk'] ?>">
                                            <?php if (in_array($produk['idproduk'], $wishlistIds)) : ?>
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
                <?php endwhile ?>
            </div>
        </div>
    </div>

<?php
include 'footer.php';
?>