<?php
$passwordAsli = 'anakrajin';

$hashBaru = password_hash($passwordAsli, PASSWORD_DEFAULT);

echo "Password Asli: " . $passwordAsli . "<br>";
echo "Hasil Hash: " . $hashBaru;
?>