<?php

require_once "./db.php";

$id_student = $_GET["id"] ?? null;

$sql_get_product = "
  SELECT * FROM students WHERE id = '$id_student';
";
$student = mysqli_fetch_assoc(mysqli_query($conn, $sql_get_product));

if ($_SERVER['REQUEST_METHOD'] == "POST") {
  $nim = $_POST['nim'];
  $nama = $_POST['nama'];
  $tanggal_lahir = $_POST['tanggal_lahir'];
  $alamat = $_POST['alamat'];
  $foto = $student["foto"];

  $file_name = $_FILES["foto"]["name"];
  $file_type = $_FILES["foto"]["type"];
  $file_size = $_FILES["foto"]["size"];
  $file_tmp_name = $_FILES["foto"]["tmp_name"];
  $file_error = $_FILES["foto"]["size"];

  if (!isset($_POST["foto"])) {
    $sql = "UPDATE students SET nim = '$nim', foto = '$foto', nama = '$nama', tanggal_lahir = '$tanggal_lahir', alamat = '$alamat' WHERE id = '$id_student'";
    if (mysqli_query($conn, $sql)) {
      header('Location: index.php');
    } else {
      echo 'Error: ' . mysqli_error($conn);
    }
  } else {
    unlink("./images/" . $student["foto"]);
    if (move_uploaded_file($file_tmp_name, __DIR__ . "/images/" . $file_name)) {
      $sql = "UPDATE students SET nim = '$nim', foto = '$file_name', nama = '$nama', tanggal_lahir = '$tanggal_lahir', alamat = '$alamat' WHERE id = '$id_student'";
      if (mysqli_query($conn, $sql)) {
        header('Location: index.php');
      } else {
        echo 'Error: ' . mysqli_error($conn);
      }
    } else {
      echo 'Update file upload failed!';
    }
  }

}

?>
<form action="" method='POST' enctype='multipart/form-data'>
  <label for="nim">
    NIM:
    <input type="number" name="nim" id="nim" value="<?= $student['nim'] ?>" required>
  </label><br><br>
  <label for="nama">
    Nama:
    <input type="text" name="nama" id="nama" value="<?= $student['nama'] ?>" required>
  </label><br><br>
  <label for="tanggal_lahir">
    Tanggal Lahir:
    <input type="date" name="tanggal_lahir" id="tanggal_lahir" value="<?= $student['tanggal_lahir'] ?>" required>
  </label><br><br>
  <label for="alamat">
    Alamat:
    <textarea name="alamat" id="alamat" required><?= $student['alamat'] ?></textarea>
  </label><br><br>
  <label for="foto">
    Foto:
    <input type="file" name="foto" id="foto"><br>
    <img src="./images/<?= $student['foto'] ?>" alt="" width="100">
  </label><br><br>
  <button type='submit' name='submit'>Save</button>
</form>