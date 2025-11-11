<?php
require 'config.php';
require 'header.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if (!$id) {
    header("Location: index.php");
    exit;
}

$errors = [];
// ambil data
$stmt = $mysqli->prepare("SELECT * FROM alat_kesehatan WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
$data = $res->fetch_assoc();
$stmt->close();
if (!$data) {
    echo "<div class='alert alert-danger'>Data tidak ditemukan.</div>";
    require 'footer.php';
    exit;
}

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

    if (empty($errors)) {
        $stmt = $mysqli->prepare("UPDATE alat_kesehatan SET nama=?, kategori=?, merk=?, jumlah=?, lokasi=?, harga=?, tanggal_masuk=?, deskripsi=? WHERE id=?");
        $stmt->bind_param('sssisdssi', $nama, $kategori, $merk, $jumlah, $lokasi, $harga, $tanggal_masuk, $deskripsi, $id);
        if ($stmt->execute()) {
            $stmt->close();
            header("Location: index.php?msg=" . urlencode("Data berhasil diperbarui."));
            exit;
        } else {
            $errors[] = "Gagal memperbarui: " . $mysqli->error;
        }
    }
}
?>

<div class="card mb-4">
  <div class="card-body">
    <h5 class="card-title">Edit Alat</h5>

    <?php if ($errors): ?>
      <div class="alert alert-danger">
        <ul class="mb-0"><?php foreach ($errors as $e): ?><li><?php echo htmlspecialchars($e); ?></li><?php endforeach; ?></ul>
      </div>
    <?php endif; ?>

    <form method="post" action="edit.php?id=<?php echo $id; ?>">
      <div class="mb-3">
        <label class="form-label">Nama</label>
        <input type="text" name="nama" class="form-control" value="<?php echo htmlspecialchars($_POST['nama'] ?? $data['nama']); ?>" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Kategori</label>
        <input type="text" name="kategori" class="form-control" value="<?php echo htmlspecialchars($_POST['kategori'] ?? $data['kategori']); ?>" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Merk</label>
        <input type="text" name="merk" class="form-control" value="<?php echo htmlspecialchars($_POST['merk'] ?? $data['merk']); ?>">
      </div>
      <div class="mb-3">
        <label class="form-label">Jumlah</label>
        <input type="number" name="jumlah" class="form-control" value="<?php echo htmlspecialchars($_POST['jumlah'] ?? $data['jumlah']); ?>" min="0">
      </div>
      <div class="mb-3">
        <label class="form-label">Lokasi</label>
        <input type="text" name="lokasi" class="form-control" value="<?php echo htmlspecialchars($_POST['lokasi'] ?? $data['lokasi']); ?>">
      </div>
      <div class="mb-3">
        <label class="form-label">Harga (Rp)</label>
        <input type="number" step="0.01" name="harga" class="form-control" value="<?php echo htmlspecialchars($_POST['harga'] ?? $data['harga']); ?>">
      </div>
      <div class="mb-3">
        <label class="form-label">Tanggal Masuk</label>
        <input type="date" name="tanggal_masuk" class="form-control" value="<?php echo htmlspecialchars($_POST['tanggal_masuk'] ?? $data['tanggal_masuk']); ?>">
      </div>
      <div class="mb-3">
        <label class="form-label">Deskripsi</label>
        <textarea name="deskripsi" class="form-control"><?php echo htmlspecialchars($_POST['deskripsi'] ?? $data['deskripsi']); ?></textarea>
      </div>

      <button class="btn btn-primary">Perbarui</button>
      <a href="index.php" class="btn btn-secondary">Batal</a>
    </form>
  </div>
</div>

<?php require 'footer.php'; ?>