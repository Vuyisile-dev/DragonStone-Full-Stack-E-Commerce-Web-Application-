<<?php
/****************************************************
 * Secure Product App - Single PHP File
 * Combines db.php, product_list.php, admin_products_crud.php
 ****************************************************/

// === Database Connection ===
$host = 'localhost';  // Update for production
$db   = 'dragonstone';
$user = 'dbuser';
$pass = 'dbpass';
$dsn  = "mysql:host=$host;dbname=$db;charset=utf8mb4";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (Exception $e) {
    error_log($e->getMessage());
    exit('Database connection error.');
}

// === Handle Product Creation (Admin) ===
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title    = trim($_POST['title'] ?? '');
    $desc     = trim($_POST['description'] ?? '');
    $price    = floatval($_POST['price'] ?? 0);
    $stock    = intval($_POST['stock'] ?? 0);
    $category = intval($_POST['category_id'] ?? 0);
    $carbon   = floatval($_POST['carbon_kg'] ?? 0);

    if ($title && $price > 0) {
        $sql = "INSERT INTO products (title, description, price, stock, category_id, carbon_kg)
                VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$title, $desc, $price, $stock, $category, $carbon]);
        $message = "Product added successfully.";
    } else {
        $message = "Please provide a valid title and price.";
    }
}

// === Fetch Products ===
$stmt = $pdo->query("
    SELECT p.product_id, p.title, p.price, p.stock, p.carbon_kg, c.name AS category, p.image
    FROM products p
    LEFT JOIN categories c ON p.category_id = c.category_id
    ORDER BY p.title
");
$products = $stmt->fetchAll();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Products - Dragonstone</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container py-4">
    <h1 class="mb-4">Product List</h1>

    <?php if (!empty($message)): ?>
        <div class="alert alert-info"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <div class="row">
        <?php foreach ($products as $p): ?>
            <div class="col-12 col-md-4 mb-4">
                <div class="card h-100">
                    <img src="<?= htmlspecialchars($p['image'] ?? 'placeholder.jpg') ?>" class="card-img-top" alt="Product Image">
                    <div class="card-body">
                        <h5 class="card-title"><?= htmlspecialchars($p['title']) ?></h5>
                        <p class="card-text">Price: R <?= number_format($p['price'], 2) ?></p>
                        <p class="card-text">
                            <small>Stock: <?= intval($p['stock']) ?> | CO₂: <?= number_format($p['carbon_kg'], 2) ?> kg</small>
                        </p>
                        <p class="card-text text-muted">
                            <small>Category: <?= htmlspecialchars($p['category'] ?? 'Uncategorized') ?></small>
                        </p>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <hr class="my-5">

    <h2>Add New Product</h2>
    <form method="post" class="row g-3 mt-3">
        <div class="col-md-6">
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-control" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Category ID</label>
            <input type="number" name="category_id" class="form-control" min="0">
        </div>
        <div class="col-md-4">
            <label class="form-label">Price (R)</label>
            <input type="number" step="0.01" name="price" class="form-control" required>
        </div>
        <div class="col-md-4">
            <label class="form-label">Stock</label>
            <input type="number" name="stock" class="form-control" min="0">
        </div>
        <div class="col-md-4">
            <label class="form-label">Carbon (kg)</label>
            <input type="number" step="0.01" name="carbon_kg" class="form-control">
        </div>
        <div class="col-12">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="3"></textarea>
        </div>
        <div class="col-12">
            <button class="btn btn-success">Add Product</button>
        </div>
    </form>
</div>

</body>
</html>
?php
