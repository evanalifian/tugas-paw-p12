<?php

require_once "./db.php";

$id_product = $_GET["id"] ?? null;

$sql_get_product = "
  SELECT * FROM products WHERE id = '$id_product';
";
$product = mysqli_fetch_assoc(mysqli_query($conn, $sql_get_product));

if ($_SERVER['REQUEST_METHOD'] == "POST") {
  $name = $_POST['name'];
  $price = (int) $_POST['price'];
  $foto = $product["image"];

  $file_name = $_FILES["image"]["name"];
  $file_type = $_FILES["image"]["type"];
  $file_size = $_FILES["image"]["size"];
  $file_tmp_name = $_FILES["image"]["tmp_name"];
  $file_error = $_FILES["image"]["size"];

  if (!isset($_POST["image"])) {
    $sql = "UPDATE products SET name = '$name', price = '$price', image = '$foto' WHERE id = '$id_product'";
    if (mysqli_query($conn, $sql)) {
      header('Location: index.php');
    } else {
      echo 'Error: ' . mysqli_error($conn);
    }
  } else {
    unlink("./images/" . $product["image"]);
    if (move_uploaded_file($file_tmp_name, __DIR__ . "/images/" . $file_name)) {
      $sql = "UPDATE products SET name = '$name', price = '$price', image = '$file_name' WHERE id = '$id_product'";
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
  Name: <input type='text' name='name' value="<?= $product['name'] ?>" required><br><br>
  Price: <input type='number' step='0.01' name='price' value="<?= $product['price'] ?>" required><br><br>
  Image: <input type='file' name='image'><br><br>
  <img src="./images/<?= $product['image'] ?>" alt="" width="100"><br><br>
  <button type='submit' name='submit'>Save</button>
</form>