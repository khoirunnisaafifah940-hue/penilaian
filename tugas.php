<?php

class User
{
    protected $nama;
    protected $alamat;

    public function __construct($nama, $alamat)
    {
        $this->nama = $nama;
        $this->alamat = $alamat;
    }

    public function getNama()
    {
        return $this->nama;
    }

    public function getAlamat()
    {
        return $this->alamat;
    }
}

class Pembeli extends User
{
    public function lacakPaket()
    {
        return "Paket sedang dilacak";
    }
}

class Kurir extends User
{
    public function antarPaket()
    {
        return "Kurir sedang mengantar paket";
    }
}

class Paket
{
    private $nomorResi;
    private $berat;
    private $status;

    public function __construct($nomorResi, $berat)
    {
        $this->nomorResi = $nomorResi;
        $this->berat = $berat;
        $this->status = "Dalam Pengiriman";
    }

    public function getNomorResi()
    {
        return $this->nomorResi;
    }

    public function getBerat()
    {
        return $this->berat;
    }

    public function getStatus()
    {
        return $this->status;
    }

    public function cekResi()
    {
        if (strlen($this->nomorResi) == 5 && is_numeric($this->nomorResi)) {
            return "Valid";
        }
        return "Tidak Valid";
    }
}

class Gudang
{
    private $lokasi;
    private $kapasitas;

    public function __construct($lokasi, $kapasitas)
    {
        $this->lokasi = $lokasi;
        $this->kapasitas = $kapasitas;
    }

    public function getLokasi()
    {
        return $this->lokasi;
    }

    public function getKapasitas()
    {
        return $this->kapasitas;
    }
}

if (isset($_POST['cek'])) {

    if (strlen($_POST['resi']) != 5) {

        $riwayat = "
        <center>
            <div style='padding:10px; width:300px; border:1px solid red; background:#ffe6e6;'>
                <h2 style='color:red;'>Error!</h2>
                Nomor resi harus tepat 5 angka WOIIIIIIIIIIIIIIIIIIIIIIIIIIIIIIIIIIIIIIIIIIII.
            </div>
        </center>
        ";

    } else {

        $pembeli = new Pembeli($_POST['nama'], $_POST['alamat']);
        $kurir = new Kurir("Budi Kurir", "Jakarta");
        $paket = new Paket($_POST['resi'], $_POST['berat']);
        $gudang = new Gudang("Jakarta Timur", 500);

        $validasi = $paket->cekResi();

        $riwayat = "
        <center>
            <h2>Riwayat Pengiriman Paket</h2>
        </center>

        Nama Pembeli : {$pembeli->getNama()}<br>
        Alamat : {$pembeli->getAlamat()}<br>
        Nomor Resi : {$paket->getNomorResi()}<br>
        Validasi Resi : {$validasi}<br>
        Berat Paket : {$paket->getBerat()} Kg<br>
        Kurir : {$kurir->getNama()}<br>
        Gudang : {$gudang->getLokasi()}<br><br>

        <b>Status Paket</b>
        <ul>
            <li>{$pembeli->lacakPaket()}</li>
            <li>{$kurir->antarPaket()}</li>
            <li>{$paket->getStatus()}</li>
            <li>Paket telah diterima</li>
        </ul>
        ";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sistem Pengiriman Paket</title>
</head>
<body>

<center>
    <h2>Sistem Pengiriman Paket</h2>

    <form method="post">
        Nama Pembeli :
        <input type="text" name="nama" required><br><br>

        Alamat :
        <input type="text" name="alamat" required><br><br>

        Nomor Resi :
        <input type="text" name="resi" required><br><br>

        Berat Paket (Kg) :
        <input type="number" name="berat" required><br><br>

        <button type="submit" name="cek">Cek Pengiriman</button>
    </form>
</center>

<br>

<?php
if (isset($riwayat)) {
    echo $riwayat;
}
?>

</body>
</html>