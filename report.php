<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

// Jadual 1: Laporan mengikut kategori
$rows = $pdo->query(
    'SELECT c.name, COUNT(e.id) AS types, COALESCE(SUM(e.quantity), 0) AS units
     FROM categories c
     LEFT JOIN equipment e ON e.category_id = c.id
     GROUP BY c.id, c.name
     ORDER BY units DESC'
)->fetchAll();

// Jadual 2 (Amali Langkah 5): 5 peralatan paling banyak dipinjam
$topBorrowed = $pdo->query(
    'SELECT e.code, e.name, COALESCE(SUM(li.quantity), 0) AS total_borrowed
     FROM equipment e
     LEFT JOIN loan_items li ON li.equipment_id = e.id
     GROUP BY e.id, e.code, e.name
     ORDER BY total_borrowed DESC, e.name ASC
     LIMIT 5'
)->fetchAll();

$title = 'Laporan Mengikut Kategori';
require_once __DIR__ . '/header.php';
?>
<table class="table table-bordered mb-5">
    <thead>
        <tr>
            <th>Kategori</th>
            <th>Jenis peralatan</th>
            <th>Jumlah unit</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($rows as $row): ?>
            <tr>
                <td><?= escape($row['name']) ?></td>
                <td><?= (int) $row['types'] ?></td>
                <td><?= (int) $row['units'] ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<h2 class="h5 mb-3">5 Peralatan Paling Banyak Dipinjam</h2>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>Kod</th>
            <th>Nama Peralatan</th>
            <th>Jumlah Unit Dipinjam</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($topBorrowed as $item): ?>
            <tr>
                <td><?= escape($item['code']) ?></td>
                <td><?= escape($item['name']) ?></td>
                <td><?= (int) $item['total_borrowed'] ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php require_once __DIR__ . '/footer.php'; ?>