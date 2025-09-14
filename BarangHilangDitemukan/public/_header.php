<?php if(session_status()===PHP_SESSION_NONE){ session_start(); } ?>
<?php require_once __DIR__ . '/../inc/config.php'; ?>
<?php require_once __DIR__ . '/../inc/helpers.php'; ?>   <!-- TAMBAHKAN BARIS INI -->

<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e(APP_NAME) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="../assets/css/styles.css" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">  <!-- sticky body -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
  <div class="container">
    <a class="navbar-brand" href="index.php">Gedung E FISIP UI</a>
    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbars"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="navbars">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="index.php">Beranda</a></li>
        <li class="nav-item"><a class="nav-link" href="item_new.php">Laporkan Barang</a></li>
        <li class="nav-item"><a class="nav-link" href="login.php">Admin</a></li>
        <li class="nav-item"><a class="nav-link" href="privacy.php">Ketentuan</a></li>  <!-- menu baru -->
      </ul>
    </div>
  </div>
</nav>
<main class="container flex-grow-1 pb-5" style="padding-top:60px;"> <!-- ada jarak bawah -->
<?php if(!empty($_SESSION['flash']['success'])): ?><div class="alert alert-success"><?= e($_SESSION['flash']['success']); unset($_SESSION['flash']['success']); ?></div><?php endif; ?>
<?php if(!empty($_SESSION['flash']['error'])): ?><div class="alert alert-danger"><?= e($_SESSION['flash']['error']); unset($_SESSION['flash']['error']); ?></div><?php endif; ?>
