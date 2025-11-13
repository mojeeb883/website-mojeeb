<?php
session_start(); // حتما اول فایل session را شروع کن

$conn = new mysqli("localhost", "root", "", "mojeeb_db");
if ($conn->connect_error)
    die("اتصال ناکام شد: " . $conn->connect_error);

// ثبت تامین‌کننده
if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    $stmt = $conn->prepare("INSERT INTO suppliers (name, phone, address) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $phone, $address);
    $stmt->execute();
    $stmt->close();

    $_SESSION['success'] = "تامین‌کننده با موفقیت اضافه شد!";
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// ویرایش تامین‌کننده
if (isset($_POST['edit'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    $stmt = $conn->prepare("UPDATE suppliers SET name=?, phone=?, address=? WHERE supplier_id=?");
    $stmt->bind_param("sssi", $name, $phone, $address, $id);
    $stmt->execute();
    $stmt->close();

    $_SESSION['success'] = "تامین‌کننده با موفقیت ویرایش شد!";
    header("Location: " . $_SERVER['PHP_SELF']); // ریدایرکت به صفحه اصلی بدون edit_id
    exit;
}

// حذف تامین‌کننده
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM suppliers WHERE supplier_id=$id");
    $_SESSION['success'] = "تامین‌کننده با موفقیت حذف شد!";
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// دریافت همه تامین‌کننده‌ها
$result = $conn->query("SELECT * FROM suppliers ORDER BY supplier_id ASC");

// پیام موفقیت
$success = "";
if (isset($_SESSION['success'])) {
    $success = $_SESSION['success'];
    unset($_SESSION['success']); // بعد از یکبار نمایش پاک می‌شود
}

// داده‌های فرم ویرایش
$edit_id = $edit_name = $edit_phone = $edit_address = "";
if (isset($_GET['edit_id'])) {
    $edit_id = intval($_GET['edit_id']);
    $row = $conn->query("SELECT * FROM suppliers WHERE supplier_id=$edit_id")->fetch_assoc();
    if ($row) {
        $edit_name = $row['name'];
        $edit_phone = $row['phone'];
        $edit_address = $row['address'];
    }
}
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
            height: 60vh;
            /* عرض ثابت */
            background-color: #222;
            padding: 20px;
            border-radius: 10px;
        }

        .form-box h3 {
            margin-top: 0;
            margin-bottom: 15px;
            font-size: 20px;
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
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 6px 10px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 18px;
            user-select: none;
            transition: transform 0.2s, background-color 0.3s;
            text-decoration: none;
            color: white;
            /* رنگ متن سفید */
        }

        /* آیکن ویرایش - سبز */
        .edit {
            background-color: #4caf50;
        }

        .edit:hover {
            background-color: #45a045;
            /* هاور سبز تیره‌تر */
            transform: scale(1.1);
            /* کمی بزرگ شدن */
        }

        /* آیکن حذف - قرمز */
        .delete {
            background-color: #f44336;
        }

        .delete:hover {
            background-color: #d7372f;
            /* هاور قرمز تیره‌تر */
            transform: scale(1.1);
            /* کمی بزرگ شدن */
        }


        .success-msg {
            position: fixed;
            /* ثابت روی صفحه */
            top: 50%;
            /* وسط عمودی */
            left: 50%;
            /* وسط افقی */
            transform: translate(-50%, -50%);
            /* تنظیم دقیق وسط */
            padding: 15px 25px;
            /* فاصله داخلی */
            background-color: #4caf50;
            color: white;
            border-radius: 8px;
            font-size: 18px;
            z-index: 1000;
            /* همیشه روی عناصر دیگر */
            text-align: center;
            /* متن وسط */
            opacity: 1;
            /* برای انیمیشن محو شدن */
            transition: opacity 0.8s;
            /* انیمیشن ناپدید شدن */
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
                    <input type="text" placeholder="جستجو" />
                </div>
                <div class="language">
                    <input type="text" id="adsDate">
                </div>
            </div>
        </div>

        <?php if ($success): ?>
            <div id="flashMessage" class="success-msg"><?= $success ?></div>
            <script>
                let flash = document.getElementById('flashMessage');
                flash.style.opacity = 1;
                setTimeout(() => { flash.style.opacity = 0; }, 3000);
            </script>
        <?php endif; ?>



        <div class="main-section">
            <!-- فرم -->
            <div class="form-box">
                <h3><?= isset($_GET['edit_id']) ? "ویرایش تامین‌کننده" : "اضافه کردن تامین‌کننده" ?></h3>

                <?php
                $edit_id = $edit_name = $edit_phone = $edit_address = "";
                if (isset($_GET['edit_id'])) {
                    $edit_id = intval($_GET['edit_id']);
                    $row = $conn->query("SELECT * FROM suppliers WHERE supplier_id=$edit_id")->fetch_assoc();
                    $edit_name = $row['name'];
                    $edit_phone = $row['phone'];
                    $edit_address = $row['address'];
                }
                ?>

                <form method="POST">
                    <input type="hidden" name="id" value="<?= $edit_id ?>">
                    <label>نام تامین‌کننده</label>
                    <input type="text" name="name" value="<?= $edit_name ?>" required>
                    <label>شماره تماس</label>
                    <input type="text" name="phone" value="<?= $edit_phone ?>" required>
                    <label>آدرس</label>
                    <input type="text" name="address" value="<?= $edit_address ?>" required>

                    <div class="btn-group">
                        <button type="submit" name="<?= isset($_GET['edit_id']) ? 'edit' : 'add' ?>" class="submit-btn">
                            <?= isset($_GET['edit_id']) ? 'ویرایش شود' : 'ثبت شود' ?>
                        </button>
                        <button type="reset" class="cancel-btn"
                            onclick="window.location='<?= $_SERVER['PHP_SELF'] ?>';">کنسل شود</button>
                    </div>
                </form>
            </div>

            <!-- جدول -->
            <div class="list">
                <table>
                    <thead>
                        <tr>
                            <th>شماره</th>
                            <th>نام تامین‌کننده</th>
                            <th>شماره تماس</th>
                            <th>آدرس</th>
                            <th>عملیات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result->num_rows > 0):
                            while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?= $row['supplier_id'] ?></td>
                                    <td><?= htmlspecialchars($row['name']) ?></td>
                                    <td><?= htmlspecialchars($row['phone']) ?></td>
                                    <td><?= htmlspecialchars($row['address']) ?></td>
                                    <td>
                                        <a href="?edit_id=<?= $row['supplier_id'] ?>" class="action-icons edit">✏</a>
                                        <a href="?delete=<?= $row['supplier_id'] ?>" class="action-icons delete"
                                            onclick="return confirm('آیا مطمئن هستید؟')">🗑</a>
                                    </td>
                                </tr>
                            <?php endwhile; else: ?>
                            <tr>
                                <td colspan="5">هیچ تامین‌کننده‌ای ثبت نشده است.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        // بعد از 3 ثانیه پیام موفقیت محو شود
        setTimeout(function () {
            const msg = document.querySelector('.success-msg');
            if (msg) {
                msg.style.transition = "opacity 0.8s";
                msg.style.opacity = 0;
                setTimeout(() => msg.remove(), 800); // حذف کامل بعد از انیمیشن
            }
        }, 3000);
    </script>


    <script src="jQuery/lib/bootstrap.min.js"></script>
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    <script src="calender/calender-timezone-fixed.js"></script>
    <script src="calender/kamadatepicker.min.js"></script>
</body>

</html>