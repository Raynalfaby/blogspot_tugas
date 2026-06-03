<?php
include '../config/database.php';
include '../layout/header.php';

$categories = $conn->query("SELECT * FROM categories ORDER BY name ASC");
?>

<h2>Tambah Artikel</h2>

<form action="store.php" method="POST">
    <div class="mb-3">
        <label>Judul</label>
        <input type="text" name="title" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Kategori</label>
        <select name="category_id" class="form-control">
            <option value="">-- Pilih Kategori --</option>
            <?php while($cat = $categories->fetch_assoc()): ?>
                <option value="<?= $cat['id'] ?>">
                    <?= htmlspecialchars($cat['name']) ?>
                </option>
            <?php endwhile; ?>
        </select>
    </div>

    <div class="mb-3">
        <label>Konten</label>
        <textarea name="content" rows="8" class="form-control" required></textarea>
    </div>

    <button class="btn btn-success">Simpan</button>
</form>

<?php include '../layout/footer.php'; ?>