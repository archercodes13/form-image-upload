<?php
require "db.php";
require "functions.php";

if($_SERVER["REQUEST_METHOD"] == "POST") {
    $cover_image = $_FILES["cover_image"]["name"];

    if($cover_image != "") {
        move_uploaded_file($_FILES["cover_image"]["tmp_name"], "uploads/" . $cover_image);
    }

    addBook($sql, $_POST["title"], $cover_image);

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Book</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="page">
    <h1>Add Book</h1>

    <form method="post" enctype="multipart/form-data">
        <input type="text" name="title" placeholder="Title">
        <input type="file" name="cover_image">
        <button type="submit">Add</button>
    </form>
</div>

</body>
</html>
