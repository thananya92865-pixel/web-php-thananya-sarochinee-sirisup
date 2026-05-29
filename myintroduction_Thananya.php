<?php
// โปรไฟล์นักศึกษา
$name = "ธนันญา ยกชู";
$department = "เทคโนโลยีสารสนเทศ";
$studentId = "69319010006";
$age = 18;
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>โปรไฟล์นักศึกษา</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            color: #333;
            padding: 20px;
        }
        .profile {
            max-width: 500px;
            margin: 0 auto;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            padding: 20px;
        }
        .profile h1 {
            margin-top: 0;
            color: #2c3e50;
        }
        .profile p {
            margin: 8px 0;
            line-height: 1.6;
        }
    </style>
</head>
<body>
    <div class="profile">
        <h1>โปรไฟล์นักศึกษา</h1>
        <p><strong>ชื่อ:</strong> <?php echo $name; ?></p>
        <p><strong>แผนก:</strong> <?php echo $department; ?></p>
        <p><strong>รหัสนักศึกษา:</strong> <?php echo $studentId; ?></p>
        <p><strong>อายุ:</strong> <?php echo $age; ?> ปี</p>
    </div>
</body>
</html>
