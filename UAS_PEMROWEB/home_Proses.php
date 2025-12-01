<?php

session_start();


if (!isset($_SESSION['first_name'])) {

    header('Location: login_Proses.php');

}

require_once __DIR__ . '/koneksi.php';

$searchQuery = '';
$searchResults = [];
$searchPerformed = false;
$errorMessage = null;

if (isset($_GET['search'])) {
    $searchPerformed = true;

    $searchQuery = trim((string)($_GET['search_query'] ?? ''));

    if ($searchQuery === '') {
        $errorMessage = 'Masukkan nama barang yang ingin dicari.';
    } else {
        try {

            $sql = "SELECT id, code, name, price, qty FROM items
                    WHERE name LIKE :q OR code LIKE :q
                    ORDER BY name ASC
                    LIMIT 100";
            $stmt = $pdo->prepare($sql);
            $like = '%' . $searchQuery . '%';
            $stmt->bindValue(':q', $like, PDO::PARAM_STR);
            $stmt->execute();
            $searchResults = $stmt->fetchAll();
        } catch (PDOException $e) {
            $errorMessage = 'Terjadi kesalahan saat mencari barang.';
     
        }
    }
}

// render template (include)
require __DIR__ . '/home.php';
