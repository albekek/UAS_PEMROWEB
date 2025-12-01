<?php
require_once __DIR__ . '/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: list_barang.php');
    exit;
}

$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
$qty = isset($_POST['qty']) ? (int) $_POST['qty'] : 1; // default 1

if ($id <= 0 || $qty < 1) {
    header('Location: list_barang.php?status=error&msg=Jumlah+tidak+valid');
    exit;
}

try {
    // Atomic update: kurangi qty hanya jika qty >= :n
    $stmt = $pdo->prepare("UPDATE items SET qty = qty - :n WHERE id = :id AND qty >= :n");
    $stmt->bindValue(':n', $qty, PDO::PARAM_INT);
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();

    if ($stmt->rowCount() === 0) {
        // gagal: stok kurang atau id salah
        header("Location: list_barang.php?status=error&msg=Stok+tidak+cukup+atau+ID+tidak+ditemukan");
        exit;
    }

    // Berhasil — redirect ke list_barang menampilkan HANYA item ini
    header("Location: list_barang.php?show_id={$id}&status=success&msg=" . urlencode("Stok dikurangi {$qty}"));
    exit;

} catch (PDOException $e) {
    header('Location: list_barang.php?status=error&msg=server');
    exit;
}
