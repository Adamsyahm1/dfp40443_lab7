<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

$keyword = trim((string) filter_input(INPUT_GET, 'q'));
$query = $pdo->prepare(
    'SELECT c.id, c.name, COUNT(e.id) AS total_equipment
     FROM categories c
     LEFT JOIN equipment e ON e.category_id = c.id
     WHERE c.name LIKE ?
     GROUP BY c.id, c.name
     ORDER BY c.name'
);
$query->execute(["%{$keyword}%"]);
$categories = $query->fetchAll();

$messages = [
    'saved'   => 'Kategori telah disimpan.',
    'deleted' => 'Kategori telah dipadam.',
    'in_use'  => 'Tidak boleh dipadam: kategori ini masih mempunyai peralatan.',
];
$status = (string) filter_input(INPUT_GET, 'status');

$title = 'Senarai Kategori';
require_once __DIR__ . '/header.php';
?>
<?php if (isset($messages[$status])): ?>
    <p class="alert alert-info"><?= escape($messages[$status]) ?></p>
<?php endif; ?>

<form class="d-flex gap-2 mb-3" method="get">
    <input name="q" class="form-control" placeholder="Cari kategori" value="<?= escape($keyword) ?>">
    <button class="btn btn-secondary">Cari</button>
    <a href="category_form.php" class="btn btn-primary">Tambah</a>
</form>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>Nama Kategori</th>
            <th>Jumlah Peralatan</th>
            <th>Tindakan</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($categories as $category): ?>
            <tr>
                <td><?= escape($category['name']) ?></td>
                <td><?= (int) $category['total_equipment'] ?></td>
                <td>
                    <form method="post" action="category_delete.php" class="d-inline" onsubmit="return confirm('Padam kategori ini?')">
                        <a href="category_form.php?id=<?= (int) $category['id'] ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                        <button type="submit" name="id" value="<?= (int) $category['id'] ?>" class="btn btn-sm btn-outline-danger">Padam</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php require_once __DIR__ . '/footer.php'; ?>