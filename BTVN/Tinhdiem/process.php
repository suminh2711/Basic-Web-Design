
<?php
session_start();

// Kiểm tra dữ liệu gửi từ form
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Lấy dữ liệu từ form
    $productName = trim($_POST['productName']);
    $productPrice = $_POST['productPrice'];

    // Kiểm tra dữ liệu
    if ($productName != "" && is_numeric($productPrice) && $productPrice > 0) {

        // Khởi tạo mảng nếu chưa có
        if (!isset($_SESSION['products'])) {
            $_SESSION['products'] = [];
        }

        // Thêm sản phẩm vào mảng
        array_push($_SESSION['products'], [
            'name' => $productName,
            'price' => $productPrice
        ]);
    }

    // Quay lại trang index
    header("Location: index.php");
    exit;
}
?>
