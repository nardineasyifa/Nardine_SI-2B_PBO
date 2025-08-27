<?php
class Kendaraan
{
    public $JumlahRoda = 4;
    public $warna;
    public $bahanBakar = "Premium";
    public $harga = 100000000;
    public $merek;
    public $tahunPembuatan = 2004;

    public function statusHarga()
    {
        if ($this->harga > 50000000) {
            $status = "Harga Kendaraan Mahal";
        } else {
            $status = "Harga Kendaraan Murah";
        }
        return $status;
    }

    public function statusSubsidi()
    {
        if ($this->bahanBakar == "Premium" && $this->tahunPembuatan < 2005) {
            $status = "DAPAT SUBSIDI";
        } else {
            $status = "TIDAK DAPAT SUBSIDI";
        }
        return $status;
    }
}

// instansiasi kelas
$ObjekKendaraan = new Kendaraan(); // pembuatan objek dari kelas
echo "Jumlah Roda : " . $ObjekKendaraan->JumlahRoda . "<br>";
echo "Status Harga : " . $ObjekKendaraan->statusHarga() . "<br>";
echo "Status Subsidi : " . $ObjekKendaraan->statusSubsidi();
?>