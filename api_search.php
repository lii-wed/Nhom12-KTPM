<?php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");

include_once "model/pdo.php";
include_once "model/sanpham.php";

// Đọc dữ liệu JSON gửi từ Postman Body
$json_data = file_get_contents('php://input');
$data = json_decode($json_data, true);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($data)) {
    // Lấy từ khóa tìm kiếm (Ví dụ: "iphone", "samsung")
    $keyword = $data['keyword'] ?? '';

    // Kiểm tra nếu người dùng bấm tìm kiếm nhưng không nhập chữ nào
    if (trim($keyword) === '') {
        echo json_encode([
            "success" => false, 
            "message" => "Vui lòng nhập từ khóa để tìm kiếm"
        ]);
        exit();
    }

    try {
        // Gọi hàm loadall_sanpham với tham số truyền vào là $keyword 
        // (Khớp với logic dòng 34 trong file index.php tổng của bạn)
        $result = search_sanpham($keyword);
        if (!empty($result)) {
            echo json_encode([
                "success" => true,
                "message" => "Tìm thấy " . count($result) . " sản phẩm phù hợp.",
                "data" => $result
            ]);
        } else {
            echo json_encode([
                "success" => true,
                "message" => "Không tìm thấy sản phẩm nào khớp với từ khóa: " . $keyword,
                "data" => []
            ]);
        }
    } catch (Exception $e) {
        echo json_encode([
            "success" => false,
            "message" => "Lỗi hệ thống khi tìm kiếm: " . $e->getMessage()
        ]);
    }
} else {
    echo json_encode([
        "success" => false, 
        "message" => "Yêu cầu không hợp lệ hoặc dữ liệu trống"
    ]);
}
exit();
?>