<?php
date_default_timezone_set("Asia/Jakarta");

class User {
    public $nama;
    public $alamat;
    public function __construct($nama, $alamat) {
        $this->nama = $nama;
        $this->alamat = $alamat;
    }
}

class Pembeli extends User {
    public function lacakPaket() {
        return "Paket terdaftar di sistem pelacakan.";
    }
}

class Kurir extends User {
    public function antarPaket() {
        return "Kurir sedang menuju ke lokasi kamu.";
    }
}

class Paket {
    public $nomorResi;
    public $berat;
    public $status;
    public $waktu;
    public $riwayat = array();
    public function __construct($nomorResi, $berat) {
        $this->nomorResi = $nomorResi;
        $this->berat = $berat;
    }
    public function validasiResi() {
        if (!empty($this->nomorResi)) {
            return "Resi Valid";
        } else {
            return "Resi Tidak Valid";
        }
    }
    public function updateStatus($status) {
        $this->status = $status;
        $this->riwayat[] = $status;
    }
    public function cekResi() {
        return $this->nomorResi;
    }
    public function konfirmasiPenerimaan() {
        $this->updateStatus("Paket Berhasil Diterima.");
    }
}

class Gudang {
    public $lokasi;
    public $kapasitas;
    public function __construct($lokasi, $kapasitas) {
        $this->lokasi = $lokasi;
        $this->kapasitas = $kapasitas;
    }
}

$tampil = false;
$pembeli = null;
$kurir   = null;
$paket   = null;
$gudang  = null;

if (isset($_POST['cek'])) {
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $resi = $_POST['resi'];
    $berat = $_POST['berat'];
    $pembeli = new Pembeli($nama, $alamat);
    $kurir = new Kurir("Budi Kurir", "Jakarta");
    $paket = new Paket($resi, $berat);
    $gudang = new Gudang("Sortir Pusat Jakarta", 1000);
    $paket->waktu = date("H:i");
    $paket->updateStatus("Paket diproses di " . $gudang->lokasi);
    $paket->updateStatus($pembeli->lacakPaket());
    $paket->updateStatus($kurir->antarPaket());
    $paket->updateStatus("Paket sedang dibawa kurir transit.");
    $paket->konfirmasiPenerimaan();
    $tampil = true;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Tracking Pengiriman Paket</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', sans-serif; }
        body { background: linear-gradient(135deg, #e0eafc, #cfdef3); min-height: 100vh; padding: 40px 20px; display: flex; justify-content: center; align-items: center; color: #333; }
        .card { background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px); width: 100%; max-width: 600px; border-radius: 20px; padding: 30px; box-shadow: 0 8px 32px rgba(31, 38, 135, 0.15); border: 1px solid rgba(255, 255, 255, 0.2); }
        h2 { text-align: center; margin-bottom: 5px; color: #1e3c72; font-size: 24px; }
        .subtitle { text-align: center; font-size: 13px; color: #666; margin-bottom: 25px; }
        .form-group { margin-bottom: 18px; }
        .form-group label { display: block; font-size: 14px; font-weight: 600; margin-bottom: 6px; color: #4a5568; }
        .form-group input { width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 10px; background: #fff; font-size: 14px; transition: all 0.3s ease; }
        .form-group input:focus { outline: none; border-color: #2a69ac; box-shadow: 0 0 0 3px rgba(42, 105, 172, 0.15); }
        .row { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
        button { width: 100%; padding: 14px; background: linear-gradient(135deg, #1e3c72, #2a69ac); color: white; border: none; border-radius: 10px; font-size: 15px; font-weight: 600; cursor: pointer; box-shadow: 0 4px 15px rgba(30, 60, 114, 0.2); transition: all 0.2s; margin-top: 10px; }
        button:hover { transform: translateY(-1px); box-shadow: 0 6px 20px rgba(30, 60, 114, 0.3); }
        .hasil { margin-top: 30px; border-top: 2px dashed #cbd5e1; padding-top: 25px; }
        .hasil h3 { color: #1e3c72; margin-bottom: 15px; font-size: 18px; }
        .grid-info { display: grid; grid-template-columns: repeat(2, 1fr); gap: 12px; background: #fff; padding: 15px; border-radius: 12px; border: 1px solid #e2e8f0; font-size: 14px; }
        .info-item span { display: block; }
        .info-label { color: #718096; font-size: 12px; font-weight: 600; text-transform: uppercase; }
        .info-value { font-weight: 600; color: #2d3748; margin-top: 2px; }
        .badge-valid { background-color: #def7ec; color: #03543f; padding: 2px 8px; border-radius: 20px; font-size: 12px; display: inline-block; }
        .timeline-title { margin-top: 25px; margin-bottom: 15px; font-size: 14px; font-weight: 700; color: #718096; text-transform: uppercase; }
        .timeline { position: relative; padding-left: 20px; border-left: 2px solid #2a69ac; list-style: none; }
        .timeline-item { position: relative; margin-bottom: 15px; font-size: 14px; color: #4a5568; }
        .timeline-item::before { content: ''; position: absolute; left: -27px; top: 3px; background: white; border: 2px solid #2a69ac; border-radius: 50%; width: 12px; height: 12px; }
        .timeline-item:last-child { font-weight: 700; color: #10b981; }
        .timeline-item:last-child::before { border-color: #10b981; background: #10b981; }
    </style>
</head>
<body>
<div class="card">
    <h2>Sistem Pengiriman Paket</h2>
    <p class="subtitle">Object-Oriented Programming (OOP) PHP</p>
    <form method="POST">
        <div class="form-group">
            <label>Nama Pembeli</label>
            <input type="text" name="nama" required autocomplete="off">
        </div>
        <div class="form-group">
            <label>Alamat Penerima</label>
            <input type="text" name="alamat" required autocomplete="off">
        </div>
        <div class="row">
            <div class="form-group">
                <label>Nomor Resi</label>
                <input type="text" name="resi" required autocomplete="off">
            </div>
            <div class="form-group">
                <label>Berat Paket (Kg)</label>
                <input type="number" step="0.1" name="berat" required>
            </div>
        </div>
        <button type="submit" name="cek">Lacak Pengiriman</button>
    </form>
    <?php if ($tampil): ?>
    <div class="hasil">
        <h3>Riwayat Pengiriman</h3>
        <div class="grid-info">
            <div class="info-item">
                <span class="info-label">Pembeli</span>
                <span class="info-value"><?php echo htmlspecialchars($pembeli->nama); ?></span>
            </div>
            <div class="info-item">
                <span class="info-label">Alamat</span>
                <span class="info-value"><?php echo htmlspecialchars($pembeli->alamat); ?></span>
            </div>
            <div class="info-item">
                <span class="info-label">No. Resi</span>
                <span class="info-value" style="color: #2a69ac; font-family: monospace;"><?php echo htmlspecialchars($paket->cekResi()); ?></span>
            </div>
            <div class="info-item">
                <span class="info-label">Status Resi</span>
                <span class="info-value"><span class="badge-valid"><?php echo $paket->validasiResi(); ?></span></span>
            </div>
            <div class="info-item">
                <span class="info-label">Berat</span>
                <span class="info-value"><?php echo htmlspecialchars($paket->berat); ?> Kg</span>
            </div>
            <div class="info-item">
                <span class="info-label">Kurir</span>
                <span class="info-value"><?php echo htmlspecialchars($kurir->nama); ?></span>
            </div>
            <div class="info-item">
                <span class="info-label">Gudang Hub</span>
                <span class="info-value"><?php echo htmlspecialchars($gudang->lokasi); ?></span>
            </div>
            <div class="info-item">
                <span class="info-label">Waktu Cek</span>
                <span class="info-value"><?php echo $paket->waktu; ?> WIB</span>
            </div>
        </div>
        <div class="timeline-title">Log Perjalanan Paket</div>
        <ul class="timeline">
            <?php foreach ($paket->riwayat as $status): ?>
                <li class="timeline-item"><?php echo htmlspecialchars($status); ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
    <?php endif; ?>
</div>
</body>
</html>