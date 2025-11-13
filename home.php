<?php

session_start();
$db_server = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "mojeeb_db";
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
// $conn = new mysqli("localhost", "root", "", "mojeeb_db");
if ($conn->connect_error)
    die("Connection failed: " . $conn->connect_error);
// اتصال به دیتابیس
$conn = new mysqli("localhost", "root", "", "mojeeb_db");

// بررسی اتصال
if ($conn->connect_error) {
    die("❌ اتصال ناکام شد: " . $conn->connect_error);

}

// --- داده‌ها ---
$result = $conn->query("SELECT COUNT(*) AS total FROM products");
$total_products = $result->fetch_assoc()['total'] ?? 0;

$result = $conn->query("SELECT COUNT(*) AS total 
                        FROM customers 
                        WHERE MONTH(created_at) = MONTH(CURDATE()) 
                        AND YEAR(created_at) = YEAR(CURDATE())");
$new_customers = $result->fetch_assoc()['total'] ?? 0;

$result = $conn->query("SELECT SUM(quantity) AS total 
                        FROM products 
                        WHERE YEAR(created_at) = YEAR(CURDATE())");
$annual_profit = $result->fetch_assoc()['total'] ?? 0;

// --- تصاویر اسلایدر ---
$images = ["2025_08_13_09_45_IMG_8638.JPG", "2025_08_13_09_45_IMG_8638.JPG", "2025_08_13_09_45_IMG_8638.JPG"]; // مسیر تصاویر خودت
require_once("chart.php");
?>



<!DOCTYPE html>
<html lang="en" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>mojeebNoori </title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="jQuery/lib/bootstrap.min.css">
    <link rel="stylesheet" href="calender/kamadatepicker.min.css">
    <style>
        /* 
        body { */
        /* background-color: #121212; */
        /* color: white; */
        /* font-family: Tahoma, sans-serif;
            margin: 0;
            padding: 10px;
        } */

        .content {
            position: relative;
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
            width: 50px;
            height: 50px;
            object-fit: cover;

            border-radius: 50%;
        }

        .logoright p {
            white-space: nowrap;
            color: white;
            position: absolute;
            top: 20px;
            left: 78vw;
        }

        .searchbox {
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
            top: 5px;
            right: 5px;
        }

        .searchbox input[type="text"] {
            flex-grow: 1;
            background: transparent;
            border: none;
            outline: none;
            color: white;
            text-align: center;
            /* font-size: 16px; */
        }

        .language input[type="date"] {
            background: #333;
            border: none;
            padding: 5px 10px;
            border-radius: 6px;
            color: white;
            cursor: pointer;
            position: relative;
        }


        .main-section {
            display: flex;
            gap: 30px;
            align-items: flex-start;
        }


        .form-box {
            flex: 0 0 330px;
            height: 120vh;
            background-color: #222;
            padding: 20px;
            border-radius: 10px;
        }



        .form-box label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        .form-box input[type="text"] {
            width: 100%;
            border-radius: 6px;
            border: none;
            outline: none;
            background-color: #333;
            color: white;
            margin-top: 4px;
            /* font-size: 10px; */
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

        /* جدول سمت راست */
        .list {
            flex: 1;
            overflow-x: auto;
            background-color: #486aab;
            border-radius: 10px;
            padding: 10px;
            width: 900px;

        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: center;
            color: white;

        }

        h2 {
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

        .boxcard ion-icon {
            font-size: 24px !important;
            background-color: orange;
            padding: 10px;
            border-radius: 10px;
            color: white;
            /* margin-top: 13px; */
        }

        .boxcard ion-icon:nth-of-type(3) {
            font-size: 15px !important;
            background-color: red;
            padding: 10px;
            border-radius: 10px;
            color: white;
            margin-top: 13px;
        }

        .boxcard h5 {
            font-size: 24px;
        }

        .boxcard p {
            display: flex;
            flex-direction: column;
            align-items: start;

            margin-top: 14px;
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
            white-space: nowrap;
        }

        .btn-icon ion-icon {
            font-size: 20px;
            color: white;
        }

        /* ویرایش سبز */
        .btn-icon.edit {
            background-color: #28a745;
        }

        .btn-icon.edit:hover {
            background-color: #218838;
        }

        /* حذف سرخ */
        .btn-icon.delete {
            background-color: #dc3545;
        }

        .btn-icon.delete:hover {
            background-color: #c82333;
        }

        /* پیام سبز */
        #alertBox {
            position: fixed;
            top: 20px;
            right: 20px;
            background: #28a745;
            color: white;
            padding: 12px 18px;
            border-radius: 8px;
            font-weight: bold;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            z-index: 9999;
            animation: fadeIn 0.5s;
            transition: opacity 0.8s ease-out;
        }

        .language ion-icon {
            font-size: 25px;
            position: absolute;
            top: 24px;
            left: 100px;

        }

        .card-modern {
            border-radius: 15px;
            transition: transform 0.3s, box-shadow 0.3s;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
            overflow: hidden;
            background: linear-gradient(145deg, #ffffff, #f0f0f0);
        }

        .card-modern:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.25);
        }

        .card-modern .card-body {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .card-modern h5 {
            font-weight: 600;
            color: #555;
        }

        .card-modern h4 {
            font-size: 1.6rem;
            font-weight: 700;
            color: #222;
        }

        .card-modern ion-icon {
            font-size: 2.5rem;
            color: #007bff;
        }

        .carousel-inner img {
            border-radius: 15px;
            object-fit: cover;
            height: 100%;
        }
    </style>

</head>

<body>
    <div class="alloff">
        <div class="main">
            <div class="container">
                <div class="logo">
                    <img src="WhatsApp Image 2025-06-24 at 14.57.19_9a8f3760.jpg" class="one" alt="">
                </div>

                <div class="menuflex">
                    <div class="menu">

                        <ul>
                            <li><a href="">خانه <ion-icon name="home-outline" class="jac"></ion-icon> </a></li>
                        </ul>
                    </div>
                    <div class="menu">
                        <ul>

                            <li><a href="Accountshome.php">خریداری <ion-icon name="cart-outline"></ion-icon></a> </li>
                        </ul>
                    </div>
                    <div class="menu">

                        <ul>

                            <li><a href="motafareqa.php">متفرقه<ion-icon name="save-outline"></ion-icon></a></li>
                        </ul>
                    </div>
                    <div class="menu">
                        <ul>
                            <li><a href="suppliers.php" class="sss">تامین کننده<ion-icon
                                        name="person-add-outline"></ion-icon></a>
                            </li>
                        </ul>
                    </div>
                    <div class="menu">
                        <ul>
                            <li><a href="bardasht.php">برداشت<ion-icon name="cash-outline"></ion-icon></a> </li>
                        </ul>
                    </div>
                    <div class="menu">
                        <ul>
                            <li><a href="KalaHA.php">کالا ها<ion-icon name="archive-outline"></ion-icon> </a></li>
                        </ul>
                    </div>
                    <div class="menu">
                        <ul>
                            <li><a href="ListQarzCusto.php"> قرضداری مشتریان<ion-icon
                                        name="wallet-outline"></ion-icon></a> </li>
                        </ul>
                    </div>
                    <div class="menu">
                        <ul>
                            <li><a href="roznamcha.php" class="www">روزنامچه<ion-icon
                                        name="people-outline"></ion-icon></a>
                            </li>
                        </ul>
                    </div>
                    <div class="menu">
                        <ul>
                            <li><a href="sarmayaP.php" class="ttt">گزارشات سرمایه <ion-icon
                                        name="stats-chart-outline"></ion-icon></a> </li>
                        </ul>
                    </div>
                    <div class="menu">
                        <ul>
                            <li><a href="purchasesCP.php" class="ttt">خریداری مشتریان<ion-icon
                                        name="cart-outline"></ion-icon></a> </li>
                        </ul>
                    </div>
                    <div class="menu">

                        <ul>
                            <li><a href="report.php"> گزارشات و بیلانس <ion-icon
                                        name="document-text-outline"></ion-icon></a>
                            </li>

                        </ul>
                    </div>
                    <div class="menu">
                        <ul>
                            <li><a href="customers.php">لیست مشتریان<ion-icon name="person-outline"></ion-icon></a>
                            </li>
                        </ul>
                    </div>
                    <div class="menu">
                        <ul>
                            <li><a href="payment_comp.php"> پرداخت شرکت ها<ion-icon
                                        name="document-text-outline"></ion-icon></a> </li>

                        </ul>
                    </div>
                    <div class="menu">
                        <ul>
                            <li><a href="customer_debt.php">پرداخت مشتریان<ion-icon name="cart-outline"></ion-icon></a>
                            </li>
                        </ul>
                    </div>
                    <div class="menu">
                        <ul>
                            <li><a href="logout/tlogout.php">خروج<ion-icon name="exit-outline"></ion-icon> </a> </li>
                        </ul>
                    </div>
                </div>
            </div>

        </div>
        <div class="content">
            <div class="header">
                <!-- sdasa -->
                <div class="logoflex">
                    <div class="logoright">
                        <p>مدیر سیستم</p>
                        <img src="WhatsApp Image 2025-06-22 at 13.04.06_6a849dc7.jpg" class="you">
                    </div>
                    <div class="searchbox ">
                        <ion-icon name="search-outline"></ion-icon>
                        <input type="text" placeholder="جستجو" id="liveSearch"
                            style="text-align: center; color: white; ">
                    </div>
                    <div class="language">
                        <!-- <div class="language-switcher">
                            <button onclick="changeLanguage('fa')">دری</button>
                            <button onclick="changeLanguage('en')"> English</button>
                        </div> -->
                        <input type="text" id="adsDate">
                        <ion-icon name="notifications-outline"></ion-icon>
                    </div>

                </div>


                <div class="d-flex flex-wrap justify-content-center gap-4 mt-4">
                    <!-- مفاد سالانه -->
                    <div class="card card-modern text-center p-3" style="width: 17rem; height: 10rem;">
                        <div class="card-body d-flex flex-column justify-content-center align-items-center">
                            <h5>مفاد سالانه</h5>
                            <ion-icon name="cash-outline" style="font-size:2.5rem; color:#4081c1;"></ion-icon>
                            <h4 class="mt-2"><?= number_format($annual_profit, 2) ?> $</h4>
                        </div>
                    </div>

                    <!-- مشتری جدید -->
                    <div class="card card-modern text-center p-3" style="width: 17rem; height: 10rem;">
                        <div class="card-body d-flex flex-column justify-content-center align-items-center">
                            <h5>مشتری جدید</h5>
                            <ion-icon name="people-outline" style="font-size:2.5rem; color:#4081c1;"></ion-icon>
                            <h4 class="mt-2"><?= $new_customers ?></h4>
                        </div>
                    </div>

                    <!-- تعداد محصولات -->
                    <div class="card card-modern text-center p-3" style="width: 17rem; height: 10rem;">
                        <div class="card-body d-flex flex-column justify-content-center align-items-center">
                            <h5>تعداد محصولات</h5>
                            <ion-icon name="newspaper-outline" style="font-size:2.5rem; color:#4081c1;"></ion-icon>
                            <h4 class="mt-2"><?= $total_products ?></h4>
                        </div>
                    </div>

                    <!-- اسلایدر تصاویر -->
                    <div class="card card-modern p-0" style="width: 17rem; height: 10rem;">
                        <div id="carouselExampleSlidesOnly" class="carousel slide h-100" data-bs-ride="carousel">
                            <div class="carousel-inner h-100">
                                <?php foreach ($images as $i => $img): ?>
                                    <div class="carousel-item <?= $i === 0 ? 'active' : '' ?> h-100">
                                        <img src="<?= $img ?>" class="d-block w-100 h-100" alt="slide"
                                            style="object-fit: cover;">
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- استایل مدرن کارت‌ها -->
                <style>
                    .card-modern {
                        border-radius: 12px;
                        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
                        transition: transform 0.2s;
                    }

                    .card-modern:hover {
                        transform: translateY(-5px);
                    }
                </style>
            </div>


        </div>

    </div>

    </div>


    </div>

    </div>
    </div>
    <!-- <small>developed by mojeebNoori no 0790515037</small> -->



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
    <script src="app.js"></script>
    <script src="jQuery/lib/bootstrap.min.js"></script>
    <script src="jQuery/jquery.js"></script>
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    <script src="calender/calender-timezone-fixed.js"></script>
    <script src="calender/kamadatepicker.min.js"></script>
</body>

</html>