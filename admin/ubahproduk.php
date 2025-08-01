<?php
$ambil = $koneksi->query("SELECT * FROM produk WHERE idproduk='$_GET[id]'");
$pecah = $ambil->fetch_assoc();
?>
<?php
$datakategori = array();
$ambil = $koneksi->query("SELECT * FROM kategori");
while ($tiap = $ambil->fetch_assoc()) {
	$datakategori[] = $tiap;
}
?>
<div class="row">
	<div class="col-md-12 mb-4">
		<div class="card shadow mb-4">
			<div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
				<h6 class="m-0 font-weight-bold text-primary">Ubah Produk</h6>
			</div>
			<div class="card-body">
				<form method="post" enctype="multipart/form-data">

					<div class="form-group">
						<label>Nama Produk</label>
						<input type="text" name="nama" class="form-control" value="<?php echo $pecah['namaproduk']; ?>">
					</div>

					<div class="form-group">
						<label>Nama Kategori</label>
						<select class="form-control" name="idkategori">
							<option value="">Pilih Kategori</option>
							<?php foreach ($datakategori as $key => $value) : ?>

								<option value="<?php echo $value["idkategori"] ?>" <?php if ($pecah["idkategori"] == $value["idkategori"]) {
																						echo "selected";
																					} ?>><?php echo $value["namakategori"] ?></option>

							<?php endforeach ?>
						</select>
					</div>

					<div class="form-group">
						<label>Harga Rp</label>
						<input type="number" name="harga" class="form-control" value="<?php echo $pecah['hargaproduk']; ?>">
					</div>
					<div class="form-group">
						<label>Brand</label>
						<input type="text" name="brand" class="form-control" value="<?php echo $pecah['brand']; ?>">
					</div>
					<div class="form-group">
              <label class="control-label mb-2">Tipe Kulit</label>
              <select name="tipekulit" class="form-control mb-2" required>
                  <option value="Semua" <?php echo ($pecah['tipe_kulit'] == 'Semua') ? 'selected' : ''; ?>>Semua</option>
                  <option value="Normal" <?php echo ($pecah['tipe_kulit'] == 'Normal') ? 'selected' : ''; ?>>Normal</option>
                  <option value="Berjerawat" <?php echo ($pecah['tipe_kulit'] == 'Berjerawat') ? 'selected' : ''; ?>>Berjerawat</option>
                  <option value="Kombinasi" <?php echo ($pecah['tipe_kulit'] == 'Kombinasi') ? 'selected' : ''; ?>>Kombinasi</option>
                  <option value="Berminyak" <?php echo ($pecah['tipe_kulit'] == 'Berminyak') ? 'selected' : ''; ?>>Berminyak</option>
                  <option value="Sensitif" <?php echo ($pecah['tipe_kulit'] == 'Sensitif') ? 'selected' : ''; ?>>Sensitif</option>
                  <option value="Kering" <?php echo ($pecah['tipe_kulit'] == 'Kering') ? 'selected' : ''; ?>>Kering</option>
              </select>
          </div>
					<div class="form-group">

						<img src="../foto/<?php echo $pecah['fotoproduk']; ?>" width="200">

					</div>

					<div class="form-group">
						<label>Ganti Foto</label>
						<input type="file" class="form-control" name="foto">
					</div>

					<div class="form-group">
						<label>Deskripsi</label>
						<textarea name="deskripsi" class="form-control" id="deskripsi" rows="10">
							 <?php echo $pecah['deskripsiproduk']; ?>
						 </textarea>
					</div>
					<div class="form-group">
						<label>Komposisi</label>
						<input name="komposisi" class="form-control" id="komposisi" rows="10" value="<?= $pecah['komposisi'] ?>">
					</div>
					<div class="form-group">
						<label>Manfaat</label>
						<input type="text" name="manfaat" class="form-control" value="<?php echo $pecah['manfaat']; ?>">
					</div>
					<div class="form-group">
						<label>Link</label>
						<input type="text" name="link" class="form-control" value="<?php echo $pecah['link']; ?>">
					</div>
					<button class="btn btn-primary" name="ubah">Ubah</button>
					<script>
						CKEDITOR.replace('deskripsi');
					</script>
				</form>
			</div>
		</div>
	</div>
</div>


<?php
if (isset($_POST['ubah'])) {

	$namafoto = $_FILES['foto']['name'];
	$lokasifoto = $_FILES['foto']['tmp_name'];

	if (!empty($lokasifoto)) {
		move_uploaded_file($lokasifoto, "../foto/$namafoto");

		$koneksi->query("UPDATE produk SET namaproduk='$_POST[nama]',idkategori='$_POST[idkategori]',hargaproduk='$_POST[harga]',brand='$_POST[brand]',komposisi='$_POST[komposisi]',fotoproduk='$namafoto', deskripsiproduk='$_POST[deskripsi]', manfaat='$_POST[manfaat]', link='$_POST[link]', tipe_kulit='$_POST[tipekulit]' WHERE idproduk='$_GET[id]'");
	} else {
		$koneksi->query("UPDATE produk SET namaproduk='$_POST[nama]', idkategori='$_POST[idkategori]',hargaproduk='$_POST[harga]', brand='$_POST[brand]', komposisi='$_POST[komposisi]',deskripsiproduk='$_POST[deskripsi]', manfaat='$_POST[manfaat]', link='$_POST[link]', tipe_kulit='$_POST[tipekulit]' WHERE idproduk='$_GET[id]'");
	}
	echo "<script>alert('Data Produk Berhasil Diubah');</script>";
	echo "<script>location='index.php?halaman=produk';</script>";
}
?>