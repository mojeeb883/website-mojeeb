<?php
$conn = new mysqli("localhost", "root", "", "mojeeb_db");
if ($conn->connect_error)
    die("اتصال ناکام شد: " . $conn->connect_error);

// ثبت مشتری جدید اگر فیلد customer_name_new پر بود
if (isset($_POST['save']) || isset($_POST['update'])) {
    if (!empty($_POST['customer_name_new'])) {
        $new_name = $_POST['customer_name_new'];
        $conn->query("INSERT INTO customers (company_name) VALUES ('$new_name')");
        $customer_id = $conn->insert_id;
    } else {
        $customer_id = (int) $_POST['customer_id'];
    }

    $debt_amount_afg = (float) $_POST['debt_amount_afg'];
    $debt_amount_usd = (float) $_POST['debt_amount_usd'];
    $paid_amount_afg = (float) $_POST['paid_amount_afg'];
    $paid_amount_usd = (float) $_POST['paid_amount_usd'];
    $created_at = $_POST['created_at'];

    if (isset($_POST['save'])) {
        $stmt = $conn->prepare("INSERT INTO customer_debts 
            (customer_id, debt_amount_afg, debt_amount_usd, paid_amount_afg, paid_amount_usd, created_at) 
            VALUES (?,?,?,?,?,?)");
        $stmt->bind_param("idddds", $customer_id, $debt_amount_afg, $debt_amount_usd, $paid_amount_afg, $paid_amount_usd, $created_at);
        $stmt->execute();
    } else if (isset($_POST['update'])) {
        $debt_id = (int) $_POST['debt_id'];
        $stmt = $conn->prepare("UPDATE customer_debts SET 
            customer_id=?, debt_amount_afg=?, debt_amount_usd=?, paid_amount_afg=?, paid_amount_usd=?, created_at=? 
            WHERE debt_id=?");
        $stmt->bind_param("iddddsi", $customer_id, $debt_amount_afg, $debt_amount_usd, $paid_amount_afg, $paid_amount_usd, $created_at, $debt_id);
        $stmt->execute();
    }

    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// حذف قرض
if (isset($_GET['delete'])) {
    $debt_id = (int) $_GET['delete'];
    $conn->query("DELETE FROM customer_debts WHERE debt_id=$debt_id");
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// گرفتن یک رکورد برای ویرایش
if (isset($_GET['get'])) {
    $debt_id = (int) $_GET['get'];
    $res = $conn->query("SELECT * FROM customer_debts WHERE debt_id=$debt_id");
    echo json_encode($res->fetch_assoc());
    exit;
}

// لیست مشتری‌ها
$customers = $conn->query("SELECT customer_id, company_name FROM customers ORDER BY customer_id DESC");

// لیست قرض‌ها
$debts = $conn->query("
    SELECT d.*, c.company_name, 
           (d.debt_amount_afg - d.paid_amount_afg) AS remaining_afg, 
           (d.debt_amount_usd - d.paid_amount_usd) AS remaining_usd
    FROM customer_debts d
    JOIN customers c ON d.customer_id = c.customer_id
    ORDER BY d.debt_id DESC
");
?>





<!DOCTYPE html>
<html lang="en" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="jQuery/lib/bootstrap.min.css">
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
            font-size: 16px;
            position: absolute;
            right: 6px;
            top: 7px;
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
            font-size: 17px;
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

        .action-icons {
            /* background-color: #333 !important; */
            display: inline-flex !important;
            flex-direction: row !important;
            /* برای تراز وسط آیکن */
            align-items: center !important;
            justify-content: center;
            padding: 7px;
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

        h3 {
            text-align: center;
            color: white;
        }

        select {
            background-color: #333;
            color: white;
            padding: 8px;
            border-radius: 10px;
        }

        .bjong {
            width: 100% !important;
        }

        .language input {
            width: 130px;
            height: 30px;
            padding: 0px;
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
                    <input type="text" id="liveSearch" placeholder="جستجو" />
                </div>
                <div class="language">
                    <input type="text" id="adsDate2">
                </div>
            </div>
        </div>

        <div class="main-section">
            <!-- فرم -->
            <div class="form-box">
                <h3>ثبت / ویرایش قرض و پرداخت</h3>
                <form method="POST" id="debtForm">
                    <input type="hidden" name="debt_id" id="debt_id">

                    <label>انتخاب مشتری از لیست:</label>
                    <select name="customer_id" id="customer_id">
                        <option value=""> انتخاب مشتری </option>
                        <?php while ($c = $customers->fetch_assoc()): ?>
                            <option value="<?= $c['customer_id'] ?>"><?= $c['company_name'] ?></option>
                        <?php endwhile; ?>
                    </select>

                    <label>یا مشتری جدید:</label>
                    <input type="text" name="customer_name_new" placeholder="اسم مشتری جدید">

                    <label>AFG بدهکار:</label>
                    <input type="text" name="debt_amount_afg" id="debt_amount_afg" required>

                    <label>USD بدهکار:</label>
                    <input type="text" name="debt_amount_usd" id="debt_amount_usd" required>

                    <label>پرداخت شده (AFG):</label>
                    <input type="text" name="paid_amount_afg" id="paid_amount_afg" value="0" required>

                    <label>پرداخت شده (USD):</label>
                    <input type="text" name="paid_amount_usd" id="paid_amount_usd" value="0" required>

                    <label>تاریخ:</label>
                    <input type="text" class="bjong" name="created_at" id="adsDate" required>

                    <div class="btn-group">
                        <button type="submit" name="save" id="saveBtn" class="submit-btn">ثبت شود</button>
                        <button type="submit" name="update" id="updateBtn" class="submit-btn"
                            style="display:none;">ویرایش شود</button>
                        <button type="button" class="cancel-btn" onclick="resetForm()">کنسل شود</button>
                    </div>
                </form>

            </div>
            <!-- جدول سمت راست -->
            <!-- جدول -->
            <div class="list">
                <h3>لیست قرض مشتریان</h3>
                <table>
                    <thead>
                        <tr>
                            <th>شماره</th>
                            <th>مشتری</th>
                            <th>AFG بدهکار</th>
                            <th>USD بدهکار</th>
                            <th>پرداخت شده AFG</th>
                            <th>پرداخت شده USD</th>
                            <th>مانده AFG</th>
                            <th>مانده USD</th>
                            <th>تاریخ</th>
                            <th>عملیات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1;
                        while ($d = $debts->fetch_assoc()): ?>
                            <tr>
                                <td><?= $i++ ?></td>
                                <td><?= $d['company_name'] ?></td>
                                <td><?= $d['debt_amount_afg'] ?></td>
                                <td><?= $d['debt_amount_usd'] ?></td>
                                <td><?= $d['paid_amount_afg'] ?></td>
                                <td><?= $d['paid_amount_usd'] ?></td>
                                <td><?= $d['remaining_afg'] ?></td>
                                <td><?= $d['remaining_usd'] ?></td>
                                <td><?= $d['created_at'] ?></td>
                                <td>
                                    <span class="action-icons edit" onclick="editDebt(<?= $d['debt_id'] ?>)">✏</span>
                                    <a href="?delete=<?= $d['debt_id'] ?>" onclick="return confirm('آیا مطمئن هستید؟')"
                                        class="action-icons delete">🗑</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <script>
            function resetForm() {
                document.getElementById('debtForm').reset();
                document.getElementById('debt_id').value = "";
                document.getElementById('saveBtn').style.display = "block";
                document.getElementById('updateBtn').style.display = "none";
            }

            function editDebt(id) {
                fetch('?get=' + id)
                    .then(res => res.json())
                    .then(data => {
                        document.getElementById('debt_id').value = data.debt_id;
                        document.getElementById('customer_id').value = data.customer_id;
                        document.getElementById('debt_amount_afg').value = data.debt_amount_afg;
                        document.getElementById('debt_amount_usd').value = data.debt_amount_usd;
                        document.getElementById('paid_amount_afg').value = data.paid_amount_afg;
                        document.getElementById('paid_amount_usd').value = data.paid_amount_usd;
                        document.getElementById('created_at').value = data.created_at;

                        document.getElementById('saveBtn').style.display = "none";
                        document.getElementById('updateBtn').style.display = "block";
                    });
            }
        </script>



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






        <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
        <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
        <script src="/jQuery/lib/bootstrap.min.js"></script>
        <script src="calender/calender-timezone-fixed.js"></script>
        <script src="calender/kamadatepicker.min.js"></script>

</body>

</html>