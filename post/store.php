<?php
include '../config/database.php';

$title = $_POST['title'];
$content = $_POST['content'];
$category_id = $_POST['category_id'] ?: null;

$stmt = $conn->prepare(
    "INSERT INTO posts (category_id, title, content) VALUES (?, ?, ?)"
);

$stmt->bind_param("iss", $category_id, $title, $content);
$stmt->execute();

header('Location: index.php');
exit;