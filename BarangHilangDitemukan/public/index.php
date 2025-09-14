<?php
require_once __DIR__ . '/../inc/db.php';
require_once __DIR__ . '/../inc/helpers.php';
include __DIR__ . '/_header.php';

$keyword = isset($_GET['q']) ? trim($_GET['q']) : '';
$category = isset($_GET['cat']) ? trim($_GET['cat']) : '';
$status = 'published';

$sql = "SELECT id, type, title, category, location, image_path, status, created_at FROM items WHERE status = ?";
$params = [$status];
$types = "s";
if($keyword !== ''){ $sql .= " AND (title LIKE CONCAT('%',?,'%') OR location LIKE CONCAT('%',?,'%') OR category LIKE CONCAT('%',?,'%'))"; $params[]=$keyword;$params[]=$keyword;$params[]=$keyword; $types.="sss"; }
if($category !== ''){ $sql .= " AND category = ?"; $params[]=$category; $types.="s"; }
$sql .= " ORDER BY id DESC LIMIT 50";
$stmt = $mysqli->prepare($sql);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$res = $stmt->get_result();
?>
<div class="row mb-3">
  <div class="col-12 col-md-8">
    <h1 class="h4">Barang Hilang & Ditemukan - Gedung E FISIP UI</h1>
    <p class="text-muted mb-0">Telusuri daftar barang terbaru. Hanya item berstatus <em>ditayangkan</em> oleh <em>admin</em> yang terlihat publik.</p>
  </div>
  <div class="col-12 col-md-4">
    <form class="d-flex" method="get">
      <input name="q" class="form-control me-2" type="search" placeholder="Cari judul/lokasi/kategori" value="<?= e($keyword) ?>">
      <button class="btn btn-outline-primary" type="submit">Cari</button>
    </form>
  </div>
</div>
<div class="mb-3">
  <a href="index.php" class="btn btn-sm btn-outline-secondary">Semua</a>
  <a href="index.php?cat=Gawai" class="btn btn-sm btn-outline-secondary">Gawai</a>
  <a href="index.php?cat=Earphone" class="btn btn-sm btn-outline-secondary">Earphone</a>
  <a href="index.php?cat=Botol/Tupperware" class="btn btn-sm btn-outline-secondary">Botol/Tupperware</a>
  <a href="index.php?cat=Kartu/ID" class="btn btn-sm btn-outline-secondary">Kartu/ID</a>
</div>
<div class="row g-3">
<?php while($row=$res->fetch_assoc()): ?>
  <div class="col-12 col-md-4">
    <div class="card h-100">
      <?php if(!empty($row['image_path']) && is_file(UPLOAD_DIR.$row['image_path'])): ?><img class="card-img-top" src="<?= e(uploads_url($row['image_path'])) ?>" alt="Foto"><?php endif; ?>
      <div class="card-body">
        <span class="badge <?= $row['type']=='found' ? 'text-bg-success' : 'text-bg-warning' ?>"><?= $row['type']=='found'?'Ditemukan':'Hilang' ?></span>
        <h5 class="card-title mt-2"><?= e($row['title']) ?></h5>
        <p class="card-text small mb-1"><strong>Kategori:</strong> <?= e($row['category']) ?> | <strong>Lokasi:</strong> <?= e($row['location']) ?></p>
        <a class="btn btn-sm btn-primary" href="item_view.php?id=<?= (int)$row['id'] ?>">Lihat</a>
      </div>
      <div class="card-footer text-muted small">Diposting: <?= e($row['created_at']) ?></div>
    </div>
  </div>
<?php endwhile; ?>
</div>
<?php include __DIR__ . '/_footer.php'; ?>
