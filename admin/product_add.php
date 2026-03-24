<?php
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';

if (!is_logged_in() || !is_admin()) {
    $_SESSION['message'] = 'Access denied.';
    header('Location: ../login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $price = floatval($_POST['price']);
    $stock = intval($_POST['stock']);
    $category_id = intval($_POST['category_id']);
    $description = $_POST['description'];
    $is_new = isset($_POST['is_new']) ? 1 : 0;
    $is_sale = isset($_POST['is_sale']) ? 1 : 0;

    // Image upload
    $image = '';
    if ($_FILES['image']['name']) {
        $target_dir = "../assets/images/products/";
        $filename = basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $filename;
        move_uploaded_file($_FILES["image"]["tmp_name"], $target_file);
        $image = $filename;
    }

    // Insert query
    $query = "INSERT INTO products (name, price, stock, category_id, description, image, is_new, is_sale) 
              VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $params = [$name, $price, $stock, $category_id, $description, $image, $is_new, $is_sale];
    db_insert($query, $params);

    $_SESSION['message'] = 'New pickle product added!';
    header('Location: products.php');
    exit;
}

$categories = db_fetch_all("SELECT * FROM categories");
require_once 'includes/header.php';
?>

<div class="admin-content">
    <h2>Add New Pickle Product</h2>

    <form method="POST" enctype="multipart/form-data" class="admin-form">
        <label>Name:</label>
        <input type="text" name="name" required>

        <label>Price:</label>
        <input type="number" step="0.01" name="price" required>

        <label>Stock:</label>
        <input type="number" name="stock" required>

        <label>Category:</label>
        <select name="category_id" required>
            <?php foreach ($categories as $cat): ?>
                <option value="<?php echo $cat['id']; ?>"><?php echo $cat['name']; ?></option>
            <?php endforeach; ?>
        </select>

        <label>Description:</label>
        <textarea name="description" required></textarea>

        <label>Image:</label>
        <input type="file" name="image">

        <label><input type="checkbox" name="is_new"> New</label>
        <label><input type="checkbox" name="is_sale"> On Sale</label>

        <button type="submit" class="btn btn-primary">Add Product</button>
    </form>
</div>

<?php require_once 'includes/footer.php'; ?>