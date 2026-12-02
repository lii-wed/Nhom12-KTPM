<?php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");

include_once "model/pdo.php";
include_once "model/cart.php";

$json_data = file_get_contents('php://input');
$data = json_decode($json_data, true);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($data)) {
    $iduser  = intval($data['iduser'] ?? 0);
    $id      = $data['id'] ?? '';
    $img     = $data['img'] ?? '';
    $name    = $data['name'] ?? '';
    $price   = $data['price'] ?? 0;
    $soluong = intval($data['soluong'] ?? 1);

    if ($iduser == 0 || empty($id) || empty($name)) {
        echo json_encode(["success" => false, "message" => "Thiếu thông tin sản phẩm hoặc người dùng"]);
        exit();
    }

    $thanhtien = $price * $soluong;
    $idbill = 0;

    try {
        insert_cart($iduser, $id, $img, $name, $price, $soluong, $thanhtien, $idbill);
        echo json_encode(["success" => true, "message" => "Đã thêm sản phẩm vào giỏ hàng thành công!"]);
    } catch (Exception $e) {
        echo json_encode(["success" => false, "message" => "Không thể thêm vào giỏ hàng: " . $e->getMessage()]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Yêu cầu không hợp lệ"]);
}
exit();
?>