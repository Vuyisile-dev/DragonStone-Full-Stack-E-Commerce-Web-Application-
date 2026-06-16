Create a file api/index.php:
<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

$method = $_SERVER['REQUEST_METHOD'];
$request = explode('/', trim($_SERVER['PATH_INFO'] ?? '', '/'));

$mysqli = new mysqli("localhost", "your_db_user", "your_db_password", "dragonstone");
if ($mysqli->connect_error) {
    http_response_code(500);
    echo json_encode(["error" => "Database connection failed"]);
    exit;
}

// Simple helper to read JSON request body
function getRequestBody() {
    return json_decode(file_get_contents('php://input'), true);
}

// Routing
switch ($request[0] ?? '') {
    case 'products':
        if ($method === 'GET' && !isset($request[1])) {
            getProducts($mysqli);
        } elseif ($method === 'GET' && isset($request[1])) {
            getProduct($mysqli, (int)$request[1]);
        } else {
            http_response_code(405);
            echo json_encode(["error" => "Method not allowed"]);
        }
        break;
    case 'categories':
        if ($method === 'GET') {
            getCategories($mysqli);
        }
        break;
    case 'orders':
        if ($method === 'POST') {
            createOrder($mysqli);
        } elseif ($method === 'GET' && isset($request[1]) && $request[1] === 'my') {
            getMyOrders($mysqli);
        } elseif ($method === 'GET' && isset($request[1])) {
            getOrderDetails($mysqli, (int)$request[1]);
        }
        break;
    default:
        http_response_code(404);
        echo json_encode(["error" => "Not Found"]);
}

$mysqli->close();

function getProducts($mysqli) {
    $sql = "SELECT p.*, c.name as category FROM products p LEFT JOIN categories c ON p.category_id = c.category_id ORDER BY p.created_at DESC";
    $result = $mysqli->query($sql);
    $products = $result->fetch_all(MYSQLI_ASSOC);
    echo json_encode(["products" => $products]);
}

function getProduct($mysqli, $id) {
    $stmt = $mysqli->prepare("SELECT p.*, c.name as category FROM products p LEFT JOIN categories c ON p.category_id = c.category_id WHERE p.product_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $product = $stmt->get_result()->fetch_assoc();
    echo json_encode(["product" => $product]);
}

function getCategories($mysqli) {
    $result = $mysqli->query("SELECT * FROM categories");
    $categories = $result->fetch_all(MYSQLI_ASSOC);
    echo json_encode(["categories" => $categories]);
}

function createOrder($mysqli) {
    $data = getRequestBody();
    $items = $data['items'] ?? [];
    $shipping_address = $mysqli->real_escape_string($data['shipping_address'] ?? '');
    $user_id = $_SERVER['HTTP_X_ENCRYPTED_YW_ID'] ?? 'anonymous';  // Simulated user ID

    $total = 0;
    foreach ($items as $item) {
        $total += $item['unit_price'] * $item['quantity'];
    }

    $stmt = $mysqli->prepare("INSERT INTO orders (user_id, total_amount, shipping_address, status) VALUES (?, ?, ?, 'pending')");
    $stmt->bind_param("sds", $user_id, $total, $shipping_address);
    $stmt->execute();
    $order_id = $mysqli->insert_id;

    $stmt_item = $mysqli->prepare("INSERT INTO order_items (order_id, product_id, quantity, unit_price) VALUES (?, ?, ?, ?)");
    foreach ($items as $item) {
        $stmt_item->bind_param("iiid", $order_id, $item['product_id'], $item['quantity'], $item['unit_price']);
        $stmt_item->execute();
    }

    echo json_encode(["success" => true, "order_id" => $order_id]);
}

function getMyOrders($mysqli) {
    $user_id = $_SERVER['HTTP_X_ENCRYPTED_YW_ID'] ?? 'anonymous';
    $stmt = $mysqli->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
    $stmt->bind_param("s", $user_id);
    $stmt->execute();
    $orders = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    echo json_encode(["orders" => $orders]);
}

function getOrderDetails($mysqli, $order_id) {
    $user_id = $_SERVER['HTTP_X_ENCRYPTED_YW_ID'] ?? 'anonymous';
    $stmt = $mysqli->prepare("SELECT * FROM orders WHERE order_id = ? AND user_id = ?");
    $stmt->bind_param("is", $order_id, $user_id);
    $stmt->execute();
    $order = $stmt->get_result()->fetch_assoc();

    $stmt_items = $mysqli->prepare("
        SELECT oi.*, p.title, p.image 
        FROM order_items oi 
        JOIN products p ON oi.product_id = p.product_id 
        WHERE oi.order_id = ?");
    $stmt_items->bind_param("i", $order_id);
    $stmt_items->execute();
    $items = $stmt_items->get_result()->fetch_all(MYSQLI_ASSOC);

    echo json_encode(["order" => $order, "items" => $items]);
}
?>
<?php
