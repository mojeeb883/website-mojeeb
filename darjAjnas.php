<?php
// اتصال به دیتابیس
$host = "localhost";
$user = "root";
$pass = "";
$db = "mojeeb_db";
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error)
    die("Connection failed: " . $conn->connect_error);

$usd_to_afn = 68;

// ثبت محصول جدید
if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $quantity = $_POST['quantity'];
    $unit_weight = $_POST['unit_weight'];
    $price_per_unit_afn = $_POST['price_per_unit_afn'];
    $weight_total = $unit_weight * $quantity;
    $price_afn = $price_per_unit_afn * $quantity;
    $price_usd = $price_afn / $usd_to_afn;
    $created_at = $_POST['created_at'] ?? date('Y-m-d H:i:s');

    $stmt = $conn->prepare("INSERT INTO products (name, quantity, unit_weight, weight, price_per_unit, price_afn, price_usd, created_at) VALUES (?,?,?,?,?,?,?,?)");
    $stmt->bind_param("sdddddds", $name, $quantity, $unit_weight, $weight_total, $price_per_unit_afn, $price_afn, $price_usd, $created_at);
    $stmt->execute();
    $stmt->close();
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// ویرایش محصول
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $quantity = $_POST['quantity'];
    $unit_weight = $_POST['unit_weight'];
    $price_per_unit_afn = $_POST['price_per_unit_afn'];
    $weight_total = $unit_weight * $quantity;
    $price_afn = $price_per_unit_afn * $quantity;
    $price_usd = $price_afn / $usd_to_afn;
    $created_at = $_POST['created_at'] ?? date('Y-m-d H:i:s');

    $stmt = $conn->prepare("UPDATE products SET name=?, quantity=?, unit_weight=?, weight=?, price_per_unit=?, price_afn=?, price_usd=?, created_at=? WHERE product_id=?");
    $stmt->bind_param("sddddddsi", $name, $quantity, $unit_weight, $weight_total, $price_per_unit_afn, $price_afn, $price_usd, $created_at, $id);
    $stmt->execute();
    $stmt->close();
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// حذف محصول
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM products WHERE product_id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// دریافت محصول برای ویرایش
$editRow = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $stmt = $conn->prepare("SELECT * FROM products WHERE product_id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $editRow = $result->fetch_assoc();
    $stmt->close();
}

// دریافت همه محصولات
$result = $conn->query("SELECT * FROM products ORDER BY product_id DESC");
?>


<!DOCTYPE html>
<html lang="en" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style4.css">
    <link rel="stylesheet" href="calender/kamadatepicker.min.css">
    <style>
        body {
            /* background-color: #121212; */
            /* color: white; */
            font-family: Tahoma, sans-serif;
            margin: 0;
            padding: 10px;
        }

        .header {
            margin-bottom: 20px;
        }

        .logoflex {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .logoright img.you {
            width: 140px;
            height: 50px;
            object-fit: cover;

            border-radius: 5px;
        }

        .searchbox {

            /* flex-grow: 1; */
            display: flex;
            align-items: center;
            background: #333;
            padding: 5px 10px;
            border-radius: 8px;
            gap: 8px;
            position: relative;
        }

        .searchbox ion-icon {
            z-index: 1;
            font-size: 15px;
            color: white;
            position: absolute;
            top: 7px;
            right: 7px;
        }

        .searchbox input[type="text"] {
            flex-grow: 1;
            background: transparent;
            border: none;
            outline: none;
            color: white;
            text-align: center;
            font-size: 16px;
        }

        .language input[type="date"] {
            background: #333;
            border: none;
            padding: 5px 10px;
            border-radius: 6px;
            color: white;
            cursor: pointer;
        }

        /* مهم: کانتینر اصلی فرم و جدول کنار هم */
        .main-section {
            display: flex;
            gap: 30px;
            align-items: flex-start;
        }

        /* فرم سمت چپ */
        .form-box {
            flex: 0 0 330px;
            /* height: 80vh; */
            /* عرض ثابت */
            background-color: #222;
            padding: 20px;
            border-radius: 10px;

        }

        .form-box h3 {
            margin-top: 0;
            margin-bottom: 15px;
            font-size: 15px;
        }

        .form-box label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        .form-box input[type="text"] {
            width: 100%;
            padding: 8px;
            margin-top: 10px;
            border-radius: 6px;
            border: none;
            outline: none;
            /* font-size: 20px; */
            background-color: #333;
            color: white;
        }

        .btn-group {
            display: flex;
            gap: 12px;
            /* فاصله بین دکمه‌ها */
            margin-top: 20px;
            /* فاصله از فیلدهای فرم */
            justify-content: flex-start;
            /* اگر خواستی وسط یا راست هم می‌توانی */
        }

        .btn-group button {
            padding: 10px 54px;
            /* پهنا و ارتفاع دکمه */
            font-size: 16px;
            fon
            /* متن بزرگتر */
            font-weight: bold;
            border: none;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-group button[type="submit"] {
            background-color: #007bff;
            /* آبی */
            color: white;
        }

        .btn-group button[type="submit"]:hover {
            background-color: #0056b3;
        }

        .btn-group button[type="reset"] {
            background-color: #6c757d;
            /* خاکستری */
            color: white;
        }

        .btn-group button[type="reset"]:hover {
            background-color: #5a6268;
        }


        /* جدول سمت راست */
        .list {
            flex: 1;
            overflow-x: auto;
            background-color: #486aab;
            border-radius: 10px;
            padding: 10px;
            cursor: pointer;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: center;
            color: white;
        }

        thead th {
            background-color: #343434;
            padding: 12px 8px;
        }

        tbody td {
            padding: 10px 6px;
            border-bottom: 1px solid #edecec;
        }

        tbody tr:hover {
            background-color: #333;
        }

        .actions {
            text-align: center;
            display: flex;
            justify-content: center;
            gap: 8px;
            /* فاصله بین آیکن‌ها */
        }

        .actions a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 6px 10px;
            /* اندازه مستطیلی */
            color: white;
            font-size: 18px;
            text-decoration: none;
            transition: 0.3s;
            cursor: pointer;
            border-radius: 3px;
            /* گوشه‌های کمی گرد */
        }

        .actions a.edit {
            background-color: #28a745;
            /* سبز ویرایش */
        }

        .actions a.edit:hover {
            background-color: #218838;
        }

        .actions a.delete {
            background-color: #dc3545;
            /* قرمز حذف */
        }

        .actions a.delete:hover {
            background-color: #c82333;
        }

        .jori {
            width: 100% !important;
        }

        .flash-msg {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            padding: 15px 25px;
            border-radius: 10px;
            font-size: 16px;
            z-index: 9999;
            text-align: center;
            opacity: 1;
            transition: opacity 1s ease;
        }

        .success-msg {
            background-color: #28a745;
            color: white;
        }

        .error-msg {
            background-color: #dc3545;
            color: white;
        }
        .kl{
            width: 100% !important;
        }
    </style>
</head>

<body>

    </head>

    <body>


        <div class="content">
            <div class="header">
                <div class="logoflex">
                    <div class="logoright">
                        <img src="WhatsApp Image 2025-06-24 at 14.57.19_9a8f3760.jpg" class="you" alt="عکس پروفایل">
                    </div>
                    <div class="searchbox">
                        <ion-icon name="search-outline"></ion-icon>
                        <input type="text" placeholder="جستجو" id="liveSearch" />
                    </div>

                    <div class="language">
                        <input type="text" id="adsDate">
                    </div>
                </div>
            </div>

            <!-- پیام موفقیت وسط صفحه -->
            <!-- <?php if ($success): ?>
                <div id="flashMessage"
                    style="position:fixed;top:50%;left:50%;transform:translate(-50%,-50%);background:#d4edda;color:#155724;padding:15px 25px;border-radius:8px;z-index:9999;">
                    <?= htmlspecialchars($success) ?>
                </div>
                <script>
                    setTimeout(() => { document.getElementById('flashMessage').style.display = 'none'; }, 3000);
                </script>
            <?php endif; ?> -->

            <!-- فرم ثبت/ویرایش محصول -->

            <div class="main-section">
                <div class="form-box">
                    <h3><?= $editRow ? 'ویرایش محصول' : 'ثبت محصول جدید' ?></h3>
                    <form method="POST" action="">
                        <input type="hidden" name="id" value="<?= $editRow['product_id'] ?? '' ?>">

                        <label>نام محصول:</label>
                        <input type="text" name="name" value="<?= $editRow['name'] ?? '' ?>" required>

                        <label>تعداد شاخه/صفحه:</label>
                        <input type="number" name="quantity" id="quantity" value="<?= $editRow['quantity'] ?? 1 ?>"
                            required>

                        <label>وزن هر شاخه (kg):</label>
                        <input type="number" step="0.001" name="unit_weight" id="unit_weight"
                            value="<?= $editRow['unit_weight'] ?? '' ?>" required>

                        <label>قیمت هر شاخه (AFN):</label>
                        <input type="number" step="0.01" name="price_per_unit_afn" id="price_per_unit_afn"
                            value="<?= $editRow['price_per_unit'] ?? '' ?>" required>

                        <p id="totalDisplay">مبلغ کل: 0.00 افغانی | 0.00 دالر</p>
                        <label>وزن کل (kg):</label>
                        <input type="text" id="total_weight" readonly>

                        <label>تاریخ ایجاد:</label>
                        <input type="datetime-local" name="created_at" id="adsDate2" class="kl"
                            value="<?= isset($editRow['created_at']) ? date('Y-m-d\TH:i', strtotime($editRow['created_at'])) : date('Y-m-d\TH:i') ?>"
                            required>

                        <div class="btn-group">
                            <button type="submit" name="<?= $editRow ? 'update' : 'submit' ?>"
                                class="btn-submit"><?= $editRow ? 'ویرایش شود' : 'ثبت شود' ?></button>
                            <button type="reset" onclick="window.location='<?= $_SERVER['PHP_SELF'] ?>';return false;"
                                class="btn-reset">کنسل شود</button>
                        </div>
                    </form>
                </div>

                <div class="list">
                    <table>
                        <thead>
                            <tr>
                                <th>شماره</th>
                                <th>نام</th>
                                <th>تعداد</th>
                                <th>وزن شاخه</th>
                                <th>وزن کل</th>
                                <th>قیمت شاخه (AFN)</th>
                                <th>قیمت کل (AFN)</th>
                                <th>قیمت کل (USD)</th>
                                <th>تاریخ</th>
                                <th>عملیات</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($result->num_rows > 0):
                                while ($row = $result->fetch_assoc()): ?>
                                    <tr>
                                        <td><?= $row['product_id'] ?></td>
                                        <td><?= htmlspecialchars($row['name']) ?></td>
                                        <td><?= $row['quantity'] ?></td>
                                        <td><?= $row['unit_weight'] ?></td>
                                        <td><?= $row['weight'] ?></td>
                                        <td><?= number_format($row['price_per_unit'], 2) ?></td>
                                        <td><?= number_format($row['price_afn'], 2) ?></td>
                                        <td><?= number_format($row['price_usd'], 2) ?></td>
                                        <td><?= $row['created_at'] ?></td>
                                        <td class="actions">
                                            <a href="?edit=<?= $row['product_id'] ?>" class="edit">&#9998;</a>
                                            <a href="?delete=<?= $row['product_id'] ?>" class="delete"
                                                onclick="return confirm('آیا مطمئن هستید؟')">&#128465;</a>
                                        </td>
                                    </tr>
                                <?php endwhile; else: ?>
                                <tr>
                                    <td colspan="10">هیچ محصولی ثبت نشده است.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <script>
                const usdRate = <?= $usd_to_afn ?>;
                const quantityInput = document.getElementById('quantity');
                const unitWeightInput = document.getElementById('unit_weight');
                const priceAfnInput = document.getElementById('price_per_unit_afn');
                const totalWeightInput = document.getElementById('total_weight');
                const totalDisplay = document.getElementById('totalDisplay');

                function updateTotals() {
                    const weight = parseFloat(unitWeightInput.value) || 0;
                    const quantity = parseFloat(quantityInput.value) || 0;
                    const priceAFN = parseFloat(priceAfnInput.value) || 0;

                    const totalWeight = weight * quantity;
                    const totalAFN = priceAFN * quantity;
                    const totalUSD = totalAFN / usdRate;

                    totalWeightInput.value = totalWeight.toFixed(3);
                    totalDisplay.textContent = `مبلغ کل: ${totalAFN.toFixed(2)} افغانی | ${totalUSD.toFixed(2)} دالر`;
                }

                unitWeightInput.addEventListener('input', updateTotals);
                quantityInput.addEventListener('input', updateTotals);
                priceAfnInput.addEventListener('input', updateTotals);
                updateTotals();
            </script>
            <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
            <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
            <script src="calender/calender-timezone-fixed.js"></script>
            <script src="calender/kamadatepicker.min.js"></script>
    </body>

</html>