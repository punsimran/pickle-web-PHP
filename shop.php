<?php
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/functions.php';
require_once 'includes/header.php';

// Get filter parameters
$category_id = isset($_GET['category']) ? intval($_GET['category']) : null;
$search = isset($_GET['search']) ? sanitize_input($_GET['search']) : null;
$sort = isset($_GET['sort']) ? sanitize_input($_GET['sort']) : 'name';
$order = isset($_GET['order']) ? sanitize_input($_GET['order']) : 'ASC';
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$items_per_page = 12;
$offset = ($page - 1) * $items_per_page;

// Get price filters (optional enhancement — not yet used in query)
$min_price = isset($_GET['min_price']) ? floatval($_GET['min_price']) : null;
$max_price = isset($_GET['max_price']) ? floatval($_GET['max_price']) : null;

// Count total products
$count_params = [];
$count_types = '';
$count_sql = "SELECT COUNT(*) as total FROM products WHERE 1=1";

if ($category_id) {
    $count_sql .= " AND category_id = ?";
    $count_params[] = $category_id;
    $count_types .= 'i';
}

if ($search) {
    $count_sql .= " AND (name LIKE ? OR description LIKE ?)";
    $search_term = "%$search%";
    $count_params[] = $search_term;
    $count_params[] = $search_term;
    $count_types .= 'ss';
}

$count_result = db_query($count_sql, $count_params, $count_types);
$count_row = mysqli_fetch_assoc($count_result);
$total_products = $count_row['total'] ?? 0;

// Fetch products
$products = get_products($category_id, $search, $sort, $order, $items_per_page, $offset);

// Get category name
$category_name = '';
if ($category_id) {
    $category_result = db_query("SELECT name FROM categories WHERE id = ?", [$category_id], 'i');
    $category_data = mysqli_fetch_assoc($category_result);
    $category_name = $category_data['name'] ?? '';
}

// Build pagination URL
$url_params = [];
if ($category_id) $url_params[] = "category=$category_id";
if ($search) $url_params[] = "search=" . urlencode($search);
if ($sort && $sort !== 'name') $url_params[] = "sort=$sort";
if ($order && $order !== 'ASC') $url_params[] = "order=$order";
$url_params[] = "page=%d";
$url_pattern = 'shop.php?' . implode('&', $url_params);
?>

<main class="container">
    <div class="shop-header">
        <h1>
            <?php if ($category_name): ?>
                <?php echo htmlspecialchars($category_name); ?> Pickles
            <?php elseif ($search): ?>
                Search Results for "<?php echo htmlspecialchars($search); ?>"
            <?php else: ?>
                All Pickles
            <?php endif; ?>
        </h1>
        
        <?php if ($total_products > 0): ?>
            <p><?php echo $total_products; ?> pickle products found</p>
        <?php endif; ?>
    </div>
    
    <div class="shop-layout">
        <aside class="shop-sidebar">
            <div class="sidebar-block">
                <h3>Pickle Categories</h3>
                <ul class="category-list">
                    <li class="<?php echo !$category_id ? 'active' : ''; ?>">
                        <a href="shop.php">All Categories</a>
                    </li>
                    <?php
                    foreach (get_categories() as $cat) {
                        $active_class = ($category_id == $cat['id']) ? 'active' : '';
                        echo '<li class="' . $active_class . '">';
                        echo '<a href="shop.php?category=' . $cat['id'] . '">' . htmlspecialchars($cat['name']) . '</a>';
                        echo '</li>';
                    }
                    ?>
                </ul>
            </div>

            <div class="sidebar-block">
                <h3>Filter by Price</h3>
                <form method="GET" class="price-filter">
                    <?php if ($category_id): ?>
                        <input type="hidden" name="category" value="<?php echo $category_id; ?>">
                    <?php endif; ?>
                    <?php if ($search): ?>
                        <input type="hidden" name="search" value="<?php echo htmlspecialchars($search); ?>">
                    <?php endif; ?>
                    
                    <div class="price-inputs">
                        <input type="number" name="min_price" placeholder="Min" min="0" 
                               value="<?php echo $min_price ?? ''; ?>">
                        <span>to</span>
                        <input type="number" name="max_price" placeholder="Max" min="0" 
                               value="<?php echo $max_price ?? ''; ?>">
                    </div>
                    <button type="submit" class="btn btn-sm btn-primary">Apply</button>
                </form>
            </div>
        </aside>
        
        <div class="shop-content">
            <div class="shop-toolbar">
                <div class="sort-options">
                    <label for="sort">Sort by:</label>
                    <select id="sort" onchange="window.location.href=this.value">
                        <?php
                        $sort_options = [
                            'price-asc' => 'Price (Low to High)',
                            'price-desc' => 'Price (High to Low)',
                            'date-desc' => 'Newest First',
                            'date-asc' => 'Oldest First'
                        ];
                        $current_sort = $sort . '-' . strtolower($order);
                        
                        foreach ($sort_options as $value => $label) {
                            list($s, $o) = explode('-', $value);
                            $url = 'shop.php?';
                            if ($category_id) $url .= "category=$category_id&";
                            if ($search) $url .= "search=" . urlencode($search) . "&";
                            $url .= "sort=$s&order=" . strtoupper($o);
                            $selected = ($current_sort == $value) ? 'selected' : '';
                            echo "<option value=\"$url\" $selected>$label</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="view-options">
                    <button class="view-btn grid active"><i class="fas fa-th"></i></button>
                    <button class="view-btn list"><i class="fas fa-list"></i></button>
                </div>
            </div>

            <?php if (empty($products)): ?>
                <div class="no-products">
                    <p>No pickles found.</p>
                    <?php if ($search || $category_id): ?>
                        <p>Try adjusting your search or filter criteria.</p>
                        <a href="shop.php" class="btn btn-primary">View All Pickles</a>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div class="products-grid view-grid">
                    <?php foreach ($products as $product): ?>
                        <?php include 'includes/product-card.php'; ?>
                    <?php endforeach; ?>
                </div>

                <?php if ($total_products > $items_per_page): ?>
                    <?php echo paginate($total_products, $items_per_page, $page, $url_pattern); ?>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php require_once 'includes/footer.php'; ?>