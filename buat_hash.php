<?php
// GANTI PASSWORD DI BAWAH INI SESUAI KEINGINAN ANDA
$passwordSaya = 'admin123';

// Fungsi password_hash() dari PHP untuk membuat enkripsi yang aman
// PASSWORD_DEFAULT adalah algoritma hashing terbaik yang tersedia saat ini
$hashPassword = password_hash($passwordSaya, PASSWORD_DEFAULT);

// Tampilkan hasilnya di layar agar mudah disalin
echo "<h1>Password Hash Generator</h1>";
echo "<p>Password Plain Text: <strong>" . htmlspecialchars($passwordSaya) . "</strong></p>";
echo "<p><strong>Hash yang Dihasilkan (salin ini):</strong></p>";
echo "<textarea rows='3' cols='80' readonly>" . $hashPassword . "</textarea>";

?>