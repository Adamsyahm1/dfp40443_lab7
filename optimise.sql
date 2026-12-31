USE lab_loan;

-- 1. Sebelum indeks
EXPLAIN SELECT id, name FROM equipment WHERE name = 'Arduino Uno';

-- 2. Cipta indeks
CREATE INDEX idx_equipment_name ON equipment (name);

-- 3. Selepas indeks (padanan tepat)
EXPLAIN SELECT id, name FROM equipment WHERE name = 'Arduino Uno';

-- 4. Wildcard di hadapan (biasanya tidak guna indeks B-Tree)
EXPLAIN SELECT id, code, name FROM equipment WHERE name LIKE '%Uno%';