<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

$id = (int) filter_input(INPUT_GET, 'id');
$category = ['name' => ''];
$error = '';

if ($id > 0) {
    $query = $pdo->prepare('SELECT id, name FROM categories WHERE id = ?');
    $query->execute([$id]);
    $found = $query->fetch();
    if (!$found) {
        redirectTo('categories.php');
    }
    $category = $found;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim((string) filter_input(INPUT_POST, 'name'));
    $category['name'] = $name;

    if ($name === '') {
        $error = 'Masukkan nama kategori.';
    } else {
        $sql = $id > 0
            ? 'UPDATE categories SET name = ? WHERE id = ?'
            : 'INSERT INTO categories (name) VALUES (?)';

        try {
            $stmt = $pdo->prepare($sql);
            $stmt->execute($id > 0 ? [$name, $id] : [$name]);
            redirectTo('categories.php?status=saved');
        } catch (PDOException $exception) {
            error_log($exception->getMessage());
            $error = (($exception->errorInfo[1] ?? null) === 1062)
                ? 'Nama kategori ini telah digunakan.'
                : 'Kategori tidak dapat disimpan.';
        }
    }
}

$title = $id > 0 ? 'Kemas Kini Kategori' : 'Tambah Kategori';
require_once __DIR__ . '/header.php';
?>
<?php if ($error !== ''): ?>
    <p class="alert alert-danger"><?= escape($error) ?></p>
<?php endif; ?>

<form method="post" class="col-md-6">
    <label class="form-label" for="name">Nama Kategori</label>
    <input class="form-control mb-3" id="name" name="name" maxlength="100" value="<?= escape($category['name']) ?>">

    <button class="btn btn-primary">Simpan</button>
    <a href="categories.php" class="btn btn-outline-secondary">Kembali</a>
</form>
<?php require_once __DIR__ . '/footer.php'; ?>