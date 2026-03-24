<?php
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';

if (!is_logged_in() || !is_admin()) {
    $_SESSION['message'] = 'Access denied.';
    header('Location: ../login.php');
    exit;
}

$product_id = $_GET['id'] ?? null;
if (!$product_id) {
    $_SESSION['message'] = 'Product not specified.';
    header('Location: products.php');
    exit;
}

// Fetch product
$product = db_fetch_row("SELECT * FROM products WHERE id = ?", [$product_id]);
if (!$product) {
    $_SESSION['message'] = 'Product not found.';
    header('Location: products.php');
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $price = floatval($_POST['price']);
    $stock = intval($_POST['stock']);
    $category_id = intval($_POST['category_id']);
    $description = $_POST['description'];
    $is_new = isset($_POST['is_new']) ? 1 : 0;
    $is_sale = isset($_POST['is_sale']) ? 1 : 0;

    // Handle image upload
    if ($_FILES['image']['name']) {
        $target_dir = "../assets/images/products/";
        $filename = basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $filename;
        move_uploaded_file($_FILES["image"]["tmp_name"], $target_file);
        $image = $filename;
    } else {
        $image = $product['image'];
    }

    // Update query
    $query = "UPDATE products SET name = ?, price = ?, stock = ?, category_id = ?, description = ?, image = ?, is_new = ?, is_sale = ? WHERE id = ?";
    $params = [$name, $price, $stock, $category_id, $description, $image, $is_new, $is_sale, $product_id];
    db_update($query, $params);

    $_SESSION['message'] = 'Product updated successfully.';
    header('Location: products.php');
    exit;
}

// Get categories
$categories = db_fetch_all("SELECT * FROM categories");

require_once 'includes/header.php';
?>

<div class="admin-content">
    <h2>Edit Product</h2>

    <form method="POST" enctype="multipart/form-data" class="admin-form">
        <label>Name:</label>
        <input type="text" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required>

        <label>Price:</label>
        <input type="number" step="0.01" name="price" value="<?php echo $product['price']; ?>" required>

        <label>Stock:</label>
        <input type="number" name="stock" value="<?php echo $product['stock']; ?>" required>

        <label>Category:</label>
        <select name="category_id" required>
            <?php foreach ($categories as $cat): ?>
                <option value="<?php echo $cat['id']; ?>" <?php if ($product['category_id'] == $cat['id']) echo 'selected'; ?>>
                    <?php echo $cat['name']; ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Description:</label>
        <textarea name="description" required><?php echo htmlspecialchars($product['description']); ?></textarea>

        <label>Image:</label>
        <input type="file" name="image">
        <p>Current Image: <img src="../assets/images/products/<?php echo $product['image']; ?>" width="80"></p>

        <label><input type="checkbox" name="is_new" <?php if ($product['is_new']) echo 'checked'; ?>> New</label>
        <label><input type="checkbox" name="is_sale" <?php if ($product['is_sale']) echo 'checked'; ?>> On Sale</label>

        <button type="submit" class="btn btn-primary">Update Product</button>
    </form>
</div>

<?php require_once 'includes/footer.php'; ?>