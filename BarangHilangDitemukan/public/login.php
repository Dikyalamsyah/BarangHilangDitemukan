<?php
require_once __DIR__ . '/../inc/auth.php';
require_once __DIR__ . '/../inc/helpers.php';
include __DIR__ . '/_header.php';

if(!empty($_SESSION['admin_id'])){ header('Location: admin.php'); exit; }

$error = null;
if($_SERVER['REQUEST_METHOD']==='POST'){
  $u=trim($_POST['username']??''); $p=trim($_POST['password']??'');
  if(login($u,$p)){ header('Location: admin.php'); exit; } else { $error='Login gagal. Periksa kembali kredensial Anda.'; }
}
?>
<div class="row justify-content-center">
  <div class="col-md-5">
    <h2 class="h4 mb-3">Login Admin</h2>
    <p class="text-muted small">Akses ini hanya untuk admin. Semua aktivitas diawasi.</p>
    <?php if($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
    <form method="post">
      <div class="mb-3"><label class="form-label">Username</label><input class="form-control" name="username" required></div>
      <div class="mb-3"><label class="form-label">Password</label><input type="password" class="form-control" name="password" required></div>
      <button class="btn btn-primary" type="submit">Masuk</button>
      <a href="index.php" button class="btn btn-danger">Kembali ke Beranda</a>
    </form>
  </div>
</div>
<?php include __DIR__ . '/_footer.php'; ?>
