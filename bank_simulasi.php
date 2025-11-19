<!DOCTYPE html>
<html>
<head>
    <title>Simulasi Saldo Bank</title>
    <style>
        body { font-family: Arial, sans-serif; }
        .container { max-width: 600px; margin: 50px auto; padding: 20px; border: 1px solid #ccc; border-radius: 5px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="number"] { width: 100%; padding: 8px; box-sizing: border-box; }
        button { padding: 10px 15px; background-color: #007bff; color: white; border: none; border-radius: 5px; cursor: pointer; }
        .result { margin-top: 20px; padding: 15px; background-color: #e9ecef; border-radius: 5px; }
    </style>
</head>
<body>

<div class="container">
    <h2>Simulasi Perhitungan Saldo Bank</h2>

    <form method="post" action="">
        <div class="form-group">
            <label for="saldo_awal">Saldo Awal (Rp.)</label>
            <input type="number" id="saldo_awal" name="saldo_awal" required value="<?php echo isset($_POST['saldo_awal']) ? $_POST['saldo_awal'] : '1000000'; ?>">
        </div>
        <div class="form-group">
            <label for="bulan">Jangka Waktu (N Bulan)</label>
            <input type="number" id="bulan" name="bulan" required min="1" value="<?php echo isset($_POST['bulan']) ? $_POST['bulan'] : '12'; ?>">
        </div>
        <button type="submit">Hitung Saldo Akhir</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $saldo_awal = (float)$_POST['saldo_awal'];
        $n_bulan = (int)$_POST['bulan'];
        $saldo = $saldo_awal;
        $biaya_admin = 9000; // Rp. 9.000,- per bulan 
        $batas_saldo = 1100000; // Rp. 1.100.000,- 
        $bunga_rendah_pa = 0.03; // 3% p.a. 
        $bunga_tinggi_pa = 0.04; // 4% p.a. 

        // Bunga Bulanan
        $bunga_rendah_bln = $bunga_rendah_pa / 12;
        $bunga_tinggi_bln = $bunga_tinggi_pa / 12;

        echo "<div class='result'>";
        echo "<h3>Hasil Simulasi</h3>";
        echo "<p><strong>Saldo Awal:</strong> Rp. ".number_format($saldo_awal, 0, ',', '.')."</p>";
        echo "<p><strong>Jangka Waktu:</strong> $n_bulan Bulan</p>";
        echo "<hr>";

        for ($i = 1; $i <= $n_bulan; $i++) {
            // Tentukan bunga yang berlaku 
            if ($saldo < $batas_saldo) {
                $bunga_bulanan = $bunga_rendah_bln;
            } else {
                $bunga_bulanan = $bunga_tinggi_bln;
            }

            // Perhitungan bunga bulanan
            $bunga_didapat = $saldo * $bunga_bulanan;
            
            // Hitung saldo setelah bunga dan dikurangi administrasi 
            $saldo = $saldo + $bunga_didapat - $biaya_admin;

            echo "<p>Bulan ke-$i: Saldo = Rp. ".number_format($saldo, 2, ',', '.')." (Bunga: ".($bunga_bulanan * 12 * 100)."% p.a.)</p>";
        }

        echo "<h4>Saldo Akhir setelah $n_bulan Bulan:</h4>";
        echo "<h1>Rp. ".number_format($saldo, 0, ',', '.')."</h1>";
        echo "</div>";
    }
    ?>
</div>

</body>
</html>