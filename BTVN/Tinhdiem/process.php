
<?php
session_start();

// Khởi tạo mảng sản phẩm nếu chưa tồn tại
if (!isset($_SESSION['products'])) {
    $_SESSION['products'] = [];
}

// Kiểm tra dữ liệu gửi từ form
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Lấy hành động
    $action = $_POST['action'];

    // Lấy tên và giá sản phẩm
    if ($action == "add" || $action == "edit") {

        $productName = trim($_POST['productName']);
        $productPrice = $_POST['productPrice'];

        // Kiểm tra dữ liệu
        if ($productName == "" || !is_numeric($productPrice) || $productPrice <= 0) {
            header("Location: index.php");
            exit;
        }
    }

    // 1. THÊM SẢN PHẨM
    if ($action == "add") {

        array_push($_SESSION['products'], [
            'name' => $productName,
            'price' => $productPrice
        ]);
    }

    // 2. SỬA SẢN PHẨM
    if ($action == "edit") {

        $id = $_POST['id'];

        if (isset($_SESSION['products'][$id])) {

            $_SESSION['products'][$id] = [
                'name' => $productName,
                'price' => $productPrice
            ];
        }
    }

    // 3. XÓA SẢN PHẨM
    if ($action == "delete") {

        $id = $_POST['id'];

        if (isset($_SESSION['products'][$id])) {

            unset($_SESSION['products'][$id]);

            // Sắp xếp lại vị trí các phần tử trong mảng
            $_SESSION['products'] = array_values($_SESSION['products']);
        }
    }

    // Quay lại trang chính
    header("Location: index.php");
    exit;
}
?>
