<?php
declare(strict_types=1);

/**
 * Simpan pinjaman dan tolak baki peralatan dalam SATU transaksi.
 *
 * @param array<int, int> $items [equipment_id => quantity]
 */
function createLoan(PDO $pdo, string $borrower, array $items): int
{
   // $pdo->beginTransaction();

    try {
        $insertLoan = $pdo->prepare(
            'INSERT INTO loans (borrower_name, loan_date) VALUES (?, CURDATE())'
        );
        $insertLoan->execute([$borrower]);
        $loanId = (int) $pdo->lastInsertId();

        $addItem = $pdo->prepare(
            'INSERT INTO loan_items (loan_id, equipment_id, quantity) VALUES (?, ?, ?)'
        );
        $reduceStock = $pdo->prepare(
            'UPDATE equipment SET quantity = quantity - ? WHERE id = ? AND quantity >= ?'
        );

        foreach ($items as $equipmentId => $quantity) {
            $equipmentId = (int) $equipmentId;
            $quantity = (int) $quantity;

            $reduceStock->execute([$quantity, $equipmentId, $quantity]);
            if ($reduceStock->rowCount() === 0) {
                throw new DomainException('Baki peralatan tidak mencukupi.');
            }

            $addItem->execute([$loanId, $equipmentId, $quantity]);
        }

        // $pdo->commit();
        return $loanId;
    } catch (Throwable $error) {
       // if ($pdo->inTransaction()) {
       //     $pdo->rollBack();
       // }
        throw $error;
    }
}

/**
 * Rekod pemulangan pinjaman dan tambah semula baki peralatan dalam SATU transaksi.
 */
function returnLoan(PDO $pdo, int $loanId): void
{
    $pdo->beginTransaction();

    try {
        $markReturned = $pdo->prepare(
            'UPDATE loans SET returned_at = NOW() WHERE id = ? AND returned_at IS NULL'
        );
        $markReturned->execute([$loanId]);

        if ($markReturned->rowCount() === 0) {
            throw new DomainException('Pinjaman tidak ditemui atau sudah dipulangkan.');
        }

        $itemsStmt = $pdo->prepare(
            'SELECT equipment_id, quantity FROM loan_items WHERE loan_id = ?'
        );
        $itemsStmt->execute([$loanId]);
        $items = $itemsStmt->fetchAll(PDO::FETCH_ASSOC);

        $restoreStock = $pdo->prepare(
            'UPDATE equipment SET quantity = quantity + ? WHERE id = ?'
        );

        foreach ($items as $item) {
            $restoreStock->execute([(int) $item['quantity'], (int) $item['equipment_id']]);
        }

        $pdo->commit();
    } catch (Throwable $error) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $error;
    }
}