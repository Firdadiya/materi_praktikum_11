<?php
echo "<h2>Penyelesaian Persamaan x + y + z = 25</h2>";
echo "<h4>(x, y, z adalah bilangan asli, x, y, z ≥ 1)</h4>";

$target = 25;
$jumlah_penyelesaian = 0;

// Loop untuk x. Nilai maksimum x adalah 23 (karena y dan z minimal 1) [cite: 181]
for ($x = 1; $x <= 23; $x++) {
    // Loop untuk y. Nilai maksimum y adalah 24 - x (karena z minimal 1)
    for ($y = 1; $y <= 24 - $x; $y++) {
        
        // Hitung z. z harus bilangan bulat dan z > 0 (bilangan asli)
        $z = $target - $x - $y;

        // Cek apakah z memenuhi syarat (otomatis terpenuhi jika y <= 24 - x)
        if ($z >= 1) {
            echo "x = $x, y = $y, z = $z <br />";
            $jumlah_penyelesaian++;
        }
    }
}

echo "---";
echo "<h3>Jumlah penyelesaian: $jumlah_penyelesaian</h3>"; // [cite: 180]
?>