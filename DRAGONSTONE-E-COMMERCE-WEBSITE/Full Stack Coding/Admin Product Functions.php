<function createProduct($mysqli) {
          $data = json_decode(file_get_contents('php://input'), true);
          $stmt = $mysqli->prepare("INSERT INTO products (title, description, price, stock, category_id, carbon_kg, image) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssdiiis", $data['title'], $data['description'], $data['price'], $data['stock'], $data['category_id'], $data['carbon_kg'], $data['image']);
    $stmt->execute();
    echo json_encode(["success" => true, "product_id" => $mysqli->insert_id]);
    }

    function updateProduct($mysqli, $id) {
    $data = json_decode(file_get_contents('php://input'), true);
    $stmt = $mysqli->prepare("UPDATE products SET title=?, description=?, price=?, stock=?, category_id=?, carbon_kg=?, image=? WHERE product_id=?");
    $stmt->bind_param("ssdiiisi", $data['title'], $data['description'], $data['price'], $data['stock'], $data['category_id'], $data['carbon_kg'], $data['image'], $id);
    $stmt->execute();
    echo json_encode(["success" => true]);
    }

    function deleteProduct($mysqli, $id) {
    $stmt = $mysqli->prepare("DELETE FROM products WHERE product_id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    echo json_encode(["success" => true]);
    }
    ?php
