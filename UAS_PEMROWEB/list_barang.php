<?php
require_once __DIR__ . '/koneksi.php';

$searchQuery = trim((string)($_GET['search_query'] ?? ''));
$showId = isset($_GET['show_id']) ? (int)$_GET['show_id'] : 0;
$items = [];
$errorMsg = '';
$message = '';

// pesan redirect
if (!empty($_GET['status']) && !empty($_GET['msg'])) {
    if ($_GET['status'] === 'success') $message = htmlspecialchars($_GET['msg']);
    else $errorMsg = htmlspecialchars($_GET['msg']);
}

try {
    if ($showId > 0) {
        // tampilkan hanya 1 item sesuai show_id
        $sql = "SELECT i.id, i.name, i.price, i.qty, i.image_path, c.category_name
                FROM items i
                LEFT JOIN categories c ON c.id = i.category_id
                WHERE i.id = :id
                LIMIT 1";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':id', $showId, PDO::PARAM_INT);
        $stmt->execute();
        $row = $stmt->fetch();
        if ($row) {
            $items[] = $row; // jadikan array agar loop HTML tetap sama
        } else {
            $message = "Item tidak ditemukan (ID: {$showId})";
        }
    } else {
        // sebelumnya: pencarian atau tampilkan semua
        if ($searchQuery !== '') {
            $sql = "SELECT i.id, i.name, i.price, i.qty, i.image_path, c.category_name
                    FROM items i
                    LEFT JOIN categories c ON c.id = i.category_id
                    WHERE i.name LIKE :q OR c.category_name LIKE :q
                    ORDER BY i.name ASC
                    LIMIT 200";
            $stmt = $pdo->prepare($sql);
            $like = '%' . $searchQuery . '%';
            $stmt->bindValue(':q', $like, PDO::PARAM_STR);
            $stmt->execute();
            $items = $stmt->fetchAll();
            if (empty($items)) {
                $message = "Tidak ditemukan hasil untuk: " . htmlspecialchars($searchQuery);
            }
        } else {
            $sql = "SELECT i.id, i.name, i.price, i.qty, i.image_path, c.category_name
                    FROM items i
                    LEFT JOIN categories c ON c.id = i.category_id
                    ORDER BY i.name ASC";
            $stmt = $pdo->query($sql);
            $items = $stmt->fetchAll();
        }
    }
} catch (PDOException $e) {
    $items = [];
    $errorMsg = 'Gagal mengambil data barang: ' . htmlspecialchars($e->getMessage());
}
?>

<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Daftar Barang</title>
    <link rel="stylesheet" href="list_barang.css">
</head>

<body>
    <nav style="background:#111;color:#fff;padding:10px;">
        <div style="max-width:900px;margin:0 auto;display:flex;justify-content:space-between">
            <div>MyStore</div>
            <div>
                <a href="home.php" style="color:#fff;text-decoration:none">Home</a> |
                <a href="tambah_barang.php" style="color:#fff;text-decoration:none">Tambah Barang</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <h2>Daftar Barang</h2>

        <!-- Form Pencarian -->
        <form action="list_barang.php" method="GET" style="margin-bottom:15px;">
            <input type="text" name="search_query" placeholder="Cari nama / kategori..."
                value="<?= htmlspecialchars($searchQuery) ?>" style="padding:6px;width:200px;border-radius:5px;border:1px solid #aaa;">
            <button type="submit" style="padding:6px 12px;border:none;background:#111;color:white;border-radius:5px;cursor:pointer;">
                Cari
            </button>
        </form>

        <!-- Pesan -->
        <?php if ($message): ?>
            <div class="msg success"><?= $message ?></div>
        <?php endif; ?>

        <?php if ($errorMsg): ?>
            <div class="msg error"><?= $errorMsg ?></div>
        <?php endif; ?>

        <?php if (empty($items)): ?>
            <p>Tidak ada barang ditemukan.</p>
        <?php else: ?>

            <?php foreach ($items as $it): ?>
                <div class="barang">
                    <!-- gambar -->
                    <img src="<?= $it['image_path'] ? htmlspecialchars($it['image_path']) : 'https://via.placeholder.com/60?text=IMG' ?>"
                        width="60" height="60" style="border-radius:6px;object-fit:cover;">

                    <div class="info">
                        <p class="nama"><b><?= htmlspecialchars($it['name']) ?></b></p>
                        <p class="kategori">Kategori:
                            <b><?= htmlspecialchars($it['category_name'] ?? 'Belum dikategorikan') ?></b>
                        </p>
                        <p class="harga">
                            Rp <?= number_format((float)$it['price'], 0, ',', '.') ?> —
                            <span class="stok">Stok: <?= (int)$it['qty'] ?></span>
                        </p>

                        <?php if ((int)$it['qty'] === 0): ?>
                            <p style="color:red;font-weight:bold;">STOK HABIS</p>
                        <?php endif; ?>
                    </div>

                    <!-- Kurangi stok -->
                    <form action="kurang_stok.php" method="POST" style="margin-right:10px;">
                        <input type="hidden" name="id" value="<?= (int)$it['id'] ?>">
                        <input type="number" name="qty" min="1" max="<?= (int)$it['qty'] ?>" placeholder="Jumlah"
                            style="width:60px;padding:4px;border-radius:4px;border:1px solid #aaa;"
                            <?= ($it['qty'] == 0 ? 'disabled' : '') ?>>

                        <button type="submit"
                            style="padding:6px 10px;background:#007bff;color:white;border:none;border-radius:5px;cursor:pointer;"
                            <?= ($it['qty'] == 0 ? 'disabled' : '') ?>>
                            Kurangi
                        </button>
                    </form>

                    <!-- Tombol hapus -->
                    <form action="delete_item.php" method="POST"
                        onsubmit="return confirm('Hapus barang <?= htmlspecialchars($it['name']) ?> ?');">
                        <input type="hidden" name="id" value="<?= (int)$it['id'] ?>">
                        <button type="submit" style="padding:6px;background:red;color:white;border:none;border-radius:5px;cursor:pointer;">
                            Hapus
                        </button>
                    </form>
                </div>
            <?php endforeach; ?>

        <?php endif; ?>
    </div>

</body>

</html>