<?php
include '../config/database.php';
include '../layout/header.php';

$id = (int) $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM posts WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$post = $stmt->get_result()->fetch_assoc();

$categories = $conn->query("SELECT * FROM categories ORDER BY name ASC");
?>

<h2>Edit Artikel</h2>

<form action="update.php" method="POST">
    <input type="hidden" name="id" value="<?= $post['id'] ?>">

    <div class="mb-3">
        <label>Judul</label>
        <input type="text" name="title" class="form-control"
               value="<?= htmlspecialchars($post['title']) ?>" required>
    </div>

    <div class="mb-3">
        <label>Kategori</label>
        <select name="category_id" class="form-control">
            <option value="">-- Pilih Kategori --</option>
            <?php while($cat = $categories->fetch_assoc()): ?>
                <option value="<?= $cat['id'] ?>"
                    <?= $cat['id'] == $post['category_id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($cat['name']) ?>
                </option>
            <?php endwhile; ?>
        </select>
    </div>

    <div class="mb-3">
        <label>Konten</label>
        <textarea name="content" rows="8" class="form-control" required><?= htmlspecialchars($post['content']) ?></textarea>
    </div>

    <button class="btn btn-primary">Update</button>
</form>

<?php include '../layout/footer.php'; ?>