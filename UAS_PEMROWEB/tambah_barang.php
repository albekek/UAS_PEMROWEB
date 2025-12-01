<?php
require_once __DIR__ . '/koneksi.php';

$cats = $pdo->query("SELECT * FROM categories ORDER BY category_name ASC")->fetchAll();
?>

<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Tambah Barang</title>
  <link rel="stylesheet" href="tambah_barang.css">
</head>

<body>

  <nav class="navbar" style="background:#111;color:#fff;padding:10px;">
    <div style="max-width:900px;margin:0 auto;display:flex;justify-content:space-between">
      <div class="logo">MyStore</div>
      <div><a href="home.php" style="color:#fff;text-decoration:none">Home</a> | <a href="list_barang.php" style="color:#fff;text-decoration:none">List Barang</a></div>
    </div>
  </nav>

  <div class="container">
    <form class="form-box" action="tambah_proses.php" method="POST" enctype="multipart/form-data" id="addForm">
      <h2>Tambah Barang</h2>

      <!-- pesan sukses / error -->
      <?php if (isset($_GET['success'])): ?>
        <div style="background:#ecfdf5;color:#064e3b;padding:8px;border-radius:6px;margin-bottom:10px">Barang berhasil ditambahkan.</div>
      <?php elseif (isset($_GET['error'])): ?>
        <div style="background:#fff4f4;color:#7f1d1d;padding:8px;border-radius:6px;margin-bottom:10px"><?= htmlspecialchars($_GET['error']) ?></div>
      <?php endif; ?>

      <input type="text" name="name" class="input" placeholder="Nama Barang" required>

      <input type="number" name="price" class="input" placeholder="Harga (angka saja)" min="0" step="1" required>

      <!-- Tambahan kategori -->
      <select name="category_id" class="input" required>
        <option value="">-- Pilih Kategori --</option>
        <?php foreach ($cats as $c): ?>
          <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['category_name']) ?></option>
        <?php endforeach; ?>
      </select>

      <div class="counter">
        <button type="button" class="btn-counter" id="decBtn">-</button>
        <input type="number" name="qty" id="qtyInput" value="1" min="0" style="width:80px;padding:8px;border-radius:6px;border:1px solid #ddd" required>
        <button type="button" class="btn-counter" id="incBtn">+</button>
      </div>

      <input type="file" name="image" class="file-input" accept="image/*">

      <button class="submit-btn" type="submit">Tambah Barang</button>
    </form>
  </div>

  <script>
    (function() {
      const dec = document.getElementById('decBtn');
      const inc = document.getElementById('incBtn');
      const qty = document.getElementById('qtyInput');

      dec.addEventListener('click', () => {
        const v = parseInt(qty.value || 0, 10);
        if (v > 0) qty.value = v - 1;
      });
      inc.addEventListener('click', () => {
        const v = parseInt(qty.value || 0, 10);
        qty.value = v + 1;
      });

      document.getElementById('addForm').addEventListener('submit', function(e) {
        const f = this.querySelector('input[type="file"]');
        if (f.files.length > 0) {
          const file = f.files[0];
          if (file.size > 5 * 1024 * 1024) {
            e.preventDefault();
            alert('Gambar maksimal 5MB.');
          }
        }
      });
    })();
  </script>
</body>

</html>