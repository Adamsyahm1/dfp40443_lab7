<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirectTo('index.php');
}

$id = (int) filter_input(INPUT_POST, 'id');
if ($id <= 0) {
    redirectTo('index.php');
}

try {
    $query = $pdo->prepare('DELETE FROM equipment WHERE id = ?');
    $query->execute([$id]);
    redirectTo('index.php?status=deleted');
} catch (PDOException $error) {
    error_log($error->getMessage());
    redirectTo('index.php?status=in_use');
}