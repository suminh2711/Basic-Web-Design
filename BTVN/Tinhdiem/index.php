
<?php
session_start();

// Lấy sản phẩm cần sửa
$editProduct = null;

if (isset($_GET['edit'])) {

    $id = $_GET['edit'];

    if (isset($_SESSION['products'][$id])) {
        $editProduct = $_SESSION['products'][$id];
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý sản phẩm</title>
    <style>
        h1{
            text-align: center;
            color: #1976d2;
        }
        form{
            text-align: center;
            margin-bottom: 30px;
            font-size: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th, td {
            padding: 14px;
            border: 1px solid #bbdefb;
            text-align: center;
        }

        th {
            background: #1976d2;
            color: white;
        }

        tr:nth-child(even) {
            background: #e3f2fd;
        }

        .action {
            display: flex;
            justify-content: center;
            gap: 8px;
        }

        .edit {
            background: #ff9800;
        }

        .delete {
            background: #f44336;
        }

        .edit, .delete {
            padding: 8px 15px;
            border: none;
            border-radius: 5px;
            color: white;
        }
        </style>

</head>

    <body>

    <div class="container">

    <h1>QUẢN LÝ SẢN PHẨM</h1>

    <!-- FORM THÊM VÀ SỬA -->
    <form action="process.php" method="POST">

        <h2>
            <?php echo $editProduct ? "Sửa sản phẩm" : "Thêm sản phẩm mới"; ?>
        </h2>

        <?php if ($editProduct): ?>
            <input type="hidden" name="action" value="edit">
            <input type="hidden" name="id"
                   value="<?php echo htmlspecialchars($_GET['edit']); ?>">
        <?php else: ?>
            <input type="hidden" name="action" value="add">
        <?php endif; ?>
        <label>Tên sản phẩm:</label>
        <input type="text"
               name="productName"
               placeholder="Nhập tên sản phẩm"
               value="<?php echo htmlspecialchars($editProduct['name'] ?? ''); ?>"
               required>

        <label>Giá sản phẩm:</label>

        <input type="number"
               name="productPrice"
               placeholder="Nhập giá sản phẩm"
               min="1"
               value="<?php echo htmlspecialchars($editProduct['price'] ?? ''); ?>"
               required>

        <?php if ($editProduct): ?>

            <button type="submit" class="add">
                Cập nhật sản phẩm
            </button>

            <br><br>

            <a href="index.php" class="cancel">Hủy sửa</a>

        <?php else: ?>

            <button type="submit" class="add">
                Thêm sản phẩm
            </button>

        <?php endif; ?>

    </form>


    <!-- DANH SÁCH SẢN PHẨM -->
    <div class="product-list">

        <h2>Danh sách sản phẩm</h2>

        <table>

            <tr>
                <th>STT</th>
                <th>Tên sản phẩm</th>
                <th>Giá sản phẩm</th>
                <th>Thao tác</th>
            </tr>

            <?php if (!empty($_SESSION['products'])): ?>

                <?php foreach ($_SESSION['products'] as $id => $product): ?>

                    <tr>

                        <td><?php echo $id + 1; ?></td>

                        <td>
                            <?php echo htmlspecialchars($product['name']); ?>
                        </td>

                        <td>
                            <?php echo number_format($product['price']); ?> VND
                        </td>

                        <td>

                            <div class="action">

                                <!-- NÚT SỬA -->
                                <a href="index.php?edit=<?php echo $id; ?>">
                                    <button type="button" class="edit">
                                        Sửa
                                    </button>
                                </a>

                                <!-- NÚT XÓA -->
                                <form action="process.php"
                                      method="POST"
                                      style="margin:0; padding:0; box-shadow:none;">

                                    <input type="hidden"
                                           name="action"
                                           value="delete">

                                    <input type="hidden"
                                           name="id"
                                           value="<?php echo $id; ?>">

                                    <button type="submit"
                                            class="delete"
                                            onclick="return confirm('Bạn có chắc muốn xóa sản phẩm này?')">
                                        Xóa
                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                <?php endforeach; ?>

            <?php else: ?>

                <tr>
                    <td colspan="4">Chưa có sản phẩm nào.</td>
                </tr>

            <?php endif; ?>

        </table>

    </div>

</div>

</body>
</html>
