<?php

require_once "./db.php";

$id_student = $_GET["id"] ?? null;

$sql_delete_product = "
  DELETE FROM students WHERE id = '$id_student';
";

if (mysqli_query($conn, $sql_delete_product)) {
  header('Location: index.php');
  exit;
} else {
  echo "<p>Gagal menghapus data</p>";
  echo "<br>";
  echo "<a href='./index.php'>Kembali ke halaman utama</a>";
}