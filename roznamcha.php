<?php
session_start();
$conn = new mysqli("localhost", "root", "", "mojeeb_db");
if ($conn->connect_error)
    die("اتصال ناکام شد: " . $conn->connect_error);

$editData = null;

// گرفتن داده برای ویرایش
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $res = $conn->query("SELECT * FROM roznamcha WHERE id=$id");
    $editData = $res->fetch_assoc();
    if ($editData === false)
        $editData = null;
}

// ثبت رکورد
if (isset($_POST['action']) && $_POST['action'] === 'save') {
    $bill_no = $_POST['bill_no'];
    $person_name = $_POST['person_name'];
    $amount_afn = $_POST['amount_afn'];
    $amount_usd = $_POST['amount_usd'];
    $type = 'نقده'; // همیشه نقده
    $description = $_POST['description'];
    $date_shamsi = $_POST['date_shamsi'];

    $stmt = $conn->prepare("INSERT INTO roznamcha (bill_no, person_name, amount_afn, amount_usd, type, description, date_shamsi) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssddss", $bill_no, $person_name, $amount_afn, $amount_usd, $type, $description, $date_shamsi);
    if ($stmt->execute()) {
        $_SESSION['flash'] = ['msg' => 'موفقانه ثبت شد ✅', 'type' => 'success'];
    } else {
        $_SESSION['flash'] = ['msg' => 'خطا در ثبت ❌', 'type' => 'danger'];
    }
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// ویرایش رکورد
if (isset($_POST['action']) && $_POST['action'] === 'update') {
    $id = $_POST['id'];
    $bill_no = $_POST['bill_no'];
    $person_name = $_POST['person_name'];
    $amount_afn = $_POST['amount_afn'];
    $amount_usd = $_POST['amount_usd'];
    $type = 'نقده'; // همیشه نقده
    $description = $_POST['description'];
    $date_shamsi = $_POST['date_shamsi'];

    $stmt = $conn->prepare("UPDATE roznamcha SET bill_no=?, person_name=?, amount_afn=?, amount_usd=?, type=?, description=?, date_shamsi=? WHERE id=?");
    $stmt->bind_param("sssddssi", $bill_no, $person_name, $amount_afn, $amount_usd, $type, $description, $date_shamsi, $id);
    $stmt->execute();
    $_SESSION['flash'] = ['msg' => 'ویرایش موفقانه انجام شد ✏', 'type' => 'success'];
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// حذف رکورد
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM roznamcha WHERE id=$id");
    $_SESSION['flash'] = ['msg' => 'رکورد حذف شد ❌', 'type' => 'danger'];
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// گرفتن لیست رکوردها
$result = $conn->query("SELECT * FROM roznamcha ORDER BY id DESC");
?>



<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>روزنامچه دوکان</title>
    <link rel="stylesheet" href="jQuery/lib/bootstrap.min.css">
    <link rel="stylesheet" href="style4.css">
    <link rel="stylesheet" href="calender/kamadatepicker.min.css">
    <style>
        body {
            font-family: Tahoma;
            padding: 10px;
            background: #f0f0f0;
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
            display: flex;
            align-items: center;
            background: #333;
            padding: 5px 10px;
            border-radius: 8px;
            gap: 8px;
        }

        .searchbox input {
            flex-grow: 1;
            background: transparent;
            border: none;
            color: white;
            text-align: center;
            font-size: 16px;
        }

        .language input {
            background: #333;
            border: none;
            padding: 5px 10px;
            border-radius: 6px;
            color: white;
            cursor: pointer;
        }

        .main-section {
            display: flex;
            gap: 30px;
            align-items: flex-start;
        }

        .form-box {
            flex: 0 0 300px;
            background: #222;
            padding: 20px;
            border-radius: 10px;
        }

        .form-box h3 {
            margin-top: 0;
            margin-bottom: 15px;
            font-size: 20px;
            color: white;
        }

        .form-box label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
            color: white;
        }

        .form-box input,
        .form-box select,
        .form-box textarea {
            width: 100%;
            padding: 8px;
            margin-top: 10px;
            border-radius: 6px;
            border: none;
            background: #333;
            color: white;
        }

        .btn-group {
            margin-top: 20px;
            display: flex;
            gap: 15px;
        }

        .submit-btn {
            flex: 1;
            padding: 10px 0;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            background: #4caf50;
            color: white;
            cursor: pointer;
        }

        .submit-btn:hover {
            background: #45a045;
        }

        .cancel-btn {
            flex: 1;
            padding: 10px 0;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            background: #f44336;
            color: white;
            cursor: pointer;
        }

        .list {
            flex: 1;
            overflow-x: auto;
            background: #486aab;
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
            background: #343434;
            padding: 12px 8px;
        }

        tbody td {
            padding: 10px 6px;
            border-bottom: 1px solid #edecec;
        }

        tbody tr:hover {
            background: #333;
        }

        .action-icons {
            padding: 4px 8px;
            border-radius: 5px;
            color: white;
            text-decoration: none;
        }

        .edit {
            background-color: #4caf50;
            font-size: 19px;
        }

        .delete {
            background-color: #f44336;
            font-size: 19px;
        }

        .edit:hover {
            background-color: #4caf4fcf;
            transform: scale(1.1);
        }

        .delete:hover {
            background-color: #f44336bf;
            transform: scale(1.1);
        }

        .flash-message {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            padding: 15px 25px;
            border-radius: 8px;
            color: white;
            font-size: 18px;
            z-index: 9999;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
        }

        .flash-message.success {
            background-color: #4caf50;
        }

        .flash-message.danger {
            background-color: #f44336;
        }

        .language input {
            width: 130px;
            height: 25px;
            padding: 3px;
        }
        .fayat{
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

        <?php if (isset($_SESSION['flash'])): ?>
            <div class="flash-message <?= $_SESSION['flash']['type'] ?>" id="flashMessage">
                <?= $_SESSION['flash']['msg'] ?>
            </div>
            <?php unset($_SESSION['flash']); endif; ?>

        <div class="main-section">
            <div class="form-box">
                <h3><?= $editData ? 'ویرایش رکورد' : 'ثبت معامله جدید' ?></h3>
                <form method="post">
                    <input type="hidden" name="id" value="<?= $editData['id'] ?? '' ?>">
                    <input type="hidden" name="action" value="<?= $editData ? 'update' : 'save' ?>">

                    <label>نمبر بل:</label>
                    <input type="text" name="bill_no" value="<?= $editData['bill_no'] ?? '' ?>" required>

                    <label>اسم شخص/شرکت:</label>
                    <input type="text" name="person_name" value="<?= $editData['person_name'] ?? '' ?>" required>

                    <label>مقدار AFN:</label>
                    <input type="text" step="0.01" name="amount_afn" value="<?= $editData['amount_afn'] ?? '' ?>">

                    <label>مقدار USD:</label>
                    <input type="text" step="0.01" name="amount_usd" value="<?= $editData['amount_usd'] ?? '' ?>">

                    <!-- نوع معامله همیشه نقده -->
                    <label>نوع معامله:</label>
                    <input type="text" name="type" value="نقده" readonly
                        style="background:#4caf50; color:white; text-align:center; border:none; padding:8px; border-radius:5px;">

                    <label>توضیحات:</label>
                    <textarea name="description"><?= $editData['description'] ?? '' ?></textarea>

                    <label>تاریخ :</label>
                    <input type="text" class="fayat" id="adsDate" name="date_shamsi" value="<?= $editData['date_shamsi'] ?? '' ?>"
                        required>

                    <div class="btn-group">
                        <button type="submit" class="submit-btn"><?= $editData ? 'ویرایش شود' : 'ثبت شود' ?></button>
                    </div>
                </form>
            </div>

            <div class="list">
                <table>
                    <thead>
                        <tr style="background:#343434; color:white;">
                            <th>#</th>
                            <th>نمبر بل</th>
                            <th>اسم</th>
                            <th>AFN</th>
                            <th>USD</th>
                            <th>نوع معامله</th>
                            <th>توضیحات</th>
                            <th>تاریخ</th>
                            <th>عملیات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr style="color:white; text-align:center;">
                                <td><?= $row['id'] ?></td>
                                <td><?= htmlspecialchars($row['bill_no']) ?></td>
                                <td><?= htmlspecialchars($row['person_name']) ?></td>
                                <td><?= number_format($row['amount_afn'], 2) ?></td>
                                <td><?= number_format($row['amount_usd'], 2) ?></td>
                                <td>نقده</td>
                                <td><?= htmlspecialchars($row['description']) ?></td>
                                <td><?= $row['date_shamsi'] ?></td>
                                <td>
                                    <a href="?edit=<?= $row['id'] ?>" class="action-icons edit" title="ویرایش">✏</a>
                                    <a href="?delete=<?= $row['id'] ?>" class="action-icons delete"
                                        onclick="return confirm('مطمین هستید حذف شود؟')" title="حذف">🗑</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>


            <script>
                setTimeout(function () {
                    var flash = document.getElementById('flashMessage');
                    if (flash) { flash.style.opacity = '0'; setTimeout(() => flash.remove(), 500); }
                }, 3000);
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



            <script src="jQuery/lib/bootstrap.min.js"></script>
            <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
            <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
            <script src="calender/calender-timezone-fixed.js"></script>
            <script src="calender/kamadatepicker.min.js"></script>
</body>

</html>