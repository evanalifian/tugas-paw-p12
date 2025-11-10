<?php
include 'db.php';

if (isset($_POST['submit'])) {
  $name = $_POST['name'];
  $price = (int) $_POST['price'];

  $file_name = $_FILES["image"]["name"];
  $file_type = $_FILES["image"]["type"];
  $file_size = $_FILES["image"]["size"];
  $file_tmp_name = $_FILES["image"]["tmp_name"];
  $file_error = $_FILES["image"]["size"];

  if (move_uploaded_file($file_tmp_name, __DIR__ . "/images/" . $file_name)) {
    $sql = "INSERT INTO products (name, price, image) VALUES ('$name', '$price', '$file_name')";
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
  Name: <input type='text' name='name' required><br>
  Price: <input type='number' step='0.01' name='price' required><br>
  Image: <input type='file' name='image' required><br>
  <button type='submit' name='submit'>Save</button>
</form>