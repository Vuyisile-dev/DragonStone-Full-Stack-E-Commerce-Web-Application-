<<?php
session_start();
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");

$mysqli = new mysqli("localhost", "your_db_user", "your_db_password", "dragonstone");
if ($mysqli->connect_error) {
    http_response_code(500);
    echo json_encode(["error" => "Database connection failed"]);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];
$path = $_SERVER['PATH_INFO'] ?? '';

if ($method === 'POST' && $path === '/login') {
    $data = json_decode(file_get_contents('php://input'), true);
    $username = $mysqli->real_escape_string($data['username'] ?? '');
    $password = $data['password'] ?? '';

    $stmt = $mysqli->prepare("SELECT user_id, password_hash, display_name, is_admin FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if ($user && password_verify($password, $user['password_hash'])) {
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['username'] = $username;
        $_SESSION['display_name'] = $user['display_name'];
        $_SESSION['is_admin'] = (bool)$user['is_admin'];

        echo json_encode([
            "success" => true,
            "user" => [
                "user_id" => $user['user_id'],
                "username" => $username,
                "display_name" => $user['display_name'],
                "is_admin" => (bool)$user['is_admin']
            ]
        ]);
    } else {
        http_response_code(401);
        echo json_encode(["error" => "Invalid credentials"]);
    }
} elseif ($method === 'POST' && $path === '/logout') {
    session_destroy();
    echo json_encode(["success" => true]);
} elseif ($method === 'GET' && $path === '/me') {
    if (isset($_SESSION['user_id'])) {
        echo json_encode([
            "user_id" => $_SESSION['user_id'],
            "username" => $_SESSION['username'],
            "display_name" => $_SESSION['display_name'],
            "is_admin" => $_SESSION['is_admin'],
        ]);
    } else {
        http_response_code(401);
        echo json_encode(["error" => "Not logged in"]);
    }
} else {
    http_response_code(404);
    echo json_encode(["error" => "Not Found"]);
}
$mysqli->close();
?php
