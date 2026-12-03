
<?php
session_start();

// Kiểm tra dữ liệu sản phẩm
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
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Shop Áo Dài</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: #fff4f6;
        }

        header {
            background: #d94f83;
            color: white;
            text-align: center;
            padding: 25px;
        }

        header h1 {
            margin: 0;
        }

        .container {
            width: 90%;
            max-width: 1100px;
            margin: 30px auto;
        }

        .products {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }

        .product {
            background: white;
            padding: 15px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 2px 8px #ddd;
        }

        .product img {
            width: 100%;
            height: 250px;
            object-fit: cover;
            border-radius: 8px;
        }

        .product h3 {
            color: #8f2450;
            font-size: 17px;
        }

        .price {
            color: #d94f83;
            font-weight: bold;
            font-size: 18px;
        }

        .admin {
            display: inline-block;
            background: #d94f83;
            color: white;
            padding: 12px 20px;
            border-radius: 6px;
            text-decoration: none;
            margin-bottom: 20px;
        }

        .admin:hover {
            background: #b83265;
        }

        @media (max-width: 768px) {
            .products {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 480px) {
            .products {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<header>
    <h1>SHOP ÁO DÀI</h1>
    <p>Vẻ đẹp truyền thống Việt Nam</p>
</header>

<div class="container">

    <a href="admin.php" class="admin">
        Quản lý sản phẩm
    </a>

    <h2>Danh sách sản phẩm</h2>

    <div class="products">

        <?php foreach ($_SESSION['sanpham'] as $sp): ?>

            <div class="product">

                <img src="<?php echo htmlspecialchars($sp['hinh']); ?>"
                     alt="Hình sản phẩm">

                <h3>
                    <?php echo htmlspecialchars($sp['ten']); ?>
                </h3>

                <p class="price">
                    <?php echo number_format($sp['gia']); ?> VNĐ
                </p>

            </div>

        <?php endforeach; ?>

    </div>

</div>

</body>
</html>
