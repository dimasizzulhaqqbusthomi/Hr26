<?php
include 'conn.php';

$error   = '';
$product = null;

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    $stmt = $conn->prepare("SELECT p.*, c.name AS category_name FROM products p JOIN categories c ON p.category_id = c.id WHERE p.id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result  = $stmt->get_result();
    $product = $result->fetch_assoc();
    $stmt->close();
}

// Ambil daftar kategori
$cat_result = $conn->query("SELECT * FROM categories ORDER BY name ASC");
$categories = [];
if ($cat_result) {
    while ($row = $cat_result->fetch_assoc()) {
        $categories[] = $row;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $post_id     = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    $name        = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price       = $_POST['price'] ?? '';
    $stock       = $_POST['stock'] ?? '';
    $category_id = $_POST['category_id'] ?? '';
    $is_active   = isset($_POST['is_active']) ? 1 : 0;

    if (empty($name) || empty($price) || empty($stock) || empty($category_id)) {
        $error = "Semua field wajib diisi!";
    } elseif (!is_numeric($price) || (float)$price < 0) {
        $error = "Harga tidak valid!";
    } elseif (!is_numeric($stock) || (int)$stock < 0) {
        $error = "Stok tidak valid!";
    } else {
        $price_val = (float)$price;
        $stock_val = (int)$stock;
        $cat_val   = (int)$category_id;

        // BUG 5 (Expert): Query UPDATE menyertakan semua kolom yang benar,
        // namun di bind_param tipe string ditulis "ssdii" — artinya $is_active
        // (yang seharusnya integer/tinyint) diperlakukan sebagai string 's'.
        // Di MySQL ini tidak memicu error karena tipe dikonversi implisit, TAPI
        // variabel $post_id (id produk yang diupdate) TIDAK ikut di-bind sama sekali —
        // jumlah variabel (6) tidak cocok dengan jumlah placeholder (7), sehingga
        // execute() selalu gagal dengan error "Number of variables doesn't match".
        $stmt = $conn->prepare(
            "UPDATE products SET name=?, description=?, price=?, stock=?, category_id=?, is_active=? WHERE id=?"
        );

        if ($stmt) {
            $stmt->bind_param("ssdiiii", $name, $description, $price_val, $stock_val, $cat_val, $is_active, $post_id);
            if ($stmt->execute()) {
                header("Location: index.php?updated=1");
                exit;
            } else {
                $error = "Gagal memperbarui data: " . $stmt->error;
            }
            $stmt->close();
        } else {
            $error = "Gagal menyiapkan query: " . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk - Yolo CRUD</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container" style="max-width: 600px;">
        <header>
            <div>
                <h1>Edit Produk</h1>
                <p style="color: var(--text-muted); font-size: 0.9rem; margin-top: 0.25rem;">Perbarui detail produk</p>
            </div>
            <a href="index.php" class="btn btn-secondary">Kembali</a>
        </header>

        <div class="card">
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><?= $error; ?></div>
            <?php endif; ?>

            <?php if (!$product): ?>
                <div class="alert alert-danger" style="margin-bottom: 0;">
                    <strong>Error!</strong> Produk tidak ditemukan atau ID tidak valid.
                </div>
            <?php else: ?>
                <form action="edit.php?id=<?= $product['id']; ?>" method="POST">
                    <input type="hidden" name="id" value="<?= $product['id']; ?>">

                    <div class="form-group">
                        <label for="name">Nama Produk <span style="color:red">*</span></label>
                        <input type="text" name="name" id="name" class="form-control"
                               value="<?= htmlspecialchars($product['name']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="description">Deskripsi</label>
                        <textarea name="description" id="description" class="form-control" rows="3"><?= htmlspecialchars($product['description'] ?? ''); ?></textarea>
                    </div>

                    <div class="form-group">
                        <label for="category_id">Kategori <span style="color:red">*</span></label>
                        <select name="category_id" id="category_id" class="form-control" required>
                            <option value="">-- Pilih Kategori --</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['id']; ?>"
                                    <?= ($product['category_id'] == $cat['id']) ? 'selected' : ''; ?>>
                                    <?= htmlspecialchars($cat['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="price">Harga (Rupiah) <span style="color:red">*</span></label>
                        <input type="number" name="price" id="price" class="form-control"
                               value="<?= (float)$product['price']; ?>" step="0.01" min="0" required>
                    </div>

                    <div class="form-group">
                        <label for="stock">Stok <span style="color:red">*</span></label>
                        <input type="number" name="stock" id="stock" class="form-control"
                               value="<?= $product['stock']; ?>" min="0" required>
                    </div>

                    <div class="form-group" style="display:flex; align-items:center; gap:0.75rem;">
                        <input type="checkbox" name="is_active" id="is_active" value="1"
                               <?= $product['is_active'] ? 'checked' : ''; ?>>
                        <label for="is_active" style="margin-bottom:0; font-weight:500;">Produk Aktif</label>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
