<?php
include __DIR__ . '/../config.php';

echo "=== TABEL ===\n";
$r = mysqli_query($conn, 'SHOW TABLES');
while($row = mysqli_fetch_array($r)) {
    echo "  - " . $row[0] . "\n";
}

echo "\n=== JUMLAH DATA ===\n";
$tables = ['users', 'pasokan', 'permintaan'];
foreach ($tables as $t) {
    $r = mysqli_query($conn, "SELECT COUNT(*) as c FROM $t");
    $row = mysqli_fetch_assoc($r);
    echo "  $t: " . $row['c'] . " records\n";
}

echo "\n=== STRUKTUR USERS ===\n";
$r = mysqli_query($conn, 'DESCRIBE users');
while($row = mysqli_fetch_assoc($r)) {
    echo "  " . $row['Field'] . " | " . $row['Type'] . " | " . $row['Key'] . "\n";
}

echo "\n=== STRUKTUR PASOKAN ===\n";
$r = mysqli_query($conn, 'DESCRIBE pasokan');
while($row = mysqli_fetch_assoc($r)) {
    echo "  " . $row['Field'] . " | " . $row['Type'] . " | " . $row['Key'] . "\n";
}

echo "\n=== STRUKTUR PERMINTAAN ===\n";
$r = mysqli_query($conn, 'DESCRIBE permintaan');
while($row = mysqli_fetch_assoc($r)) {
    echo "  " . $row['Field'] . " | " . $row['Type'] . " | " . $row['Key'] . "\n";
}

echo "\nDatabase OK!\n";
