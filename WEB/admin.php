<?php
session_start();

if (!isset($_SESSION['sanpham'])) {
    $_SESSION['sanpham'] = [
        [
            "ten" => "Áo dài thêu họa tiết vtc",
            "gia" => 122000,
            "hinh" => "images/aodai1.jpg"
        ],
        [
            "ten" => "Áo dài truyền thống",
            "gia" => 400000,
            "hinh" => "images/aodai2.jpg"
        ],
        [
            "ten" => "Áo dài",
            "gia" => 350000,
            "hinh" => "images/aodai3.jpg"
        ],
        [
            "ten" => "Áo dài hiện đại",
            "gia" => 564000,
            "hinh" => "images/aodai4.jpg"
        ]
    ];
}

// Thêm sản phẩm
if (isset($_POST['them'])) {
    $ten = trim($_POST['ten']);
    $gia = $_POST['gia'];
    $hinh = trim($_POST['hinh']);

    if ($ten != "" && is_numeric($gia) && $gia >= 0 && $hinh != "") {
        $_SESSION['sanpham'][] = [
            "ten" => $ten,
            "gia" => (float)$gia,
            "hinh" => $hinh
        ];
    }

    header("Location: admin.php");
    exit();
}

// Sửa sản phẩm
if (isset($_POST['sua'])) {
    $id = $_POST['id'];
    $ten = trim($_POST['ten']);
    $gia = $_POST['gia'];
    $hinh = trim($_POST['hinh']);

    if (isset($_SESSION['sanpham'][$id]) &&
        $ten != "" && is_numeric($gia) && $gia >= 0 && $hinh != "") {

        $_SESSION['sanpham'][$id] = [
            "ten" => $ten,
            "gia" => (float)$gia,
            "hinh" => $hinh
        ];
    }

    header("Location: admin.php");
    exit();
}

// Xóa sản phẩm
if (isset($_GET['xoa'])) {
    $id = $_GET['xoa'];

    if (isset($_SESSION['sanpham'][$id])) {
        unset($_SESSION['sanpham'][$id]);
        $_SESSION['sanpham'] = array_values($_SESSION['sanpham']);
    }

    header("Location: admin.php");
    exit();
}

// Lấy sản phẩm cần sửa
$spSua = null;

if (isset($_GET['sua'])) {
    $id = $_GET['sua'];

    if (isset($_SESSION['sanpham'][$id])) {
        $spSua = $_SESSION['sanpham'][$id];
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý sản phẩm</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #fff4f6;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 1000px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 12px;
        }

        h2 {
            text-align: center;
            color: #b83265;
        }

        form {
            margin-bottom: 25px;
            padding: 20px;
            background: #fff0f4;
            border-radius: 10px;
        }

        input {
            width: 100%;
            padding: 10px;
            margin: 8px 0 15px;
            border: 1px solid #ddd;
            border-radius: 6px;
        }

        button {
            background: #d94f83;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        button:hover {
            background: #b83265;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: center;
        }

        th {
            background: #f7c6d8;
        }

        td img {
            width: 70px;
            height: 85px;
            object-fit: cover;
        }

        a {
            text-decoration: none;
            color: #b83265;
            margin: 5px;
        }

        .delete {
            color: red;
        }
    </style>
</head>

<body>
<div class="container">

    <h2>QUẢN LÝ SẢN PHẨM</h2>

    <h3><?php echo $spSua ? "Sửa sản phẩm" : "Thêm sản phẩm"; ?></h3>

    <form method="POST" action="admin.php">

        <?php if ($spSua): ?>
            <input type="hidden" name="id"
                   value="<?php echo htmlspecialchars($_GET['sua']); ?>">
        <?php endif; ?>

        <label>Tên sản phẩm:</label>
        <input type="text" name="ten" required
               value="<?php echo htmlspecialchars($spSua['ten'] ?? ''); ?>">

        <label>Giá sản phẩm:</label>
        <input type="number" name="gia" min="0" required
               value="<?php echo htmlspecialchars($spSua['gia'] ?? ''); ?>">

        <label>Hình ảnh:</label>
        <input type="text" name="hinh" required
               placeholder="images/aodai1.jpg"
               value="<?php echo htmlspecialchars($spSua['hinh'] ?? ''); ?>">

        <?php if ($spSua): ?>
            <button type="submit" name="sua">Cập nhật sản phẩm</button>
            <a href="admin.php">Hủy</a>
        <?php else: ?>
            <button type="submit" name="them">Thêm sản phẩm</button>
        <?php endif; ?>

    </form>

    <h3>Danh sách sản phẩm</h3>

    <table>
        <tr>
            <th>STT</th>
            <th>Hình ảnh</th>
            <th>Tên sản phẩm</th>
            <th>Giá</th>
            <th>Thao tác</th>
        </tr>

        <?php foreach ($_SESSION['sanpham'] as $id => $sp): ?>
        <tr>
            <td><?php echo $id + 1; ?></td>

            <td>
                <img src="<?php echo htmlspecialchars($sp['hinh']); ?>">
            </td>

            <td><?php echo htmlspecialchars($sp['ten']); ?></td>

            <td><?php echo number_format($sp['gia']); ?> VNĐ</td>

            <td>
                <a href="admin.php?sua=<?php echo $id; ?>">Sửa</a>

                <a class="delete"
                   href="admin.php?xoa=<?php echo $id; ?>"
                   onclick="return confirm('Bạn có chắc muốn xóa?')">
                    Xóa
                </a>
            </td>
        </tr>
        <?php endforeach; ?>

    </table>

    <p><a href="index.php">Xem trang sản phẩm</a></p>

</div>
</body>
</html>
