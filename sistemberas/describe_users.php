<?php
include 'config.php';
$res = mysqli_query($conn, "DESCRIBE users");
while($r = mysqli_fetch_assoc($res)) { print_r($r); }
?>
