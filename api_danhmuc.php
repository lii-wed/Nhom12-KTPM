<?php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET");

include_once "model/pdo.php";
include_once "model/danhmuc.php";

try {
    $listdm = loadall_danhmuc();
    echo json_encode([
        "success" => true,
        "data" => $listdm
    ]);
} catch (Exception $e) {
    echo json_encode([
        "success" => false,
        "message" => "Lỗi hệ thống: " . $e->getMessage()
    ]);
}
exit();
?>