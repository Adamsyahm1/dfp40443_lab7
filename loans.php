<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/loan_service.php';

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'return') {
    $loanId = filter_input(INPUT_POST, 'loan_id', FILTER_VALIDATE_INT);
    if (!$loanId || $loanId < 1) {
        $error = 'ID pinjaman tidak sah.';
    } else {
        try {
            returnLoan($pdo, $loanId);
            $message = 'Pinjaman #' . $loanId . ' berjaya dipulangkan dan stok telah dikemas kini.';
        } catch (DomainException $exception) {
            $error = $exception->getMessage();
        }
    }
}

$loans = $pdo->query(
    "SELECT l.id, l.borrower_name, l.loan_date, l.returned_at,
            GROUP_CONCAT(CONCAT(e.name, ' x', li.quantity) SEPARATOR ', ') AS items
     FROM loans l
     LEFT JOIN loan_items li ON li.loan_id = l.id
     LEFT JOIN equipment e ON e.id = li.equipment_id
     GROUP BY l.id, l.borrower_name, l.loan_date, l.returned_at
     ORDER BY l.id DESC
     LIMIT 50"
)->fetchAll(PDO::FETCH_ASSOC);

$title = 'Senarai Pinjaman';
require __DIR__ . '/header.php';
?>

<?php if ($message !== ''): ?>
    <p class="alert alert-success"><?= escape($message) ?></p>
<?php endif; ?>

<?php if ($error !== ''): ?>
    <p class="alert alert-danger"><?= escape($error) ?></p>
<?php endif; ?>

<table class="table">
    <tr>
        <th>No.</th>
        <th>Peminjam</th>
        <th>Tarikh</th>
        <th>Peralatan</th>
        <th>Status</th>
        <th>Tindakan</th>
    </tr>
    <?php foreach ($loans as $loan): ?>
        <tr>
            <td><?= (int) $loan['id'] ?></td>
            <td><?= escape((string) $loan['borrower_name']) ?></td>
            <td><?= escape((string) $loan['loan_date']) ?></td>
            <td><?= escape((string) ($loan['items'] ?? '-')) ?></td>
            <td><?= $loan['returned_at'] === null ? 'Dipinjam' : 'Dipulangkan' ?></td>
            <td>
                <?php if ($loan['returned_at'] === null): ?>
                    <form method="post" class="d-inline">
                        <input type="hidden" name="action" value="return">
                        <input type="hidden" name="loan_id" value="<?= (int) $loan['id'] ?>">
                        <button type="submit" class="btn btn-sm btn-success">Pulang</button>
                    </form>
                <?php else: ?>
                    <span class="text-muted">Selesai</span>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<?php require __DIR__ . '/footer.php'; ?>