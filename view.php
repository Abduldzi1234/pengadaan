<?php
require 'config.php';
require 'header.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if (!$id) {
    header("Location: index.php");
    exit;
}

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
?>

<div class="card">
  <div class="card-body">
    <h4 class="card-title"><?php echo htmlspecialchars($data['nama']); ?></h4>
    <p class="text-muted">Kategori: <?php echo htmlspecialchars($data['kategori']); ?> | Merk: <?php echo htmlspecialchars($data['merk']); ?></p>
    <table class="table table-borderless">
      <tr><th style="width:180px">Jumlah</th><td><?php echo (int)$data['jumlah']; ?></td></tr>
      <tr><th>Lokasi</th><td><?php echo htmlspecialchars($data['lokasi']); ?></td></tr>
      <tr><th>Harga</th><td>Rp <?php echo number_format($data['harga'],2,',','.'); ?></td></tr>
      <tr><th>Tanggal Masuk</th><td><?php echo $data['tanggal_masuk']; ?></td></tr>
      <tr><th>Deskripsi</th><td><?php echo nl2br(htmlspecialchars($data['deskripsi'])); ?></td></tr>
      <tr><th>Dibuat</th><td><?php echo $data['created_at']; ?></td></tr>
    </table>

    <a href="edit.php?id=<?php echo $data['id']; ?>" class="btn btn-warning">Edit</a>
    <a href="delete.php?id=<?php echo $data['id']; ?>" class="btn btn-danger" onclick="return confirm('Hapus item ini?')">Hapus</a>
    <a href="index.php" class="btn btn-secondary">Kembali</a>
  </div>
</div>

<?php require 'footer.php'; ?>