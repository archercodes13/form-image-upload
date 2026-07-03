<?php
require "db.php";
require "functions.php";

$books = getBooks($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Image Upload</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="page">
    <h1>Image Upload</h1>

    <div class="add">
        <a href="add.php">Add Book</a>
    </div>

    <div class="grid">
        <?php foreach($books as $book): ?>
            <div class="card">
                <?php if($book["cover_image"] != ""): ?>
                    <img src="uploads/<?= $book["cover_image"] ?>" alt="">
                <?php endif; ?>

                <h2><?= $book["title"] ?></h2>

                <div class="delete">
                    <a href="delete.php?id=<?= $book["id"] ?>">Delete</a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

</body>
</html>
