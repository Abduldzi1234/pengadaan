<?php
require 'config.php';
require 'header.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $kategori = trim($_POST['kategori'] ?? '');
    $merk = trim($_POST['merk'] ?? '');
    $jumlah = intval($_POST['jumlah'] ?? 0);
    $lokasi = trim($_POST['lokasi'] ?? '');
    $harga = floatval($_POST['harga'] ?? 0);
    $tanggal_masuk = $_POST['tanggal_masuk'] ?? null;
    $deskripsi = trim($_POST['deskripsi'] ?? '');

    if ($nama === '') $errors[] = "Nama alat wajib diisi.";
    if ($kategori === '') $errors[] = "Kategori wajib diisi.";
    if ($jumlah < 0) $errors[] = "Jumlah tidak boleh negatif.";

    if (empty($errors)) {
        $stmt = $mysqli->prepare("INSERT INTO alat_kesehatan (nama,kategori,merk,jumlah,lokasi,harga,tanggal_masuk,deskripsi) VALUES (?,?,?,?,?,?,?,?)");
        $stmt->bind_param('sssisdss', $nama, $kategori, $merk, $jumlah, $lokasi, $harga, $tanggal_masuk, $deskripsi);
        if ($stmt->execute()) {
            $id = $stmt->insert_id;
            $stmt->close();
            header("Location: index.php?msg=" . urlencode("Data berhasil ditambahkan."));
            exit;
        } else {
            $errors[] = "Gagal menyimpan: " . $mysqli->error;
        }
    }
}
?>

<div class="card mb-4">
  <div class="card-body">
    <h5 class="card-title">Tambah Alat Kesehatan</h5>

    <?php if ($errors): ?>
      <div class="alert alert-danger">
        <ul class="mb-0">
          <?php foreach ($errors as $e): ?><li><?php echo htmlspecialchars($e); ?></li><?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form method="post" action="create.php">
      <div class="mb-3">
        <label class="form-label">Nama</label>
        <input type="text" name="nama" class="form-control" value="<?php echo htmlspecialchars($_POST['nama'] ?? ''); ?>" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Kategori</label>
        <input type="text" name="kategori" class="form-control" value="<?php echo htmlspecialchars($_POST['kategori'] ?? ''); ?>" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Merk</label>
        <input type="text" name="merk" class="form-control" value="<?php echo htmlspecialchars($_POST['merk'] ?? ''); ?>">
      </div>
      <div class="mb-3">
        <label class="form-label">Jumlah</label>
        <input type="number" name="jumlah" class="form-control" value="<?php echo htmlspecialchars($_POST['jumlah'] ?? 0); ?>" min="0">
      </div>
      <div class="mb-3">
        <label class="form-label">Lokasi</label>
        <input type="text" name="lokasi" class="form-control" value="<?php echo htmlspecialchars($_POST['lokasi'] ?? ''); ?>">
      </div>
      <div class="mb-3">
        <label class="form-label">Harga (Rp)</label>
        <input type="number" step="0.01" name="harga" class="form-control" value="<?php echo htmlspecialchars($_POST['harga'] ?? 0); ?>">
      </div>
      <div class="mb-3">
        <label class="form-label">Tanggal Masuk</label>
        <input type="date" name="tanggal_masuk" class="form-control" value="<?php echo htmlspecialchars($_POST['tanggal_masuk'] ?? ''); ?>">
      </div>
      <div class="mb-3">
        <label class="form-label">Deskripsi</label>
        <textarea name="deskripsi" class="form-control"><?php echo htmlspecialchars($_POST['deskripsi'] ?? ''); ?></textarea>
      </div>

      <button class="btn btn-primary">Simpan</button>
      <a href="index.php" class="btn btn-secondary">Batal</a>
    </form>
  </div>
</div>

<?php require 'footer.php'; ?>