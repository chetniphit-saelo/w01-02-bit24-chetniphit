<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
            padding: 30px;
            color: #333;
        }
        form {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            display: inline-block;
            margin-bottom: 20px;
            
        }
        input[type="number"] {
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
            margin-top: 5px;
            margin-bottom: 10px;
        }
        input[type="submit"] {
            background-color: #007bff;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 4px;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background-color: #0056b3;
        }
        .result-box {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            display: inline-block;
            min-width: 200px;
        }
    </style>
</head>
<body>

    <?php
        // เปลี่ยนจากสีน้ำเงินธรรมดา ให้เป็นฟอนต์ที่ดูทันสมัยขึ้น
        echo "<h1 style='color:#1a73e8; font-family: sans-serif;'>งานที่ 1 เจตนิพิฐ แซ่ล้อ BIT.2/4 เลขที่ 02</h1>"
    ?>

    <a href="index.php" style="display:inline-block; margin-bottom:15px; color:#007bff; text-decoration:none;">Index</a>

    <form action="">
        <label for=""><b>เลขแม่สูตรคูณ</b></label><br>
        <input type="number" name="num" id="">
        <input type="submit" value="คำนวณ">
    </form>

    <br> <?php
        if(isset($_GET["num"])){
            $num = $_GET["num"];
            $i = 1; // เริ่มต้น
            while($i <= 12){ // สิ้นสุด
            echo $num . " x " . $i . " = " . $num * $i . "<br>" ;
            $i++; // เพิ่มทีละ 1
            }

            echo "</div>";
        }
    ?>
</body>
</html>