<?php
require_once __DIR__ . '/../inc/db.php';
require_once __DIR__ . '/../inc/helpers.php';
include __DIR__ . '/_header.php';
?>
<h2 class="h4 mb-3">Laporkan Barang</h2>
<form method="post" action="item_save.php" enctype="multipart/form-data" class="row g-3">
  <div class="col-md-6">
    <label class="form-label">Jenis Laporan</label>
    <select class="form-select" name="type" required>
      <option value="found">Ditemukan</option>
      <option value="lost">Hilang</option>
    </select>
  </div>
  <div class="col-md-6">
    <label class="form-label">Kategori</label>
    <select class="form-select" name="category" required>
      <option value="Gawai">Gawai (HP, laptop, charger, dsb.)</option>
      <option value="Earphone">Earphone/Headset</option>
      <option value="Botol/Tupperware">Botol/Tupperware</option>
      <option value="Kartu/ID">Kartu/ID</option>
      <option value="Lainnya">Lainnya</option>
    </select>
  </div>
  <div class="col-md-6">
    <label class="form-label">Judul</label>
    <input type="text" class="form-control" name="title" maxlength="120" required>
  </div>
  <div class="col-md-6">
    <label class="form-label">Lokasi Preset (Gedung E)</label>
    <div class="d-flex gap-2">
      <select class="form-select" id="preset_lantai">
        <option value="">Pilih Lantai</option>
        <option value="Lantai 1">Lantai 1</option>
        <option value="Lantai 2">Lantai 2</option>
        <option value="Lantai 3">Lantai 3</option>
      </select>
      <input type="text" class="form-control" id="preset_ruang" placeholder="Ruang (mis. 204)">
    </div>
  </div>
  <div class="col-md-6">
    <label class="form-label">Lokasi otomatis terisi dari preset (boleh diedit)</label>
    <input type="text" class="form-control" name="location" id="location_input" maxlength="120" required>
  </div>
  <div class="col-12">
    <label class="form-label">Deskripsi</label>
    <textarea class="form-control" name="description" rows="4" maxlength="1000" required></textarea>
  </div>
  <div class="col-md-6">
    <label class="form-label">Nama Pelapor</label>
    <input type="text" class="form-control" name="reporter_name" maxlength="80" required>
  </div>
  <div class="col-md-6">
    <label class="form-label">Kontak (opsional)</label>
    <input type="text" class="form-control" name="reporter_contact" maxlength="120">
  </div>
  <div class="col-md-6">
    <label class="form-label">Foto (jpg/png/webp, maks 3MB)</label>
    <input type="file" class="form-control" name="image">
  </div>
  <div class="col-12">
    <button class="btn btn-success" type="submit">Kirim Laporan</button>
    <a href="index.php" button class="btn btn-danger">Kembali ke Beranda</a>
  </div>
</form>
<script>
const lantai=document.getElementById('preset_lantai');
const ruang=document.getElementById('preset_ruang');
const loc=document.getElementById('location_input');
function syncLoc(){ const parts=[]; if(lantai.value) parts.push(lantai.value); if(ruang.value) parts.push('Ruang '+ruang.value); loc.value = parts.join(', '); }
lantai.addEventListener('change', syncLoc);
ruang.addEventListener('input', syncLoc);
</script>
<?php include __DIR__ . '/_footer.php'; ?>
