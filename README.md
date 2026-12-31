# DFP40443 Lab 7 (`dfp40443_lab7`)

## Bahagian 4, Langkah 3: Ujian Tanpa Transaksi
- Tanpa transaksi: Baki Arduino Uno berubah 12 -> 11; rekod pinjaman bertambah 1 (walaupun gagal pada Kamera DSLR).
- Dengan transaksi: Tiada perubahan baki atau rekod pinjaman (dibatalkan melalui `rollBack()`).

## Bahagian 4, Langkah 5: EXPLAIN (`optimise.sql`)
| Pertanyaan | `type` | `key` | `rows` | `Extra` |
| :--- | :--- | :--- | :--- | :--- |
| EXPLAIN 1 (sebelum indeks) | `ALL` | `NULL` | `8` | `Using where` |
| EXPLAIN 2 (selepas `idx_equipment_name`) | `ref` | `idx_equipment_name` | `1` | `Using where; Using index` |
| EXPLAIN 3 (`LIKE '%Uno%'`) | `ALL` | `NULL` | `8` | `Using where` |

- Penerangan hasil terakhir: Corak `LIKE '%Uno%'` mempunyai wildcard di awal rentetan, menyebabkan indeks B-tree `idx_equipment_name` tidak dapat digunakan secara langsung dan MySQL kembali melakukan imbasan penuh jadual (`ALL`, `NULL`).