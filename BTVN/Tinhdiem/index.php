
<?php
session_start();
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
            background-color: #e3f2fd;
            margin: 0;
            padding: 30px;
        }

        h1, h2 {
            color: #1565c0;
            text-align: center;
        }

        form, #productList {
            background-color: white;
            max-width: 600px;
            margin: 25px auto;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 12px;
            margin-bottom: 18px;
            border: 1px solid #90caf9;
            border-radius: 6px;
            font-size: 15px;
        }

        input:focus {
            outline: none;
            border-color: #1976d2;
        }

        button {
            width: 100%;
            padding: 12px;
            background-color: #2196f3;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background-color: #1565c0;
        }

        ul {
            padding-left: 20px;
        }

        li {
            background-color: #e3f2fd;
            padding: 12px;
            margin: 10px 0;
            border-radius: 6px;
            color: #333;
        }
    </style>
</head>

<body>

    <h1>Thêm sản phẩm mới</h1>

    <form action="process.php" method="post">

        <label for="productName">Tên sản phẩm:</label>
        <input type="text" id="productName"
               name="productName" required>

        <br><br>

        <label for="productPrice">Giá sản phẩm:</label>
        <input type="number" id="productPrice"
               name="productPrice" min="1" required>

        <br><br>

        <button type="submit">Thêm sản phẩm</button>

    </form>

    <div id="productList">

        <h2>Danh sách sản phẩm</h2>

        <ul>
            <?php
            if (isset($_SESSION['products']) && count($_SESSION['products']) > 0) {

                foreach ($_SESSION['products'] as $product) {
                    echo "<li>";
                    echo htmlspecialchars($product['name']);
                    echo " - ";
                    echo number_format($product['price']);
                    echo " VND";
                    echo "</li>";
                }

            } else {
                echo "<li>Chưa có sản phẩm nào.</li>";
            }
            ?>
        </ul>

    </div>

</body>
</html>
