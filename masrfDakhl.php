<?php
$db_server = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "mojeeb-db";
$conn = "";

try {
    $conn = mysqli_connect(
        $db_server,
        $db_user,
        $db_pass,
        $db_name
    );
} catch (mysqli_sql_exception) {
    echo "you are not connected";
}
$conn = new mysqli("localhost", "root", "", "mojeeb-db");
if ($conn->connect_error)
    die("Connection failed: " . $conn->connect_error);
?>

<!DOCTYPE html>
<html lang="en" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="jQuery/lib/bootstrap.min.css">
    <link rel="stylesheet" href="style3.css">
</head>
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
        width: 130px;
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

    .searchbox ion-icon {
        color: white;
        font-size: 15px;
        position: absolute;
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
        font-size: 13px;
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

    .action-icons {
        cursor: pointer;
        margin: 0 4px;
        font-size: 18px;
        user-select: none;
    }

    .edit {
        color: #4caf50;
    }

    .delete {
        color: #f44336;
    }
</style>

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
                    <input type="date" />
                </div>
            </div>
        </div>

        <div class="main-section">
            <!-- فرم سمت چپ -->
            <div class="form-box">
                <h3>ایجاد حساب جدید</h3>
                <form>
                    <label>اسم صراف یا بانک</label>
                    <input type="text" placeholder="نام شرکت یا مکان" required>

                    <label>شماره تماس</label>
                    <input type="text" placeholder="شماره تماس" required>

                    <label>آدرس</label>
                    <input type="text" placeholder="آدرس" required>

                    <div class="btn-group">
                        <button type="submit" class="submit-btn">ثبت شود</button>

                    </div>
                </form>
            </div>

            <!-- جدول سمت راست -->
            <div class="list">
                <table>
                    <thead>
                        <tr>
                            <th>شماره</th>
                            <th>درج حساب/سرک</th>
                            <th>شماره تماس</th>
                            <th>طلب گرفت</th>
                            <th>راپور</th>
                            <th>حذف</th>
                            <th>جابجا کردن</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>hhhh</td>
                            <td>hhhh</td>
                            <td>hhhh</td>
                            <td>hhhh</td>
                            <td>
                                <span class="action-icons delete">🗑</span>
                            </td>
                            <td>
                                <span class="action-icons edit">✏</span>
                                <span class="action-icons delete">🗑</span>
                            </td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>hhhh</td>
                            <td>hhhh</td>
                            <td>hhhh</td>
                            <td>hhhh</td>
                            <td>
                                <span class="action-icons delete">🗑</span>
                            </td>

                            <td>
                                <span class="action-icons edit">✏</span>
                                <span class="action-icons delete">🗑</span>
                            </td>
                        </tr>
                        <tr>
                            <td>3</td>
                            <td>hhhh</td>
                            <td>hhhh</td>
                            <td>hhhh</td>
                            <td>hhhh</td>
                            <td>
                                <span class="action-icons delete">🗑</span>
                            </td>

                            <td>
                                <span class="action-icons edit">✏</span>
                                <span class="action-icons delete">🗑</span>
                            </td>
                        </tr>
                        <!-- بقیه ردیف‌ها -->
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</body>

</html>