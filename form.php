<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

$id = (int) filter_input(INPUT_GET, 'id');
$item = [
    'code'        => '',
    'name'        => '',
    'category_id' => '',
    'quantity'    => '0',
];
$error = '';

if ($id > 0) {
    $query = $pdo->prepare('SELECT id, code, name, category_id, quantity FROM equipment WHERE id = ?');
    $query->execute([$id]);
    $found = $query->fetch();
    if (!$found) {
        redirectTo('index.php');
    }
    $item = $found;
}

$categories = $pdo->query('SELECT id, name FROM categories ORDER BY name')
    ->fetchAll(PDO::FETCH_KEY_PAIR);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (['code', 'name', 'category_id', 'quantity'] as $field) {
        $item[$field] = trim((string) filter_input(INPUT_POST, $field));
    }

    $values = [$item['code'], $item['name'], $item['category_id'], (int) $item['quantity']];

    if (
        $item['code'] === '' ||
        $item['name'] === '' ||
        !ctype_digit((string) $item['quantity']) ||
        !isset($categories[$item['category_id']])
    ) {
        $error = 'Lengkapkan semua medan dengan betul.';
    } else {
        $sql = $id > 0
            ? 'UPDATE equipment SET code = ?, name = ?, category_id = ?, quantity = ? WHERE id = ?'
            : 'INSERT INTO equipment (code, name, category_id, quantity) VALUES (?, ?, ?, ?)';

        try {
            $stmt = $pdo->prepare($sql);
            $stmt->execute($id > 0 ? [...$values, $id] : $values);
            redirectTo('index.php?status=saved');
        } catch (PDOException $exception) {
            error_log($exception->getMessage());
            $error = (($exception->errorInfo[1] ?? null) === 1062)
                ? 'Kod ini telah digunakan.'
                : 'Rekod tidak dapat disimpan.';
        }
    }
}

$title = $id > 0 ? 'Kemas Kini Peralatan' : 'Tambah Peralatan';
require_once __DIR__ . '/header.php';
?>
<?php if ($error !== ''): ?>
    <p class="alert alert-danger"><?= escape($error) ?></p>
<?php endif; ?>

<form method="post" class="col-md-6">
    <label class="form-label" for="code">Kod</label>
    <input class="form-control mb-2" id="code" name="code" maxlength="20" value="<?= escape($item['code']) ?>">

    <label class="form-label" for="name">Nama</label>
    <input class="form-control mb-2" id="name" name="name" maxlength="100" value="<?= escape($item['name']) ?>">

    <label class="form-label" for="category_id">Kategori</label>
    <select class="form-select mb-2" id="category_id" name="category_id">
        <?php foreach ($categories as $key => $label): ?>
            <option value="<?= (int) $key ?>" <?= (string) $key === (string) $item['category_id'] ? 'selected' : '' ?>>
                <?= escape($label) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label class="form-label" for="quantity">Kuantiti</label>
    <input class="form-control mb-3" id="quantity" name="quantity" type="number" min="0" value="<?= escape($item['quantity']) ?>">

    <button class="btn btn-primary">Simpan</button>
    <a href="index.php" class="btn btn-outline-secondary">Kembali</a>
</form>
<?php require_once __DIR__ . '/footer.php'; ?>