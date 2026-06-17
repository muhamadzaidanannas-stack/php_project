<?php

class User
{
    protected $nama;
    protected $alamat;

    function __construct($nama, $alamat)
    {
        $this->nama = $nama;
        $this->alamat = $alamat;
    }

    function getNama()
    {
        return "$this->nama";
    }

    function getAlamat()
    {
        return "$this->alamat";
    }
}

class Pembeli extends User
{
    function lacakPaket()
    {
        return "Paket Sedang Dilacak";
    }
}

class Kurir extends User
{
    function antarPaket($berat)
    {
        if ($berat >= 5) {
            return "Kurir Sedang Mengantar Paket Menggunakan Mobil";
        } else {
            return "Kurir Sedang Mengantar Paket Menggunakan Motor";
        }
    }
}

class Paket
{
    public $resi;
    public $berat;
    public $status;

    function __construct($resi, $berat)
    {
        $this->resi = $resi;
        $this->berat = $berat;
        $this->status = "Dalam Pengiriman";
    }

    function getBerat($berat)
    {
        if ($berat >= 5) {
            return "Lebih dari 5";
        } else {
            return $berat;
        }
    }

    function validasiResi()
    {
        if (strlen($this->resi) >= 8) { //String Length Tugas utama dari fungsi ini adalah menghitung jumlah karakter
            return "Valid";
        } else {
            return "Resi Minimal 8 Digit";
        }
    }
}

class Gudang
{
    public $lokasi;

    function __construct($lokasi)
    {
        $this->lokasi = $lokasi;
    }
}

$data = false;

if (isset($_POST['cek'])) {

    $pembeli = new Pembeli(
        $_POST['user'],
        $_POST['address']
    );

    $kurir = new Kurir(
        "Budi",
        "Jakarta"
    );

    $paket = new Paket(
        $_POST['resi'],
        $_POST['bbPaket']
    );

    $gudang = new Gudang(
        "Jakarta Timur"
    );

    $data =
        [
            'pembeli' => $pembeli,
            'kurir' => $kurir,
            'paket' => $paket,
            'gudang' => $gudang
        ];
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QuickShip</title>
    <style>
        body {
            font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;
            background-color: #f4f6f9;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 50%;
            margin: 40px auto;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            margin-bottom: 25px;
            box-sizing: border-box;
        }

        h2,
        h3 {
            text-align: center;
            margin-top: 0;
            margin-bottom: 20px;
            color: #2c3e50;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            padding: 10px 0;
            vertical-align: middle;
        }

        .kolom {
            width: 140px;
            font-weight: bold;
            color: #4a5568;
        }

        .titik-dua {
            width: 20px;
            font-weight: bold;
            color: #4a5568;
            text-align: center;
        }

        input {
            width: 100%;
            padding: 10px 15px;
            box-sizing: border-box;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            font-size: 14px;
            transition: border-color 0.2s;
        }

        input:focus {
            border-color: #3b82f6;
            outline: none;
        }

        button {
            width: 100%;
            padding: 12px;
            margin-top: 10px;
            cursor: pointer;
            background-color: #adff2f;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            font-size: 15px;
            color: #1e293b;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            transition: transform 0.1s, background-color 0.2s;
        }

        button:hover {
            background-color: #9acd32;
        }

        button:active {
            transform: scale(0.98);
        }

        .hasil-container {
            border-top: 2px dashed #e2e8f0;
            padding-top: 20px;
        }

        .hasil-container p {
            margin: 12px 0;
            font-size: 15px;
            color: #334155;
        }

        .status-container {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 20px;
            margin-top: 20px;
        }

        .status {
            margin: 0;
            padding-left: 20px;
        }

        .status li {
            margin-bottom: 10px;
            color: #475569;
            font-size: 14px;
        }

        .status li:last-child {
            margin-bottom: 0;
            color: #16a34a;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <div class="container">

        <div class="card">
            <h2>Sistem Pengiriman Paket</h2>
            <form action="index.php" method="post">
                <table>
                    <tr>
                        <td class="kolom">Nama Pembeli</td>
                        <td class="titik-dua">:</td>
                        <td><input type="text" name="user" required></td>
                    </tr>
                    <tr>
                        <td class="kolom">Alamat</td>
                        <td class="titik-dua">:</td>
                        <td><input type="text" name="address" required></td>
                    </tr>
                    <tr>
                        <td class="kolom">Nomor Resi</td>
                        <td class="titik-dua">:</td>
                        <td><input type="text" name="resi" required></td>
                    </tr>
                    <tr>
                        <td class="kolom">Berat Paket(Kg)</td>
                        <td class="titik-dua">:</td>
                        <td><input type="text" name="bbPaket" required></td>
                    </tr>
                    <tr>
                        <td colspan="3" style="padding-top: 15px;">
                            <button type="submit" name="cek">Cek Pengiriman</button>
                        </td>
                    </tr>
                </table>
            </form>
        </div>

        <?php if ($data) { ?>
            <div class="card">
                <div class="hasil-container">
                    <h3>Riwayat Pengiriman Paket</h3>

                    <p><b>Nama Pembeli :</b> <?= $data['pembeli']->getNama(); ?></p>
                    <p><b>Alamat :</b> <?= $data['pembeli']->getAlamat(); ?></p>
                    <p><b>Resi :</b> <?= $data['paket']->resi; ?></p>
                    <p><b>Validasi Resi :</b> <?= $data['paket']->validasiResi(); ?></p>
                    <p><b>Berat Paket :</b> <?= $data['paket']->getBerat($data['paket']->berat); ?> Kg</p>
                    <p><b>Kurir :</b> <?= $data['kurir']->getNama(); ?></p>
                    <p><b>Gudang :</b> <?= $data['gudang']->lokasi; ?></p>

                    <div class="status-container">
                        <h4 style="margin: 0 0 12px 0; color: #1e293b;">Status Paket</h4>

                        <ul class="status">
                            <?php if ($data['paket']->validasiResi() === "Valid") { ?>

                                <li><?= $data['pembeli']->lacakPaket(); ?></li>
                                <li><?= $data['kurir']->antarPaket($data['paket']->berat); ?></li>
                                <li><?= $data['paket']->status; ?></li>
                                <li>Paket Telah Diterima</li>

                            <?php } else { ?>

                                <li style="color: #dc2626; list-style-type: none; font-weight: bold; margin-left: -20px;">
                                    Gagal Melacak
                                </li>

                            <?php } ?>
                        </ul>
                    </div>
                </div>
            </div>
        <?php } ?>

    </div>
</body>

</html>