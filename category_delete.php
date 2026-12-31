<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirectTo('categories.php');
}

$id = (int) filter_input(INPUT_POST, 'id');
if ($id <= 0) {
    redirectTo('categories.php');
}

// Semak sama ada kategori masih mempunyai peralatan sebelum padam
$check = $pdo->prepare('SELECT COUNT(*) FROM equipment WHERE category_id = ?');
$check->execute([$id]);
if ((int) $check->fetchColumn() > 0) {
    redirectTo('categories.php?status=in_use');
}

try {
    $stmt = $pdo->prepare('DELETE FROM categories WHERE id = ?');
    $stmt->execute([$id]);
    redirectTo('categories.php?status=deleted');
} catch (PDOException $error) {
    error_log($error->getMessage());
    redirectTo('categories.php?status=in_use');
}