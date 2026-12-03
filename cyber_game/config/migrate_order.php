<?php
require_once __DIR__ . '/db.php';

try {
    // Check if lyDoHuy column exists in DON_DICH_VU
    $stmt = $pdo->query("SHOW COLUMNS FROM DON_DICH_VU LIKE 'lyDoHuy'");
    if (!$stmt->fetch()) {
        $pdo->exec("ALTER TABLE DON_DICH_VU ADD COLUMN lyDoHuy VARCHAR(255) NULL DEFAULT NULL AFTER trangThaiDon");
        echo "ADDED_lyDoHuy\n";
    } else {
        echo "EXISTS_lyDoHuy\n";
    }

    // Also update any already cancelled orders with a nice default reason
    $pdo->exec("UPDATE DON_DICH_VU SET lyDoHuy = 'Hết nguyên liệu món này' WHERE trangThaiDon = 'Đã hủy' AND (lyDoHuy IS NULL OR lyDoHuy = '')");
    echo "UPDATED_OLD_CANCELLED\n";
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}
