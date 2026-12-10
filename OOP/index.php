<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FORM NHẬP THÔNG TIN SINH VIÊN</title>
    <?php
    include("process.php");
    ?>
    <style>
        body{
            font-family: Arial, Helvetica, sans-serif;
            background-color: #f2f2f2;
        }
        form{
            width: 400px;
            margin: 0 auto;
            background-color: bisque;
            padding: 40px;
            border-radius: 5px;
            text-align: center;
        }
        h1{
            font-size: 20px;
        }
        .container-form{
            margin-bottom: 15px;
        }
        label{
            text-align: left;
            display: block;
            margin-bottom: 5px;
        }
        input[type="text"], input[type="number"]{
            width: 100%;
            padding: 8px;
            box-sizing: border-box;
        }
        button{
            padding: 10px 15px;
            background-color: #4CAF50;
            color: white;
            border: none;
            cursor: pointer;
        }
        button:hover{
            background-color: #45a049;
        }
    </style>
</head>
<body>

    <form action="" method="post">
        <h1>FORM NHẬP THÔNG TIN SINH VIÊN</h1>
        <div class="container-form">
            <label for="name">Tên: </label>
            <input type="text" name="name" placeholder="Nhập tên sinh viên">
        </div>
        <div class="container-form">
            <label for="age">Tuổi: </label>
            <input type="number" name="age" placeholder="Nhập tuổi sinh viên">
        </div>
        <button type="submit" name="submit">Submit</button>

        <?php
        if (isset($_POST['submit'])){
            $name = $_POST['name'];
            $age = $_POST['age'];
            $id = 1;
            $student1 = new xuly($name, $age);
            $student1->showInfo();
        }
        ?>
    </form>

</body>
</html>
