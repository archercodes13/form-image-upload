<?php

function getBooks($sql) {
    return $sql->query("SELECT * FROM books ORDER BY id DESC")->fetchAll();
}

function addBook($sql, $title, $cover_image) {
    $stmt = $sql->prepare("INSERT INTO books (title, cover_image) VALUES (?, ?)");
    $stmt->execute([$title, $cover_image]);
}

function deleteBook($sql, $id) {
    $stmt = $sql->prepare("DELETE FROM books WHERE id = ?");
    $stmt->execute([$id]);
}

?>
