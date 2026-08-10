<?php
$tableResult = "";
$sumResult = "";

if (isset($_POST['show_table'])) {
    $number = (int)$_POST['number'];
    $tableResult .= "<h4>✨ สูตรคูณแม่ $number</h4>";
    $tableResult .= "<div class='result-box'>";
    for ($i = 1; $i <= 12; $i++) {
        $result = $number * $i;
        $tableResult .= "<div class='result-row'><span>$number × $i</span> <strong>= $result</strong></div>";
    }
    $tableResult .= "</div>";
}

if (isset($_POST['sum_numbers'])) {
    $num1 = (float)$_POST['num1'];
    $num2 = (float)$_POST['num2'];
    $sum = $num1 + $num2;
    $sumResult = "<div class='result-box'><strong>ผลลัพธ์การบวก:</strong> <span class='highlight'>$num1 + $num2 = $sum</span></div>";
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modern PHP Workshop</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        body {
            background: #0f172a;
            background-image: 
                radial-gradient(at 0% 0%, rgba(99, 102, 241, 0.15) 0px, transparent 50%),
                radial-gradient(at 100% 100%, rgba(168, 85, 247, 0.15) 0px, transparent 50%);
            color: #f8fafc;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .container {
            width: 100%;
            max-width: 950px;
        }

        .title {
            text-align: center;
            font-size: 2.2rem;
            font-weight: 700;
            background: linear-gradient(135deg, #818cf8, #c084fc);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 30px;
        }

        .grid-wrapper {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 25px;
        }

        .card {
            background: rgba(30, 41, 59, 0.7);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 24px;
            padding: 30px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.3);
            transition: transform 0.3s ease, border-color 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            border-color: rgba(129, 140, 248, 0.4);
        }

        .card-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
        }

        .card-header span {
            font-size: 1.5rem;
            background: rgba(129, 140, 248, 0.1);
            padding: 10px;
            border-radius: 14px;
        }

        h2 {
            font-size: 1.25rem;
            color: #f1f5f9;
            font-weight: 600;
        }

        .input-group {
            margin-bottom: 15px;
        }

        input {
            width: 100%;
            padding: 14px 18px;
            background: rgba(15, 23, 42, 0.6);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 14px;
            color: #fff;
            font-size: 15px;
            outline: none;
            transition: all 0.3s;
        }

        input:focus {
            border-color: #818cf8;
            box-shadow: 0 0 0 4px rgba(129, 140, 248, 15%);
        }

        input::placeholder {
            color: #64748b;
        }

        button {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 14px;
            background: linear-gradient(135deg, #6366f1, #a855f7);
            color: white;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: opacity 0.3s, transform 0.2s;
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
        }

        button:hover {
            opacity: 0.9;
            transform: translateY(-1px);
        }

        button:active {
            transform: translateY(0);
        }

        .result-box {
            margin-top: 20px;
            padding: 18px;
            background: rgba(15, 23, 42, 0.5);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 16px;
            max-height: 280px;
            overflow-y: auto;
        }

        h4 {
            color: #818cf8;
            margin-top: 20px;
            margin-bottom: 10px;
            font-size: 1.1rem;
        }

        .result-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 12px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.03);
            font-size: 15px;
        }

        .result-row:last-child {
            border-bottom: none;
        }

        .result-row strong {
            color: #c084fc;
        }

        .highlight {
            color: #38bdf8;
            font-weight: 600;
        }

        @media (max-width: 768px) {
            .grid-wrapper {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <h1 class="title">⚡ Modern PHP Workshop</h1>

    <div class="grid-wrapper">
        <!-- การ์ดที่ 1: สูตรคูณ -->
        <div class="card">
            <div class="card-header">
                <span>📊</span>
                <h2>โปรแกรมคำนวณสูตรคูณ</h2>
            </div>
            <form method="post">
                <div class="input-group">
                    <input type="number" name="number" placeholder="กรอกตัวเลขที่ต้องการ (เช่น 2, 12)" required>
                </div>
                <button type="submit" name="show_table">แสดงสูตรคูณ</button>
            </form>
            <?php echo $tableResult; ?>
        </div>

        <!-- การ์ดที่ 2: บวกเลข -->
        <div class="card">
            <div class="card-header">
                <span>➕</span>
                <h2>โปรแกรมบวกเลข 2 จำนวน</h2>
            </div>
            <form method="post">
                <div class="input-group">
                    <input type="number" name="num1" placeholder="ตัวเลขที่ 1" required>
                </div>
                <div class="input-group">
                    <input type="number" name="num2" placeholder="ตัวเลขที่ 2" required>
                </div>
                <button type="submit" name="sum_numbers">คำนวณผลบวก</button>
            </form>
            <?php echo $sumResult; ?>
        </div>
    </div>
</div>

</body>
</html>
