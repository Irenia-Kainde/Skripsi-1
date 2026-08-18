<?php
include 'config.php';
$query = "ALTER TABLE users ADD COLUMN flag_active TINYINT(1) DEFAULT 1;";
if(mysqli_query($conn, $query)) {
    echo "Column added successfully.";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
