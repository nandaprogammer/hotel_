<?php

$kamar = [
  ["standar", 150000],
  ["deluxe", 250000],
  ["executive", 400000]
];

$nama        = $_POST['nama'] ?? "";
$jk          = $_POST['jk'] ?? "";
$identitas   = $_POST['no-identitas'] ?? "";
$tipekamar   = $_POST['tipekamar'] ?? "";
$tanggal     = $_POST['tanggal'] ?? "";
$durasi      = $_POST['durasi'] ?? 0;
$breakfast   = isset($_POST['breakfast']);

$harga = 0;
$total = "";

foreach ($kamar as $k) {
  if ($k[0] == $tipekamar) {
    $harga = $k[1];
    break;
  }
}

function hitungTotal($harga, $durasi, $breakfast) {
  $total = $harga * $durasi;

  if ($durasi >  3) {
    $total -= 0.10 * $total;
  }

  if ($breakfast) {
    $total += 80000 * $durasi;
  }

  return $total;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

  if (isset($_POST['hitung'])) {
    $total = hitungTotal($harga, $durasi, $breakfast);
  }

  if (isset($_POST['simpan'])) {
    $total = hitungTotal($harga, $durasi, $breakfast);

    $_SESSION['pesanan'][] = [
      "nama" => $nama,
      "jk" => $jk,
      "identitas" => $identitas,
      "kamar" => $tipekamar,
      "tanggal" => $tanggal,
      "durasi" => $durasi,
      "breakfast" => $breakfast ? "Ya" : "Tidak",
      "total" => $total
    ];

    echo "<script>alert('Data berhasil disimpan');</script>";
  }

  if (isset($_POST['cancel'])) {
    header("Location: ".$_SERVER['PHP_SELF']);
    exit;
  }
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Hotel Galaxy </title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand">Hotel Galaxy</a>
      <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
      <div class="container-fluid">
        <div class="collapse navbar-collapse" id="navbarNav">
          <ul class="navbar-nav ms-auto">
            <li class="nav-item">
              <a class="nav-link active" aria-current="page" href="#home">Home</a>
            </li>
            </li>
          <li class="nav-item">
              <a class="nav-link" href="#pesan">Pesan Kamar</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#tentang">Tentang Kami</a>
            </li>
          </ul>
        </div>
      </div>
    </nav>
  </div>
</nav>

<section class="hero">
  <div class="container py-5">
    <div class="row align-item-center">
      <div class="col-lg-7">
        <h1 class="py-5">Selamat Datang di Hotel Galaxy Banjarmasin</h1>
        <p>Pilih kamar sesuai dengan kapasitas jumlah kamarnya</p>
        <a href="#pesan" class="btn btn-primary btn-lg">Lihat Paket</a>
      </div>
      <div class="col-lg-5">
        <img class="img-thumbnail" src="https://dynamic-media-cdn.tripadvisor.com/media/photo-o/29/85/f2/31/exterior-building-galaxy.jpg?w=1200&h=-1&s=1">
      </div>
    </div>
  </div>
</section>

<section class="produk py-5 bg-dark">
  <div class="container">
    <h1 class="fw-bold text-center bg-light">Paket Kamar</h1>
    <div class="row">
      <?php foreach ($kamar as $k ): ?>
 
      <div class="col-md-4">
        <div class="card" style="width: 18rem;">
          <img src="img/kasur1.jpg" class="card-img-top">
          <div class="card-body">
            <h4 class="fw-bold"><?= $k[0] ?></h4>
            <p>Rp. <?= number_format($k[1]) ?></p>
          </div>
        </div>
      </div>

      <?php endforeach; ?>
    </div>
  </div>
</section>

<br>
<section id="pesan" class="pesan-kamar bg-drak">
<div class="container">
<div class="card">
<div class="card-header">Pemesanan Kamar Hotel</div>
<div class="card-body">

<form method="post" action="#pesan">

<div class="mb-3">
<label>Nama</label>
<input type="text" class="form-control" name="nama" value="<?= $nama ?>">
</div>

<div class="mb-3">
<label>Jenis Kelamin</label><br>
<input type="radio" name="jk" value="Laki-laki" <?= $jk=="Laki-laki"?"checked":"" ?>> Laki-laki
<input type="radio" name="jk" value="Perempuan" <?= $jk=="Perempuan"?"checked":"" ?>> Perempuan
</div>

<div class="mb-3">
<label>No Identitas</label>
<input type="text" class="form-control" placeholder="Masukkan 16 digit" name="no-identitas"  maxlength="16" minlength="16" pattern="[0-9]{16}" value="<?= $identitas ?>">

</div>

<div class="mb-3">
<label>Tipe Kamar</label>
<select class="form-select" name="tipekamar" onchange="this.form.submit()">
<option value="">-- Pilih Kamar --</option>
<?php foreach ($kamar as $k): ?>
<option value="<?= $k[0] ?>" <?= $tipekamar==$k[0]?'selected':'' ?>>
<?= ucfirst($k[0]) ?>
</option>
<?php endforeach; ?>
</select>
</div>

<div class="mb-3">
<label>Harga / malam</label>
<input type="text" class="form-control" value="<?= $harga ?>" readonly>
</div>

<div class="mb-3">
<label>Tanggal</label>
<input type="date" class="form-control" name="tanggal" value="<?= $tanggal ?>">
</div>

<div class="mb-3">
<label>Durasi (hari)</label>
<input type="number" class="form-control" name="durasi" value="<?= $durasi ?>">
</div>

<div class="mb-3">
<input type="checkbox" name="breakfast" <?= $breakfast?"checked":"" ?>>
<label>Breakfast (+80.000 / hari)</label>
</div>

<div class="mb-3">
<label>Total Harga</label>
<input type="text" class="form-control" value="<?= $total ?>" readonly>
</div>

<button type="submit" name="hitung" class="btn btn-primary">Hitung Total</button>
<button type="submit" name="simpan" class="btn btn-success">Simpan</button>
<button type="submit" name="cancel" class="btn btn-danger">Cancel</button>


</form>
</div>
</div>
</div>
</section>
<br>
  <div class="container-fluid ">
        <section id="tentang">
           
                <div class="card-body text-center bg-dark text-light">
                    <h2 class="card-title">Tentang Kami</h2>
                    <p class="card-text">Selamat datang di <strong>Rental Kami</strong>, penyedia layanan rental terpercaya yang siap memenuhi kebutuhan transportasi Anda.</p>
                    <p class="card-text">Kami berlokasi di <strong>Jalan Flamboyan III</strong>, dengan berbagai pilihan kendaraan yang nyaman, terawat, dan siap digunakan untuk perjalanan bisnis, wisata, atau keperluan pribadi.</p>
                    <p class="card-text">Kami selalu mengutamakan kepuasan pelanggan dengan menyediakan layanan profesional, harga kompetitif, serta kemudahan dalam proses penyewaan.</p>
                    <hr>
                    <h5>Hubungi Kami</h5>
                    <p><strong>📍 Alamat:</strong>Jalan Flamboyan III</p>
                    <p><strong>📞 Telepon:</strong> <a href="tel:[+62895383875089]">+62895383875089</a></p>
                    <p><strong>📧 Email:</strong> <a href="mailto:[rentalkami@gmail.com]">rentalkami@gmail.com</a></p>
                </div>
            </div>
        </section>
    </div>

</body>
</html>
