<?php
include 'config.php';

$query1 = "ALTER TABLE pasokan ADD COLUMN status_aktif TINYINT(1) DEFAULT 1;";
if(mysqli_query($conn, $query1)) {
    echo "Column added to pasokan successfully.\n";
} else {
    echo "Error pasokan: " . mysqli_error($conn) . "\n";
}

$query2 = "ALTER TABLE permintaan ADD COLUMN status_aktif TINYINT(1) DEFAULT 1;";
if(mysqli_query($conn, $query2)) {
    echo "Column added to permintaan successfully.\n";
} else {
    echo "Error permintaan: " . mysqli_error($conn) . "\n";
}
?>
