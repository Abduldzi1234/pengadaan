<?php
require 'config.php';
require 'header.php';

// Search handling
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

// Pagination sederhana
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$perPage = 10;
$offset = ($page - 1) * $perPage;

$params = [];
$where = "";
if ($search !== '') {
    $where = "WHERE nama LIKE ? OR kategori LIKE ? OR merk LIKE ?";
    $like = "%{$search}%";
    $params = [$like, $like, $like];
}

// Count total
$countSql = "SELECT COUNT(*) as total FROM alat_kesehatan $where";
$stmt = $mysqli->prepare($countSql);
if ($where) {
    $stmt->bind_param('sss', ...$params);
}
$stmt->execute();
$res = $stmt->get_result()->fetch_assoc();
$total = $res['total'];
$stmt->close();

$sql = "SELECT * FROM alat_kesehatan $where ORDER BY created_at DESC LIMIT ? OFFSET ?";
if ($where) {
    // prepare with search + two ints
    $stmt = $mysqli->prepare($sql);
    // bind search,search,search,int,int -> use dynamic binding
    $stmt->bind_param('sssii', $params[0], $params[1], $params[2], $perPage, $offset);
} else {
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param('ii', $perPage, $offset);
}
$stmt->execute();
$result = $stmt->get_result();
?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h4>Daftar Alat Kesehatan</h4>
  <form class="d-flex" method="get" action="index.php">
    <input class="form-control me-2" type="search" name="search" placeholder="Cari nama/kategori/merk" value="<?php echo htmlspecialchars($search); ?>">
    <button class="btn btn-outline-light" type="submit">Cari</button>
  </form>
</div>

<?php if (isset($_GET['msg'])): ?>
  <div class="alert alert-success"><?php echo htmlspecialchars($_GET['msg']); ?></div>
<?php endif; ?>

<table class="table table-striped table-bordered align-middle">
  <thead class="table-primary">
    <tr>
      <th>#</th>
      <th>Nama</th>
      <th>Kategori</th>
      <th>Merk</th>
      <th>Jumlah</th>
      <th>Lokasi</th>
      <th>Harga</th>
      <th>Tanggal Masuk</th>
      <th>Aksi</th>
    </tr>
  </thead>
  <tbody>
  <?php $no = $offset + 1; while ($row = $result->fetch_assoc()): ?>
    <tr>
      <td><?php echo $no++; ?></td>
      <td><?php echo htmlspecialchars($row['nama']); ?></td>
      <td><?php echo htmlspecialchars($row['kategori']); ?></td>
      <td><?php echo htmlspecialchars($row['merk']); ?></td>
      <td><?php echo (int)$row['jumlah']; ?></td>
      <td><?php echo htmlspecialchars($row['lokasi']); ?></td>
      <td><?php echo number_format($row['harga'],2,',','.'); ?></td>
      <td><?php echo $row['tanggal_masuk']; ?></td>
      <td style="min-width:170px;">
        <a href="view.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-info">Lihat</a>
        <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
        <a href="delete.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus item ini?')">Hapus</a>
      </td>
    </tr>
  <?php endwhile; ?>
  </tbody>
</table>

<?php
// pagination links
$totalPages = ceil($total / $perPage);
if ($totalPages > 1):
?>
<nav>
  <ul class="pagination">
    <?php for ($p=1;$p<=$totalPages;$p++): ?>
      <li class="page-item <?php echo $p==$page ? 'active' : ''; ?>">
        <a class="page-link" href="?page=<?php echo $p; ?><?php echo $search ? '&search='.urlencode($search) : ''; ?>"><?php echo $p; ?></a>
      </li>
    <?php endfor; ?>
  </ul>
</nav>
<?php endif; ?>

<?php
$stmt->close();
require 'footer.php';
?>