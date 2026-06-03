<?php

include __DIR__ . '/config/database.php';
include __DIR__ . '/layout/header.php';

$id = (int) $_GET['id'];

$stmt = $conn->prepare("
    SELECT posts.*, categories.name AS category_name
    FROM posts
    LEFT JOIN categories
    ON posts.category_id = categories.id
    WHERE posts.id = ?
");

$stmt->bind_param("i", $id);
$stmt->execute();

$post = $stmt->get_result()->fetch_assoc();

?>

<h1><?= htmlspecialchars($post['title']) ?></h1>

<span class="badge bg-secondary">
    <?= htmlspecialchars($post['category_name'] ?? 'Tanpa Kategori') ?>
</span>

<p class="mt-3">
    <?= nl2br(htmlspecialchars($post['content'])) ?>
</p>

<a href="index.php" class="btn btn-secondary">
    Kembali
</a>

<?php include __DIR__ . '/layout/footer.php'; ?>