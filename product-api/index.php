<?php
header("Content-Type: application/json");

$method = $_SERVER['REQUEST_METHOD'];

$products = [
    ["id" => 1, "product" => "Laptop", "price" => 50000],
    ["id" => 2, "product" => "Phone", "price" => 20000]
];

switch($method) {
    case 'GET':
        echo json_encode($products);
        break;

    case 'POST':
        $data = json_decode(file_get_contents("php://input"), true);
        echo json_encode([
            "message" => "Product created",
            "data" => $data
        ]);
        break;

    case 'PUT':
        echo json_encode(["message" => "Product updated"]);
        break;

    case 'DELETE':
        echo json_encode(["message" => "Product deleted"]);
        break;

    default:
        echo json_encode(["message" => "Invalid request"]);
}
?>