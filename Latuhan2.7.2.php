<?php
class Kendaraan
{
    public $jumlahRoda = 4;
    public $warna;
    public $bahanBakar = "Premium";
    public $harga = 100000000;
    public $merek;
    public $tahunPembuatan = 2004;

    public function statusHarga()
    {
        if ($this->harga > 50000000) {
            $status = "Mahal";
        } else {
            $status = "Murah";
        }
        return $status;
    }

    public function dapatSubsidi()
    {
        if ($this->bahanBakar == "Premium" && $this->tahunPembuatan < 2005) {
            return "Dapat Subsidi";
        } else {
            return "Tidak Dapat Subsidi";
        }
    }

    public function hargaSecondKendaraan()
    {
        $second = $this->harga * 0.3; // asumsi harga bekas 30% dari harga baru
        return $second;
    }
}

// Objek 1
$objekKendaraan1 = new Kendaraan();
$objekKendaraan1->harga = 10000000;
$objekKendaraan1->tahunPembuatan = 1999;
echo "Status Harga : " . $objekKendaraan1->statusHarga() . "<br>";

// Objek 2
$objekKendaraan2 = new Kendaraan();
$objekKendaraan2->bahanBakar = "Pertamax";
$objekKendaraan2->tahunPembuatan = 1999;
echo "Status BBM : " . $objekKendaraan2->dapatSubsidi() . "<br>";
echo "Harga Bekas : " . $objekKendaraan2->hargaSecondKendaraan();
?>