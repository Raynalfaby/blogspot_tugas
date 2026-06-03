<?php
include '../config/database.php';

$id = (int) $_POST['id'];
$title = $_POST['title'];
$content = $_POST['content'];
$category_id = $_POST['category_id'] ?: null;

$stmt = $conn->prepare(
    "UPDATE posts SET category_id = ?, title = ?, content = ? WHERE id = ?"
);

$stmt->bind_param("issi", $category_id, $title, $content, $id);
$stmt->execute();

header('Location: index.php');
exit;