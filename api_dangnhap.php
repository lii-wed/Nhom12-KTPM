<?php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");

include_once "model/pdo.php";
include_once "model/taikhoan.php";

$json_data = file_get_contents('php://input');
$data = json_decode($json_data, true);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($data)) {
    $username = $data['username'] ?? '';
    $password = $data['password'] ?? '';

    if (empty($username) || empty($password)) {
        echo json_encode(["success" => false, "message" => "Vui lòng nhập đầy đủ tài khoản và mật khẩu"]);
        exit();
    }

    $checkuser = checkuser($username, $password);
    if (is_array($checkuser)) {
        echo json_encode([
            "success" => true, 
            "message" => "Đăng nhập thành công!",
            "user" => [
                "id" => $checkuser['id'],
                "username" => $checkuser['username'],
                "email" => $checkuser['email']
            ]
        ]);
    } else {
        echo json_encode(["success" => false, "message" => "Sai tài khoản hoặc mật khẩu"]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Dữ liệu không hợp lệ"]);
}
exit();
?>