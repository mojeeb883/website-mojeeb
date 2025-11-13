<?php
$conn = new mysqli("localhost", "root", "", "mojeeb_db");
if ($conn->connect_error)
    die("Connection failed: " . $conn->connect_error);

// تغییر وضعیت فعال/غیرفعال
if (isset($_GET['toggle_id'])) {
    $toggle_id = intval($_GET['toggle_id']);
    $res = $conn->query("SELECT status FROM financial WHERE id=$toggle_id");
    if ($res && $res->num_rows > 0) {
        $status = $res->fetch_assoc()['status'];
        $new_status = $status === 'active' ? 'inactive' : 'active';
        if ($conn->query("UPDATE financial SET status='$new_status' WHERE id=$toggle_id")) {
            header("Location: " . $_SERVER['PHP_SELF'] . "?msg=" . urlencode("وضعیت تغییر کرد ✅") . "&status=1");
        } else {
            header("Location: " . $_SERVER['PHP_SELF'] . "?msg=" . urlencode("خطا در تغییر وضعیت ❌") . "&status=0");
        }
        exit;
    }
}

// حذف رکورد
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    if ($conn->query("DELETE FROM financial WHERE id=$delete_id")) {
        header("Location: " . $_SERVER['PHP_SELF'] . "?msg=" . urlencode("حذف با موفقیت انجام شد ✅") . "&status=1");
    } else {
        header("Location: " . $_SERVER['PHP_SELF'] . "?msg=" . urlencode("خطا در حذف ❌") . "&status=0");
    }
    exit;
}

// ثبت یا ویرایش تراکنش
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? null;
    $description = $_POST['description'];
    $capital = floatval($_POST['capital']);
    $expense = floatval($_POST['expense']);
    $profit = floatval($_POST['profit']);
    $withdrawals = floatval($_POST['withdrawals']);

    if ($id) {
        // ویرایش
        $stmt = $conn->prepare("UPDATE financial 
            SET description=?, capital=?, expense=?, profit=?, withdrawals=? 
            WHERE id=?");
        $stmt->bind_param("sddddi", $description, $capital, $expense, $profit, $withdrawals, $id);
        if ($stmt->execute()) {
            header("Location: " . $_SERVER['PHP_SELF'] . "?msg=" . urlencode("ویرایش با موفقیت انجام شد ✅") . "&status=1");
        } else {
            header("Location: " . $_SERVER['PHP_SELF'] . "?msg=" . urlencode("خطا در ویرایش ❌") . "&status=0");
        }
        $stmt->close();
    } else {
        // ثبت جدید
        $stmt = $conn->prepare("INSERT INTO financial (description, capital, expense, profit, withdrawals) 
            VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sdddd", $description, $capital, $expense, $profit, $withdrawals);
        if ($stmt->execute()) {
            header("Location: " . $_SERVER['PHP_SELF'] . "?msg=" . urlencode("ثبت با موفقیت انجام شد ✅") . "&status=1");
        } else {
            header("Location: " . $_SERVER['PHP_SELF'] . "?msg=" . urlencode("خطا در ثبت ❌") . "&status=0");
        }
        $stmt->close();
    }
    exit;
}

// گرفتن همه رکوردها
$result = $conn->query("SELECT * FROM financial ORDER BY created_at DESC");
?>



<!DOCTYPE html>
<html lang="en" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- <link rel="stylesheet" href="jQuery/lib/bootstrap.min.css"> -->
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
            height: 93vh;
            /* عرض ثابت */
            background-color: #222;
            padding: 20px;
            border-radius: 10px;
        }

        .form-box h3 {
            margin-top: 0;
            margin-bottom: 15px;
            font-size: 23px;
        }

        .form-box label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        .form-box input[type="text"] {
            width: 100%;
            padding: 8px;
            /* margin-top: 10px; */
            border-radius: 6px;
            border: none;
            outline: none;
            font-size: 16px;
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
            display: flex;
            flex-direction: column;
            align-items: center;
            cursor: pointer;
            width: 100%;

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

        .btn-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 35px;
            height: 35px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            font-size: 20px;
            transition: 0.3s;
            margin: 2px;
            color: white;
            text-decoration: none;
        }

        .btn-icon ion-icon {
            font-size: 20px;
        }

        .btn-icon.edit {
            background-color: #28a745;
            /* سبز */
        }

        .btn-icon.edit:hover {
            background-color: #218838;
        }

        .btn-icon.delete {
            background-color: #dc3545;
            /* قرمز */
        }

        .btn-icon.delete:hover {
            background-color: #c82333;
        }


        .list a {
            background-color: rgb(44, 44, 44);
            padding: 5px;
            color: white;
            border-radius: 10px;
            width: 50px;
            align-items: center;
            list-style: none;
            text-decoration: none;
            text-align: center;

        }

        .list a:hover {
            background-color: #333;
        }

        h2 {
            color: white;
        }

        .tototo {
            width: 100% !important;
        }

        .flash-message {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            /* وسط صفحه افقی و عمودی */
            padding: 20px 40px;
            border-radius: 12px;
            font-size: 18px;
            font-weight: bold;
            color: #fff;
            z-index: 1000;
            opacity: 0.95;
            text-align: center;
            animation: fadeOut 4s forwards;
            /* محو شدن خودکار */
        }

        .flash-message.success {
            background-color: #28a745;
            /* سبز برای ثبت/ویرایش */
        }

        .flash-message.error {
            background-color: #dc3545;
            /* سرخ برای حذف/خطا */
        }

        @keyframes fadeOut {
            0% {
                opacity: 1;
            }

            80% {
                opacity: 1;
            }

            100% {
                opacity: 0;
                display: none;
            }
        }
        .language input{
            width: 130px !important;
        }
    </style>
</head>

<body>
    <?php if (isset($_GET['msg'])): ?>
        <div class="flash-message <?= $_GET['status'] == 1 ? 'success' : 'error' ?>">
            <?= htmlspecialchars($_GET['msg']) ?>
        </div>

        <script>
            // بعد از نمایش پیام، پارامتر msg و status را از URL حذف می‌کنیم
            if (window.history.replaceState) {
                const url = new URL(window.location);
                url.searchParams.delete('msg');
                url.searchParams.delete('status');
                window.history.replaceState(null, null, url.pathname);
            }
        </script>
    <?php endif; ?>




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


        <!-- <div id="flashMessage"
            style="display:none; position:fixed; top:10%; left:50%; transform:translateX(-50%); padding:15px 25px; border-radius:10px; font-size:16px; z-index:1000;">
        </div> -->

        <div class="main-section">
            <!-- فرم ثبت/ویرایش -->
            <div class="form-box">
                <h3>ثبت/ویرایش تراکنش</h3>
                <form method="POST">
                    <input type="hidden" name="id" id="edit-id">
                    <label>توضیح:</label>
                    <input type="text" name="description" id="description" required>
                    <label>سرمایه:</label>
                    <input type="text" name="capital" id="capital" required>
                    <label>مصارف متفرقه:</label>
                    <input type="text" name="expense" id="expense" required>
                    <label>سود/درآمد:</label>
                    <input type="text" name="profit" id="profit" required>
                    <label>برداشت از دوکان:</label>
                    <input type="text" name="withdrawals" id="withdrawals" required>
                    <label>تاریخ</label>
                    <input type="text" name="created_at" class="tototo" id="adsDate" required>
                    <div class="btn-group">
                        <button type="submit" class="submit-btn">ثبت/ویرایش</button>
                        <button type="reset" class="cancel-btn">کنسل</button>
                    </div>
                </form>
            </div>

            <!-- جدول نمایش -->
            <div class="list">
                <h2>لیست تراکنش‌های مالی</h2>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>توضیح</th>
                            <th>سرمایه</th>
                            <th>مصارف</th>
                            <th>سود/درآمد</th>
                            <th>برداشت</th>
                            <th>بیلانس</th>
                            <th>تاریخ</th>
                            <th>وضعیت</th>
                            <th>عملیات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result->num_rows > 0): ?>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?= $row['id'] ?></td>
                                    <td><?= htmlspecialchars($row['description']) ?></td>
                                    <td><?= $row['capital'] ?></td>
                                    <td><?= $row['expense'] ?></td>
                                    <td><?= $row['profit'] ?></td>
                                    <td><?= $row['withdrawals'] ?></td>
                                    <td><?= $row['balance'] ?></td>
                                    <td><?= $row['created_at'] ?></td>
                                    <td>
                                        <a class="toggle" href="?toggle_id=<?= $row['id'] ?>">
                                            <?= $row['status'] === 'active' ? '✅ فعال' : '❌ غیر فعال' ?>
                                        </a>
                                    </td>
                                    <td>
                                        <!-- دکمه ویرایش -->
                                        <button class="btn-icon edit"
                                            onclick="editRow(<?= $row['id'] ?>,'<?= htmlspecialchars($row['description'], ENT_QUOTES) ?>',<?= $row['capital'] ?>,<?= $row['expense'] ?>,<?= $row['profit'] ?>,<?= $row['withdrawals'] ?>)"
                                            title="ویرایش">
                                            <ion-icon name="create-outline"></ion-icon>
                                        </button>

                                        <!-- دکمه حذف -->
                                        <a class="btn-icon delete" href="?delete_id=<?= $row['id'] ?>"
                                            onclick="return confirm('آیا مطمئن هستید؟')" title="حذف">
                                            <ion-icon name="trash-outline"></ion-icon>
                                        </a>
                                    </td>

                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="9">هیچ رکوردی موجود نیست</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <script>
            function editRow(id, description, capital, expense, profit, withdrawals) {
                document.getElementById('edit-id').value = id;
                document.getElementById('description').value = description;
                document.getElementById('capital').value = capital;
                document.getElementById('expense').value = expense;
                document.getElementById('profit').value = profit;
                document.getElementById('withdrawals').value = withdrawals;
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



        <!-- <script src="jQuery/libootstrap.min.js"></script> -->
        <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
        <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
        <script src="calender/calender-timezone-fixed.js"></script>
        <script src="calender/kamadatepicker.min.js"></script>
</body>

</html>
<?php $conn->close(); ?>