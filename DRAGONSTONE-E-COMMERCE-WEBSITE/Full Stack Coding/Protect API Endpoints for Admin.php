session_start();

function requireAdmin() {
    if (empty($_SESSION['is_admin'])) {
        http_response_code(403);
        echo json_encode(["error" => "Forbidden: Admin access required"]);
        exit;
    }
}
function requireLogin() {
    if (empty($_SESSION['user_id'])) {
        http_response_code(401);
        echo json_encode(["error" => "Unauthorized: Login required"]);
        exit;
    }
}

case 'admin':
    if (empty($request[1])) {
        http_response_code(400);
        echo json_encode(["error" => "Missing admin action"]);
        exit;
    }
    $action = $request[1];
    requireAdmin();  // Secure admin routes here

    if ($action === 'products') {
        if ($method === 'GET') {
            getProducts($mysqli);
        } elseif ($method === 'POST') {
            createProduct($mysqli);
        } elseif (in_array($method, ['PUT', 'DELETE']) && isset($request[2])) {
            $productId = (int)$request[2];
            if ($method === 'PUT') updateProduct($mysqli, $productId);
            elseif ($method === 'DELETE') deleteProduct($mysqli, $productId);
        } else {
            http_response_code(405);
            echo json_encode(["error" => "Method not allowed"]);
        }
    } elseif ($action === 'orders') {
        // Similar admin order management
    }
    break;
php
