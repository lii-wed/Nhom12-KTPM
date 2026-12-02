<?php
require_once("vnpay_config.php");
require_once "model/pdo.php"; // Gọi PDO để có thể UPDATE database

$vnp_SecureHash = $_GET['vnp_SecureHash'];
$inputData = array();
foreach ($_GET as $key => $value) {
    if (substr($key, 0, 4) == "vnp_") {
        $inputData[$key] = $value;
    }
}

unset($inputData['vnp_SecureHash']);
ksort($inputData);
$i = 0;
$hashData = "";
foreach ($inputData as $key => $value) {
    if ($i == 1) {
        $hashData = $hashData . '&' . urlencode($key) . "=" . urlencode($value);
    } else {
        $hashData = $hashData . urlencode($key) . "=" . urlencode($value);
        $i = 1;
    }
}
$secureHash = hash_hmac('sha512', $hashData, $vnp_HashSecret);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Kết quả thanh toán</title>
    <style>
        body { font-family: Arial; text-align: center; padding-top: 50px; }
        .box { border: 1px solid #ccc; padding: 30px; width: 500px; margin: 0 auto; border-radius: 10px;}
    </style>
</head>
<body>
    <div class="box">
        <?php
        if ($secureHash == $vnp_SecureHash) {
            $idbill = $_GET['vnp_TxnRef']; 

            if ($_GET['vnp_ResponseCode'] == '00') {
                // Thành công: Đơn hàng vẫn giữ nguyên trạng thái 0 (Chờ xác nhận)
                echo "<h2 style='color: green;'>GIAO DỊCH THÀNH CÔNG!</h2>";
                echo "<p>Cảm ơn bạn đã mua sắm. Mã đơn hàng của bạn là: <strong>#$idbill</strong></p>";
                echo "<p>Số tiền đã thanh toán: <strong>" . number_format($_GET['vnp_Amount']/100) . " VNĐ</strong></p>";
            } else {
                // Thất bại hoặc Hủy: Cập nhật CSDL trạng thái = 6 (Hủy đơn)
                $sql_update = "UPDATE bill SET trangthai = 6 WHERE id = ?";
                pdo_execute($sql_update, $idbill);

                echo "<h2 style='color: red;'>GIAO DỊCH THẤT BẠI HOẶC BỊ HỦY!</h2>";
                echo "<p>Đơn hàng <strong>#$idbill</strong> của bạn đã bị hủy do quá trình thanh toán không hoàn tất.</p>";
                echo "<p>Mã lỗi VNPAY: " . $_GET['vnp_ResponseCode'] . "</p>";
            }
        } else {
            echo "<h2 style='color: red;'>CHỮ KÝ KHÔNG HỢP LỆ!</h2>";
            echo "<p>Cảnh báo: Dữ liệu giao dịch có thể đã bị can thiệp trái phép.</p>";
        }
        ?>
        <br>
        <a href="index.php" style="padding: 10px 20px; background: #007bff; color: #fff; text-decoration: none; border-radius: 5px;">Về Trang Chủ</a>
    </div>
</body>
</html>