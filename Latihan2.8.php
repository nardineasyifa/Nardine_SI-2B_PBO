<?php
class Kendaraan
{
    var $jumlahRoda;
    var $warna;
    var $bahanBakar;
    var $harga;
    var $merek;

    function statusHarga()
    {
        if ($this->harga > 50000000) {
            $status = "Mahal";
        } else {
            $status = "Murah";
        }
        return $status;
    }
}

// Objek 1
$objekKendaraan1 = new Kendaraan();
$objekKendaraan1->merek = "Yamaha MIO";
$objekKendaraan1->harga = 10000000;

// Objek 2
$objekKendaraan2 = new Kendaraan();
$objekKendaraan2->merek = "Toyota Avanza";
$objekKendaraan2->harga = 100000000;

// Output
echo "Merek : " . $objekKendaraan1->merek . "<br>";
echo "Nominal Harga : " . $objekKendaraan1->harga . "<br>";
echo "Status Harga Kendaraan : " . $objekKendaraan1->statusHarga() . "<br><br>";

echo "Merek : " . $objekKendaraan2->merek . "<br>";
echo "Nominal Harga : " . $objekKendaraan2->harga . "<br>";
echo "Status Harga Kendaraan : " . $objekKendaraan2->statusHarga() . "<br>";
?>