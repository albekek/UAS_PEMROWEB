<?php
require_once __DIR__ . '/koneksi.php';

// pastikan POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: tambah_barang.php?error=Request+tidak+valid');
    exit;
}

$name  = trim($_POST['name'] ?? '');
$price = isset($_POST['price']) ? (float)$_POST['price'] : 0;
$qty   = isset($_POST['qty']) ? (int)$_POST['qty'] : 0;
$category_id = isset($_POST['category_id']) && $_POST['category_id'] !== '' ? (int)$_POST['category_id'] : null;

if ($name === '' || $price < 0 || $qty < 0) {
    header('Location: tambah_barang.php?error=Input+tidak+valid');
    exit;
}

// handle file upload (opsional)
$imagePath = null;
if (!empty($_FILES['image']['name']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
    $img = $_FILES['image'];
    if ($img['error'] !== UPLOAD_ERR_OK) {
        header('Location: tambah_barang.php?error=Upload+error');
        exit;
    }

    $allowedExt = ['jpg','jpeg','png','webp','gif'];
    $ext = strtolower(pathinfo($img['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowedExt)) {
        header('Location: tambah_barang.php?error=Format+gambar+tidak+didukung');
        exit;
    }

    if ($img['size'] > 5 * 1024 * 1024) {
        header('Location: tambah_barang.php?error=Ukuran+gambar+maksimal+5MB');
        exit;
    }

    $uploadDir = __DIR__ . '/uploads';
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

    $filename = 'item_' . time() . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
    $target = $uploadDir . '/' . $filename;

    if (!move_uploaded_file($img['tmp_name'], $target)) {
        header('Location: tambah_barang.php?error=Gagal+mengunggah+file');
        exit;
    }

    $imagePath = 'uploads/' . $filename;
}

// insert ke DB
try {
    $sql = "INSERT INTO items (name, price, qty, image_path, category_id) 
            VALUES (:name, :price, :qty, :image_path, :category_id)";
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':name', $name, PDO::PARAM_STR);
    $stmt->bindValue(':price', $price);
    $stmt->bindValue(':qty', $qty, PDO::PARAM_INT);
    $stmt->bindValue(':image_path', $imagePath, PDO::PARAM_STR);
    $stmt->bindValue(':category_id', $category_id, $category_id === null ? PDO::PARAM_NULL : PDO::PARAM_INT);
    $stmt->execute();

    header('Location: tambah_barang.php?success=1');
    exit;
} catch (PDOException $e) {
    // hapus file jika sudah terupload
    if (!empty($target) && file_exists($target)) @unlink($target);
    header('Location: tambah_barang.php?error=server');
    exit;
}
