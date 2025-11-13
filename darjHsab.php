<?php
$conn = new mysqli("localhost", "root", "", "mojeeb_db");
if ($conn->connect_error)
    die("Connection failed: " . $conn->connect_error);

$success = $error = "";

// DELETE
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM company_purchases WHERE purchase_id = ?");
    $stmt->bind_param("i", $id);
    $success = $stmt->execute() ? "رکورد حذف شد!" : "خطا در حذف!";
    $stmt->close();
}

// INSERT
if (isset($_POST['add'])) {
    $bill_number = $_POST['bill_number'];
    $supplier_id = $_POST['supplier_id'];
    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'];
    $weight = $_POST['weight'];
    $product_price = $_POST['product_price'];
    $receipt_date = $_POST['receipt_date'];
    $report = $_POST['report'];

    $stmt = $conn->prepare("INSERT INTO company_purchases 
        (bill_number, supplier_id, product_id, quantity, weight, product_price, receipt_date, report, created_at)
        VALUES (?,?,?,?,?,?,?,?,NOW())");
    $stmt->bind_param(
        "siiidsss",
        $bill_number,
        $supplier_id,
        $product_id,
        $quantity,
        $weight,
        $product_price,
        $receipt_date,
        $report
    );
    $success = $stmt->execute() ? "خرید ثبت شد!" : "خطا در ثبت خرید!";
    $stmt->close();
}

// UPDATE
if (isset($_POST['edit'])) {
    $id = $_POST['id'];
    $bill_number = $_POST['bill_number'];
    $supplier_id = $_POST['supplier_id'];
    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'];
    $weight = $_POST['weight'];
    $product_price = $_POST['product_price'];
    $receipt_date = $_POST['receipt_date'];
    $report = $_POST['report'];

    $stmt = $conn->prepare("UPDATE company_purchases 
        SET bill_number=?, supplier_id=?, product_id=?, quantity=?, weight=?, product_price=?, receipt_date=?, report=? 
        WHERE purchase_id=?");
    $stmt->bind_param(
        "siiidsssi",
        $bill_number,
        $supplier_id,
        $product_id,
        $quantity,
        $weight,
        $product_price,
        $receipt_date,
        $report,
        $id
    );
    $success = $stmt->execute() ? "خرید ویرایش شد!" : "خطا در ویرایش خرید!";
    $stmt->close();
}

// دریافت خریدها همراه محاسبه مجموع پرداخت‌ها
$result = $conn->query("
    SELECT cp.*, s.name AS supplier_name, p.name AS product_name,
           IFNULL(SUM(pp.paid_amount),0) AS paid,
           cp.product_price * cp.quantity - IFNULL(SUM(pp.paid_amount),0) AS remaining
    FROM company_purchases cp
    LEFT JOIN suppliers s ON cp.supplier_id = s.supplier_id
    LEFT JOIN products p ON cp.product_id = p.product_id
    LEFT JOIN purchase_payments pp ON pp.purchase_id = cp.purchase_id
    GROUP BY cp.purchase_id
    ORDER BY cp.purchase_id DESC
");
?>



<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>documen</title>
    <!-- <link href="https://fonts.googleapis.com/css2?family=Vazirmatn&display=swap" rel="stylesheet"> -->
    <!-- <link rel="stylesheet" href="jQuery/lib/bootstrap.min.css"> -->
    <link rel="stylesheet" href="style2.css">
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
            flex: 0 0 300px;
            /* height: 80vh; */
            /* عرض ثابت */
            background-color: #222;
            padding: 20px;
            border-radius: 10px;
        }

        .form-box h3 {
            margin-top: 0;
            margin-bottom: 15px;
            font-size: 10px;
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
            margin-top: 20px;
            display: flex;
            gap: 15px;
        }

        .submit-btn,
        .cancel-btn {
            flex: 1;
            padding: 10px 0;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .submit-btn {
            background-color: #4caf50;
            color: white;
        }

        .submit-btn:hover {
            background-color: #45a045;
        }

        .cancel-btn {
            background-color: #f44336;
            color: white;
        }

        .cancel-btn:hover {
            background-color: #d7372f;
        }

        /* جدول سمت راست */
        .list {
            flex: 1;
            overflow-x: auto;
            background-color: #486aab;
            border-radius: 10px;
            padding: 10px;
            font-size: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: center;
            color: white;
            white-space: nowrap;
            overflow: hidden;
            font-size: 12px;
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

        .action-icons {
            display: inline-flex;
            /* برای تراز وسط آیکن */
            align-items: center;
            justify-content: center;
            padding: 6px;
            /* فاصله داخلی */
            border-radius: 5px;
            /* گوشه گرد */
            cursor: pointer;
            text-decoration: none;
            color: white;
            font-size: 20px;
            transition: transform 0.2s, background-color 0.3s;
            /* انیمیشن */
        }

        /* آیکن ویرایش - سبز */
        .edit {
            background-color: #4caf50;
        }

        .edit:hover {
            background-color: #45a045;
            transform: scale(1.1);
            /* کمی بزرگ شدن روی هاور */
        }

        /* آیکن حذف - قرمز */
        .delete {
            background-color: #f44336;
        }

        .delete:hover {
            background-color: #d7372f;
            transform: scale(1.1);
            /* کمی بزرگ شدن روی هاور */
        }

        .nnn {
            width: 100% !important;
        }

        .language input {
            width: 130px;
        }

        .success-msg {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: #28a745;
            /* سبز پررنگ */
            color: #fff;
            font-size: 18px;
            font-weight: bold;
            padding: 15px 30px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
            z-index: 9999;
            text-align: center;
            animation: fadeOut 3s forwards;
        }

        .error-msg {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: #dc3545;
            /* سرخ */
            color: #fff;
            font-size: 18px;
            font-weight: bold;
            padding: 15px 30px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
            z-index: 9999;
            text-align: center;
            animation: fadeOut 3s forwards;
        }

        @keyframes fadeOut {
            0% {
                opacity: 1;
            }

            70% {
                opacity: 1;
            }

            100% {
                opacity: 0;
            }
        }
        .haji{
            width: 100% !important;
        }
    </style>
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
                    <input type="text" id="adsDate2">
                </div>
            </div>
        </div>

        <?php if ($success): ?>
            <div id="flashMessage" class="success-msg"><?= $success ?></div>
        <?php elseif ($error): ?>
            <div id="flashMessage" class="error-msg"><?= $error ?></div>
        <?php endif; ?>

        <div class="main-section">
            <div class="form-box">
                <h3><?= isset($_GET['edit_id']) ? "ویرایش خرید" : "ثبت خرید جدید" ?></h3>
                <form method="POST" action="">
                    <input type="hidden" name="id" value="<?= $_GET['edit_id'] ?? 0 ?>">

                    <label>نمبر بل:</label>
                    <input type="text" name="bill_number" value="<?= htmlspecialchars($edit_bill ?? '') ?>" required>

                    <label>نام شرکت:</label>
                    <select name="supplier_id" required>
                        <option value="">انتخاب کنید</option>
                        <?php $suppliers = $conn->query("SELECT * FROM suppliers"); ?>
                        <?php while ($s = $suppliers->fetch_assoc()): ?>
                            <option value="<?= $s['supplier_id'] ?>" <?= ($edit_supplier ?? 0) == $s['supplier_id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($s['name']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>

                    <label>نام محصول:</label>
                    <select name="product_id" required>
                        <option value="">انتخاب کنید</option>
                        <?php $products = $conn->query("SELECT * FROM products"); ?>
                        <?php while ($p = $products->fetch_assoc()): ?>
                            <option value="<?= $p['product_id'] ?>" <?= ($edit_product ?? 0) == $p['product_id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($p['name']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>

                    <label>تعداد:</label>
                    <input type="text" name="quantity" value="<?= $edit_quantity ?? '' ?>" required>

                    <label>وزن (kg):</label>
                    <input type="text" step="0.01" name="weight" value="<?= $edit_weight ?? '' ?>" required>

                    <label>قیمت محصول (USD):</label>
                    <input type="text" step="0.01" name="product_price" value="<?= $edit_price ?? '' ?>" required>

                    <label>تاریخ رسید:</label>
                    <input type="text" id="adsDate" class="haji" name="receipt_date" value="<?= $edit_date ?? '' ?>" required>

                    <label>راپور:</label>
                    <input type="text" name="report" value="<?= $edit_report ?? '' ?>">

                    <div class="btn-group">
                        <button type="submit" name="<?= isset($_GET['edit_id']) ? 'edit' : 'add' ?>" class="submit-btn">
                            <?= isset($_GET['edit_id']) ? "ویرایش شود" : "ثبت شود" ?>
                        </button>
                        <button type="reset" class="cancel-btn">کنسل</button>
                    </div>
                </form>
            </div>

            <div class="list">
                <table>
                    <thead>
                        <tr>
                            <th>نمبر بل</th>
                            <th>نام شرکت</th>
                            <th>نام محصول</th>
                            <th>تعداد</th>
                            <th>وزن</th>
                            <th>قیمت محصول</th>
                            <th>تاریخ رسید</th>
                            <th>راپور</th>
                            <th>عملیات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result->num_rows > 0): ?>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?= htmlspecialchars($row['bill_number']) ?></td>
                                    <td><?= htmlspecialchars($row['supplier_name']) ?></td>
                                    <td><?= htmlspecialchars($row['product_name']) ?></td>
                                    <td><?= $row['quantity'] ?></td>
                                    <td><?= $row['weight'] ?></td>
                                    <td><?= number_format($row['product_price'], 2) ?></td>
                                    
                                    <td><?= $row['receipt_date'] ?></td>
                                    <td><?= htmlspecialchars($row['report']) ?></td>
                                    <td>
                                        <a href="?edit_id=<?= $row['purchase_id'] ?>" class="action-icons edit">✏</a>
                                        <a href="?delete=<?= $row['purchase_id'] ?>" class="action-icons delete"
                                            onclick="return confirm('مطمئن هستید؟')">🗑</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="11">هیچ خریدی ثبت نشده است.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script>
            $(document).ready(function () {
                $("#liveSearch").on("keyup", function () {
                    var value = $(this).val().toLowerCase();
                    $("table tbody tr").filter(function () {
                        $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
                    });
                });
            });
        </script>

        <script>
            let flash = document.getElementById('flashMessage');
            if (flash) {
                setTimeout(() => { flash.style.opacity = 0; }, 3000);
            }
        </script>


        <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
        <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>


        <script src="calender/calender-timezone-fixed.js"></script>
        <script src="calender/kamadatepicker.min.js"></script>
</body>

</html>