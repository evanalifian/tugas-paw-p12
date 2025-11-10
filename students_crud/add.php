<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == "POST") {
  $nim = $_POST['nim'];
  $nama = $_POST['nama'];
  $tanggal_lahir = $_POST['tanggal_lahir'];
  $alamat = $_POST['alamat'];

  $file_name = $_FILES["foto"]["name"];
  $file_type = $_FILES["foto"]["type"];
  $file_size = $_FILES["foto"]["size"];
  $file_tmp_name = $_FILES["foto"]["tmp_name"];
  $file_error = $_FILES["foto"]["size"];

  if (move_uploaded_file($file_tmp_name, __DIR__ . "/images/" . $file_name)) {
    $sql = "INSERT INTO students (nim, foto, nama, tanggal_lahir, alamat) VALUES ('$nim', '$file_name', '$nama', '$tanggal_lahir', '$alamat')";
    if (mysqli_query($conn, $sql)) {
      header('Location: index.php');
    } else {
      echo 'Error: ' . mysqli_error($conn);
    }
  } else {
    echo 'File upload failed!';
  }
}
?>

<form action="" method='POST' enctype='multipart/form-data'>
  <label for="nim">
    NIM:
    <input type="number" name="nim" id="nim" required>
  </label><br><br>
  <label for="nama">
    Nama:
    <input type="text" name="nama" id="nama" required>
  </label><br><br>
  <label for="tanggal_lahir">
    Tanggal Lahir:
    <input type="date" name="tanggal_lahir" id="tanggal_lahir" required>
  </label><br><br>
  <label for="alamat">
    Alamat:
    <textarea name="alamat" id="alamat" required></textarea>
  </label><br><br>
  <label for="foto">
    Foto:
    <input type="file" name="foto" id="foto" required>
  </label><br><br>
  <button type='submit' name='submit'>Save</button>
</form>