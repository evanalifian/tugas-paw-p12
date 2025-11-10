<?php

require_once "./db.php";

$id_product = $_GET["id"] ?? null;

$sql_delete_product = "
  DELETE FROM products WHERE id = '$id_product';
";

if (mysqli_query($conn, $sql_delete_product)) {
  header('Location: index.php');
  exit;
} else {
  echo "<p>Gagal menghapus data</p>";
  echo "<br>";
  echo "<a href='./index.php'>Kembali ke halaman utama</a>";
}