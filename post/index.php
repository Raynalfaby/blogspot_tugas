<h2>Daftar Artikel</h2>

<a href="create.php" class="btn btn-primary mb-3">+ Tambah Artikel</a>

<table class="table table-bordered">
    <tr>
        <th>No</th>
        <th>Judul</th>
        <th>Kategori</th>
        <th>Aksi</th>
    </tr>

    <?php $no = 1; while($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?= $no++ ?></td><?php
include '../config/database.php';
include '../layout/header.php';

$sql = "SELECT posts.*, categories.name AS category_name
        FROM posts
        LEFT JOIN categories ON posts.category_id = categories.id
        ORDER BY posts.id DESC";

$result = $conn->query($sql);
?>
        <td><?= htmlspecialchars($row['title']) ?></td>
        <td><?= htmlspecialchars($row['category_name'] ?? 'Tanpa Kategori') ?></td>
        <td>
            <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
            <a href="delete.php?id=<?= $row['id'] ?>"
               class="btn btn-danger btn-sm"
               onclick="return confirm('Hapus artikel?')">Hapus</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

<?php include '../layout/footer.php'; ?>