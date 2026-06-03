<?php
include '../config/database.php';

$name = trim($_POST['name']);
$slug = strtolower(str_replace(' ', '-', $name));

$stmt = $conn->prepare("INSERT INTO categories (name, slug) VALUES (?, ?)");
$stmt->bind_param("ss", $name, $slug);
$stmt->execute();

header('Location: index.php');
exit;