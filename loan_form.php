<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/loan_service.php';

$error = '';
$borrower = trim((string) filter_input(INPUT_POST, 'borrower'));
$entered = filter_input(INPUT_POST, 'items', FILTER_DEFAULT, FILTER_REQUIRE_ARRAY) ?: [];

// Abaikan medan kosong, kemudian sahkan kuantiti
$filtered = array_filter($entered, fn($value) => $value !== '');
$validated = filter_var($filtered, FILTER_VALIDATE_INT, [
    'flags'   => FILTER_REQUIRE_ARRAY,
    'options' => ['min_range' => 1, 'max_range' => 100],
]);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($borrower === '' || mb_strlen($borrower) > 100 || $filtered === []) {
        $error = 'Isi nama peminjam dan sekurang-kurangnya satu kuantiti.';
    } elseif (!is_array($validated) || in_array(false, $validated, true)) {
        $error = 'Kuantiti mesti nombor bulat dari 1 hingga 100.';
    } else {
        try {
            /** @var array<int, int> $items */
            $items = $validated;
            createLoan($pdo, $borrower, $items);
            redirectTo('loans.php');
        } catch (DomainException $exception) {
            $error = $exception->getMessage() . ' Seluruh pinjaman dibatalkan.';
        }
    }
}

$equipment = $pdo->query('SELECT id, name, quantity FROM equipment ORDER BY name')->fetchAll(PDO::FETCH_ASSOC);

$title = 'Pinjam Peralatan';
require __DIR__ . '/header.php';
?>

<?php if ($error !== ''): ?>
    <p class="alert alert-danger"><?= escape($error) ?></p>
<?php endif; ?>

<form method="post" class="col-md-8">
    <label for="borrower" class="form-label">Nama peminjam</label>
    <input id="borrower" name="borrower" class="form-control mb-3" maxlength="100"
           value="<?= escape($borrower) ?>">

    <table class="table">
        <tr>
            <th>Peralatan</th>
            <th>Baki</th>
            <th>Kuantiti pinjam</th>
        </tr>
        <?php foreach ($equipment as $item): ?>
            <tr>
                <td><?= escape((string) $item['name']) ?></td>
                <td><?= (int) $item['quantity'] ?></td>
                <td>
                    <input type="number" min="1" max="100"
                           name="items[<?= (int) $item['id'] ?>]"
                           class="form-control"
                           aria-label="<?= escape((string) $item['name']) ?>"
                           value="<?= escape((string) ($entered[$item['id']] ?? '')) ?>">
                </td>
            </tr>
        <?php endforeach; ?>
    </table>

    <button class="btn btn-primary">Sahkan Pinjaman</button>
</form>

<?php require __DIR__ . '/footer.php'; ?>