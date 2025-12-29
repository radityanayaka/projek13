<!DOCTYPE html>
<html lang="id">
<head>
  <title>Sistem Informasi Akademik :: Edit Data Mahasiswa</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="card">
  <h2>Formulir Pendataan Mahasiswa</h2>
  <p>Farrel Raditya N - A12.2024.07192</p>
  <p>Edit data mahasiswa dengan benar</p>

  <?php
  require "koneksi.php";
  $id = $_GET['kode'];
  $sql = "SELECT * FROM mhs WHERE id='$id'";
  $qry = mysqli_query($koneksi, $sql);
  $row1 = mysqli_fetch_assoc($qry);
  ?>

  <form action="simpanKoreksiDataMhs.php" method="POST">

    <label>NIM</label>
    <input type="text" name="nim" value="<?= $row1['nim']; ?>">

    <label>Nama</label>
    <input type="text" name="nama" value="<?= $row1['nama']; ?>">

    <label>Tempat Lahir</label>
    <input type="text" name="tempatLahir" value="<?= $row1['tempatLahir']; ?>">

    <label>Tanggal Lahir</label>
    <input type="date" name="tanggalLahir" value="<?= $row1['tanggalLahir']; ?>">

    <label>Jumlah Saudara</label>
    <input type="number" name="jumlahSaudara" value="<?= $row1['jmlSaudara']; ?>">

    <label>Alamat</label>
    <textarea name="alamat"><?= $row1['alamat']; ?></textarea>

    <label>Kota</label>
    <select name="kota">
      <option value="Semarang" <?= ($row1['kota']=='Semarang')?'selected':''; ?>>Semarang</option>
      <option value="Solo" <?= ($row1['kota']=='Solo')?'selected':''; ?>>Solo</option>
      <option value="Brebes" <?= ($row1['kota']=='Brebes')?'selected':''; ?>>Brebes</option>
      <option value="Kudus" <?= ($row1['kota']=='Kudus')?'selected':''; ?>>Kudus</option>
    </select>

    <label>Jenis Kelamin</label>
    <div class="group-inline">
      <input type="radio" name="jenisKelamin" value="Pria" <?= ($row1['jenisKelamin']=='Pria')?'checked':''; ?>> Pria
      <input type="radio" name="jenisKelamin" value="Wanita" <?= ($row1['jenisKelamin']=='Wanita')?'checked':''; ?>> Wanita
    </div>

    <label>Status Keluarga</label>
    <div class="group-inline">
      <input type="radio" name="statusKeluarga" value="Belum Menikah" <?= ($row1['statusKeluarga']=='Belum Menikah')?'checked':''; ?>> Belum Menikah
      <input type="radio" name="statusKeluarga" value="Menikah" <?= ($row1['statusKeluarga']=='Menikah')?'checked':''; ?>> Menikah
    </div>

    <label>Hobi</label>
    <div class="group-inline">
      <?php
      $hobi_array = explode(',', $row1['hobi']);
      $semua_hobi = ["Membaca", "Olahraga", "Musik", "Traveling"];
      foreach ($semua_hobi as $hobi) {
        $checked = in_array($hobi, $hobi_array) ? 'checked' : '';
        echo "<input type='checkbox' name='hobi[]' value='$hobi' $checked> $hobi";
      }
      ?>
    </div>

    <label>Email</label>
    <input type="email" name="email" value="<?= $row1['email']; ?>">

    <input type="hidden" name="id" value="<?= $id; ?>">
    <input type="submit" value="Simpan Perubahan">

  </form>
</div>

</body>
</html>
