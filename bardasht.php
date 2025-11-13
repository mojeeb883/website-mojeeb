<?php
$conn = new mysqli("localhost", "root", "", "mojeeb_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$id = $name = $author = $lastname = $amount_usd = $amount_afn = $withdrawal_date = "";

// ویرایش
if (isset($_GET['edit'])) {
    $edit_id = (int) $_GET['edit'];
    $res = $conn->query("SELECT * FROM withdrawals WHERE id=$edit_id");
    if ($res && $res->num_rows > 0) {
        $row = $res->fetch_assoc();
        $id = $row['id'];
        $name = $row['name'];
        $author = $row['author'];
        $lastname = $row['lastname'];
        $amount_usd = $row['amount_usd'];
        $amount_afn = $row['amount_afn'];
        $withdrawal_date = $row['withdrawal_date'];
    }
}

// ثبت یا بروزرسانی
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save'])) {
    $id = (int) $_POST['id'];
    $name = $conn->real_escape_string($_POST['name']);
    $author = $conn->real_escape_string($_POST['author']);
    $lastname = $conn->real_escape_string($_POST['lastname']);
    $amount_usd = (float) $_POST['amount_usd'];
    $amount_afn = (float) $_POST['amount_afn'];
    $w_date = $_POST['withdrawal_date'];

    if ($id > 0) {
        $sql = "UPDATE withdrawals SET 
                name='$name', author='$author', lastname='$lastname',
                amount_usd='$amount_usd', amount_afn='$amount_afn', withdrawal_date='$w_date'
                WHERE id=$id";
    } else {
        $sql = "INSERT INTO withdrawals (name, author, lastname, amount_usd, amount_afn, withdrawal_date)
                VALUES ('$name', '$author', '$lastname', '$amount_usd', '$amount_afn', '$w_date')";
    }

    if ($conn->query($sql) === FALSE) {
        die("Error: " . $conn->error);
    }
    header("Location: bardasht.php");
    exit;
}

// حذف
if (isset($_GET['delete'])) {
    $del_id = (int) $_GET['delete'];
    if ($conn->query("DELETE FROM withdrawals WHERE id=$del_id") === FALSE) {
        die("Delete Error: " . $conn->error);
    }
    header("Location: bardasht.php");
    exit;
}

$result = $conn->query("SELECT * FROM withdrawals ORDER BY id DESC");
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

        /* کلاس عمومی برای آیکن‌ها */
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

        .remote{
            width: 100% !important;
        }
        .language input{
            width: 130px !important;
            height: 30px;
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
            <!-- فرم سمت چپ -->
            <div class="form-box">
                <h3><?= $id ? "ویرایش برداشت" : "ایجاد حساب برای برداشت کنندگان" ?></h3>
                <form method="POST">
                    <input type="hidden" name="id" value="<?= $id ?>">
                    <label>اسم برداشت کننده</label>
                    <input type="text" name="name" value="<?= $name ?>" required>
                    <label>مؤلف</label>
                    <input type="text" name="author" value="<?= $author ?>">
                    <label>تخلص</label>
                    <input type="text" name="lastname" value="<?= $lastname ?>">
                    <label>برداشت (USD)</label>
                    <input type="text" name="amount_usd" value="<?= $amount_usd ?>">
                    <label>برداشت (AFN)</label>
                    <input type="text" name="amount_afn" value="<?= $amount_afn ?>">
                    <label>تاریخ برداشت</label>
                    <input type="text" id="adsDate" class="remote"  name="withdrawal_date" value="<?= $withdrawal_date ?>">
                    <div class="btn-group">
                        <button type="submit" name="save"
                            class="submit-btn"><?= $id ? "بروزرسانی" : "ثبت شود" ?></button>
                    </div>
                </form>
            </div>


            <!-- جدول سمت راست -->
            <div class="list">
                <table>
                    <thead>
                        <tr>
                            <th>شماره</th>
                            <th>اسم</th>
                            <th>مؤلف</th>
                            <th>برداشت $</th>
                            <th>برداشت AFG</th>
                            <th>تخلص</th>
                            <th>تاریخ برداشت</th>
                            <th>عملیات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= $row['id'] ?></td>
                                <td><?= $row['name'] ?></td>
                                <td><?= $row['author'] ?></td>
                                <td><?= $row['amount_usd'] ?></td>
                                <td><?= $row['amount_afn'] ?></td>
                                <td><?= $row['lastname'] ?></td>
                                <td><?= $row['withdrawal_date'] ?></td>
                                <td>
                                    <a href="?edit=<?= $row['id'] ?>" class="action-icons edit">
                                        <ion-icon name="pencil-outline"></ion-icon>
                                    </a>
                                    <a href="?delete=<?= $row['id'] ?>" onclick="return confirm('آیا مطمئن هستید؟')"
                                        class="action-icons delete">
                                        <ion-icon name="trash-outline" class=""></ion-icon>
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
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





        <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
        <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
        <script src="jQuery/lib/bootstrap.min.js"></script>
        <script src="calender/calender-timezone-fixed.js"></script>
        <script src="calender/kamadatepicker.min.js"></script>
</body>

</html>