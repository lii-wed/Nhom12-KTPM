<?php

 include_once "model/pdo.php";
 include_once "model/taikhoan.php";

// 3. Đọc dữ liệu từ Postman
$json_data = file_get_contents('php://input');
$data = json_decode($json_data, true);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($data)) {
    
    $username = $data['username'] ?? '';
    $email    = $data['email'] ?? '';
    $password = $data['password'] ?? '';
    $tel      = $data['tel'] ?? '';
    $hoten    = $data['hoten'] ?? '';   

    // 4. Kiểm tra điều kiện logic
    if (empty($username) || empty($password) || empty($email) || empty($tel) || empty($hoten)) {
        echo json_encode(
    ["success" => false, "message" => "Vui lòng điền đầy đủ thông tin"],
    JSON_UNESCAPED_UNICODE
);
        exit();
    } else if (strlen($password) < 8) {
        echo json_encode(
    ["success" => false, "message" => "Mật khẩu phải ít nhất 8 ký tự"],
    JSON_UNESCAPED_UNICODE
);
        exit();
    } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(
    ["success" => false, "message" => "Email không hợp lệ"],
    JSON_UNESCAPED_UNICODE
);
        exit();
    } else {
        try {
    insert_taikhoan($username, $password, $email, $tel, $hoten);

    echo json_encode([
        "success" => true,
        "message" => "Đăng ký thành công!"
    ], JSON_UNESCAPED_UNICODE);

} catch (Exception $e) {
    echo json_encode([
        "success" => false,
        "message" => "Đăng ký thất bại: " . $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}
exit();
    }
} else {
    echo json_encode(
    ["success" => true, "message" => "Đăng ký thành công!"],
    JSON_UNESCAPED_UNICODE
);
    echo json_encode(
    ["success" => false, "message" => "Phương thức không hợp lệ hoặc dữ liệu trống"],
    JSON_UNESCAPED_UNICODE
);
    exit();    
}
?>