<?php

include __DIR__ . '/config/database.php';
include __DIR__ . '/layout/header.php';

$sql = "SELECT posts.*, categories.name AS category_name
        FROM posts
        LEFT JOIN categories
        ON posts.category_id = categories.id
        ORDER BY posts.id DESC";

$result = $conn->query($sql);

?>

<h1 class="mb-4">Personal Blog</h1>

<?php while($row = $result->fetch_assoc()): ?>

<div class="card mb-3">
    <div class="card-body">

        <h3>
            <?= htmlspecialchars($row['title']) ?>
        </h3>

        <span class="badge bg-primary">
            <?= htmlspecialchars($row['category_name'] ?? 'Tanpa Kategori') ?>
        </span>

        <p class="mt-2">
            <?= substr(strip_tags($row['content']), 0, 120) ?>
        </p>

        <a href="post.php?id=<?= $row['id'] ?>" class="btn btn-primary">
            Baca Selengkapnya
        </a>

    </div>
</div>

<?php endwhile; ?>

<?php include __DIR__ . '/layout/footer.php'; ?>