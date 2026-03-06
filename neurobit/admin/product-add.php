<?php
require_once '../config.php';

// Check if admin
if (!isAdmin()) {
    setFlashMessage('error', 'Access denied');
    redirect('../index.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $description = $_POST['description'] ?? '';
    $price = $_POST['price'] ?? 0;
    $category = $_POST['category'] ?? '';
    $stock = $_POST['stock'] ?? 0;
    $featured = isset($_POST['featured']) ? 1 : 0;
    
    // Handle image upload
    $image = 'placeholder.jpg';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = '../img/';
        $fileName = time() . '_' . basename($_FILES['image']['name']);
        $uploadFile = $uploadDir . $fileName;
        
        if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadFile)) {
            $image = $fileName;
        }
    }
    
    if (empty($name) || empty($price) || empty($category)) {
        $error = 'Please fill in all required fields';
    } else {
        $stmt = $pdo->prepare("
            INSERT INTO products (name, description, price, category, image, stock, featured) 
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([$name, $description, $price, $category, $image, $stock, $featured]);
        
        setFlashMessage('success', 'Product added successfully');
        redirect('products.php');
    }
}

// Get categories for dropdown
$stmt = $pdo->query("SELECT DISTINCT category FROM products ORDER BY category");
$categories = $stmt->fetchAll(PDO::FETCH_COLUMN);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product - NeuroBit Labs Admin</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="admin-layout">
        <!-- Sidebar -->
        <aside class="admin-sidebar">
            <a href="../index.php" class="logo">
                <i class="fas fa-microchip"></i> NeuroBit Labs
            </a>
            
            <ul class="admin-nav">
                <li><a href="index.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                <li><a href="products.php" class="active"><i class="fas fa-box"></i> Products</a></li>
                <li><a href="orders.php"><i class="fas fa-shopping-bag"></i> Orders</a></li>
                <li><a href="../index.php"><i class="fas fa-arrow-left"></i> Back to Site</a></li>
                <li><a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </aside>
        
        <!-- Main Content -->
        <main class="admin-main">
            <div class="admin-header">
                <h1><i class="fas fa-plus"></i> Add Product</h1>
            </div>
            
            <?php if ($error): ?>
            <div class="flash-message flash-error" style="margin-bottom: 20px;">
                <?php echo $error; ?>
            </div>
            <?php endif; ?>
            
            <div class="checkout-form">
                <form method="POST" action="" enctype="multipart/form-data">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="name">Product Name *</label>
                            <input type="text" id="name" name="name" required placeholder="Enter product name">
                        </div>
                        <div class="form-group">
                            <label for="category">Category *</label>
                            <select id="category" name="category" required>
                                <option value="">Select Category</option>
                                <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo htmlspecialchars($cat); ?>"><?php echo htmlspecialchars($cat); ?></option>
                                <?php endforeach; ?>
                                <option value="new">+ Add New Category</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-row" id="new-category-row" style="display: none;">
                        <div class="form-group">
                            <label for="new_category">New Category Name</label>
                            <input type="text" id="new_category" name="new_category" placeholder="Enter new category name">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="price">Price (₱) *</label>
                            <input type="number" id="price" name="price" required min="0" step="0.01" placeholder="0.00">
                        </div>
                        <div class="form-group">
                            <label for="stock">Stock Quantity *</label>
                            <input type="number" id="stock" name="stock" required min="0" placeholder="0">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" rows="4" placeholder="Enter product description"></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="image">Product Image</label>
                        <input type="file" id="image" name="image" accept="image/*">
                        <p style="font-size: 13px; color: var(--text-muted); margin-top: 8px;">Recommended size: 800x800px. Max file size: 2MB</p>
                    </div>
                    
                    <div class="form-group">
                        <label style="display: flex; align-items: center; gap: 10px; cursor: pointer;">
                            <input type="checkbox" name="featured" value="1" style="width: auto;">
                            <span>Featured Product (show on homepage)</span>
                        </label>
                    </div>
                    
                    <div style="display: flex; gap: 16px;">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-save"></i> Save Product
                        </button>
                        <a href="products.php" class="btn btn-outline btn-lg">Cancel</a>
                    </div>
                </form>
            </div>
        </main>
    </div>

    <script>
    document.getElementById('category').addEventListener('change', function() {
        const newCategoryRow = document.getElementById('new-category-row');
        if (this.value === 'new') {
            newCategoryRow.style.display = 'block';
            this.name = 'category_select';
            document.getElementById('new_category').name = 'category';
            document.getElementById('new_category').required = true;
        } else {
            newCategoryRow.style.display = 'none';
            this.name = 'category';
            document.getElementById('new_category').name = 'new_category';
            document.getElementById('new_category').required = false;
        }
    });
    </script>
</body>
</html>
