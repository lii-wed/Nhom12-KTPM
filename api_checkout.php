<?php
session_start();
require_once "model/pdo.php"; // Gọi file chứa các hàm tương tác CSDL

if (isset($_POST['btn_checkout'])) {
    // 1. Nhận dữ liệu từ form
    $hoten = $_POST['hoten'];
    $sdt = $_POST['sdt'];
    $email = $_POST['email'];
    $diachi = $_POST['diachi'];
    $total = $_POST['total']; 
    $pttt = $_POST['pttt']; // Sẽ nhận giá trị 1 hoặc 3
    $iduser = isset($_SESSION['iduser']) ? $_SESSION['iduser'] : 0; // Lấy từ session hoặc mặc định 0 nếu khách vãng lai
    $ngaydathang = date('Y-m-d');
    $trangthai = 0; // 0 = Chờ xác nhận (Theo CSDL của bạn)

    // 2. INSERT vào bảng `bill` và lấy ID đơn hàng vừa tạo
    $sql_insert_bill = "INSERT INTO bill(iduser, hoten, diachi, sdt, email, pttt, ngaydathang, total, trangthai) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $idbill = pdo_execute_return_lastInsertId($sql_insert_bill, $iduser, $hoten, $diachi, $sdt, $email, $pttt, $ngaydathang, $total, $trangthai);

    // 3. INSERT chi tiết đơn hàng vào bảng `bill_detail`
    // (Ghi chú: Bạn tự dùng vòng lặp foreach giỏ hàng của bạn để insert vào bảng bill_detail tại đây như bình thường)
    
    // Xóa giỏ hàng sau khi đã lưu đơn
    // unset($_SESSION['cart']); 

    // 4. RẼ NHÁNH PHƯƠNG THỨC THANH TOÁN
    if ($pttt == 3) {
        // NẾU CHỌN VNPAY -> TẠO URL VÀ CHUYỂN HƯỚNG
        require_once("vnpay_config.php");

        $vnp_TxnRef = $idbill; // Dùng đúng ID bill vừa tạo
        $vnp_OrderInfo = "Thanh toan don hang #" . $idbill;
        $vnp_OrderType = "billpayment";
        $vnp_Amount = $total * 100; // VNPAY yêu cầu nhân 100
        $vnp_Locale = "vn";
        $vnp_BankCode = "";
        $vnp_IpAddr = $_SERVER['REMOTE_ADDR'];

        $inputData = array(
            "vnp_Version" => "2.1.0",
            "vnp_TmnCode" => $vnp_TmnCode,
            "vnp_Amount" => $vnp_Amount,
            "vnp_Command" => "pay",
            "vnp_CreateDate" => date('YmdHis'),
            "vnp_CurrCode" => "VND",
            "vnp_IpAddr" => $vnp_IpAddr,
            "vnp_Locale" => $vnp_Locale,
            "vnp_OrderInfo" => $vnp_OrderInfo,
            "vnp_OrderType" => $vnp_OrderType,
            "vnp_ReturnUrl" => $vnp_Returnurl,
            "vnp_TxnRef" => $vnp_TxnRef
        );

        ksort($inputData);
        $query = "";
        $i = 0;
        $hashdata = "";
        foreach ($inputData as $key => $value) {
            if ($i == 1) {
                $hashdata .= '&' . urlencode($key) . "=" . urlencode($value);
            } else {
                $hashdata .= urlencode($key) . "=" . urlencode($value);
                $i = 1;
            }
            $query .= urlencode($key) . "=" . urlencode($value) . '&';
        }

        $vnp_Url = $vnp_Url . "?" . $query;
        if (isset($vnp_HashSecret)) {
            $vnpSecureHash = hash_hmac('sha512', $hashdata, $vnp_HashSecret);
            $vnp_Url .= 'vnp_SecureHash=' . $vnpSecureHash;
        }

        header('Location: ' . $vnp_Url);
        exit();

    } else {
        // NẾU CHỌN COD (pttt = 1) -> CHUYỂN ĐẾN TRANG THÀNH CÔNG
        header('Location: index.php?act=order_success'); // Đổi link này theo routing thực tế của bạn
        exit();
    }
}
?>