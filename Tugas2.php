<?php
// Input data
$pinjaman = 1000000;        // Pinjaman awal
$bunga = 10;                // Persen bunga
$lamaAngsuran = 5;          // Lama angsuran (bulan)
$hariTelat = 40;            // Jumlah hari terlambat

// Hitung bunga dalam rupiah
$bungaRupiah = $pinjaman * $bunga / 100;

// 1. Hitung Total Pinjaman
$totalPinjaman = $pinjaman + $bungaRupiah;

// 2. Hitung Besaran Angsuran
$angsuran = $totalPinjaman / $lamaAngsuran;

// 3. Hitung Denda Keterlambatan
$denda = $angsuran * 0.15 / 100 * $hariTelat;

// 4. Hitung Total Pembayaran
$totalBayar = $angsuran + $denda;

// Output hasil

echo "Besar Pinjaman     : Rp " . number_format($pinjaman, 0, ',', '.') . "<br>";
echo "Bunga              : " . $bunga . "% = Rp " . number_format($bungaRupiah, 0, ',', '.') . "<br>";
echo "Total Pinjaman     : Rp " . number_format($totalPinjaman, 0, ',', '.') . "<br>";
echo "Lama Angsuran      : " . $lamaAngsuran . " bulan<br>";
echo "Besaran Angsuran   : Rp " . number_format($angsuran, 0, ',', '.') . "<br>";
echo "Keterlambatan      : " . $hariTelat . " hari<br>";
echo "Denda Keterlambatan: Rp " . number_format($denda, 0, ',', '.') . "<br>";
echo "Besaran Pembayaran : Rp " . number_format($totalBayar, 0, ',', '.') . "<br>";
?>
