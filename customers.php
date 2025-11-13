<?php
session_start();
$conn = new mysqli("localhost", "root", "", "mojeeb_db");
if ($conn->connect_error)
    die("اتصال ناکام شد: " . $conn->connect_error);

// گرفتن اطلاعات مشتری برای ویرایش
if (isset($_GET['get'])) {
    $customer_id = intval($_GET['get']);
    $res = $conn->query("SELECT * FROM customers WHERE customer_id = $customer_id");
    echo json_encode($res && $res->num_rows ? $res->fetch_assoc() : []);
    exit;
}

// ثبت یا ویرایش
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customer_id = $_POST['customer_id'] ?? null;
    $company_name = $_POST['company_name'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $created_at = $_POST['created_at'];

    if ($customer_id) {
        // ویرایش مشتری
        $stmt = $conn->prepare("UPDATE customers SET company_name=?, phone=?, address=?, created_at=? WHERE customer_id=?");
        $stmt->bind_param("ssssi", $company_name, $phone, $address, $created_at, $customer_id);
        $stmt->execute();
        $stmt->close();
        $_SESSION['flash'] = ["message" => "مشتری با موفقیت ویرایش شد ✅", "success" => true];
    } else {
        // ثبت مشتری جدید
        $stmt = $conn->prepare("INSERT INTO customers (company_name, phone, address, created_at) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $company_name, $phone, $address, $created_at);
        $stmt->execute();
        $stmt->close();
        $_SESSION['flash'] = ["message" => "مشتری جدید با موفقیت ثبت شد ✅", "success" => true];
    }

    header("Location: customers.php");
    exit;
}

// حذف مشتری
if (isset($_GET['delete'])) {
    $customer_id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM customers WHERE customer_id=?");
    $stmt->bind_param("i", $customer_id);
    $stmt->execute();
    $stmt->close();
    $_SESSION['flash'] = ["message" => "مشتری با موفقیت حذف شد ❌", "success" => false];
    header("Location: customers.php");
    exit;
}

// گرفتن لیست مشتری‌ها
$result = $conn->query("SELECT * FROM customers ORDER BY customer_id DESC");
$flashMessage = $_SESSION['flash']['message'] ?? '';
$flashSuccess = $_SESSION['flash']['success'] ?? true;
unset($_SESSION['flash']);
?>



<!DOCTYPE html>
<html lang="en" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>مشتریان</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="jQuery/lib/bootstrap.min.css">
    <link rel="stylesheet" href="calender/kamadatepicker.min.css">
    <style>
        /* استایل‌های اصلی فرم و جدول */
        body {
            font-family: Tahoma, sans-serif;
            margin: 0;
            padding: 10px;
            /* background: #121212; */
            color: white;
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
            position: relative;
        }

        .searchbox ion-icon {
            position: absolute;
            top: 6px;
            right: 5px;
            font-size: 15px;
            color: white;
            z-index: 1;
        }

        .searchbox input {
            flex-grow: 1;
            background: transparent;
            border: none;
            outline: none;
            color: white;
            text-align: center;
        }

        .language input[type="date"] {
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
            height: 110vh;
            background: #222;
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
            background: #333;
            color: white;
            margin-top: 4px;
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
            transition: 0.3s;
        }

        .list {
            flex: 1;
            overflow-x: auto;
            background-color: #486aab;
            border-radius: 10px;
            padding: 10px;
            width: 76vw;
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
            background-color: #333;
        }

        /* کانتینر دکمه‌ها */
        .btn-container {
            display: flex;
            gap: 5px;
            /* فاصله بین دکمه‌ها */
            justify-content: center;
            /* وسط چین کردن دکمه‌ها */
        }

        /* خود دکمه‌ها */
        .btn-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 35px;
            height: 35px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            font-size: 20px;
            transition: 0.3s;
        }

        /* آیکون داخل دکمه */
        .btn-icon ion-icon {
            font-size: 20px;
            color: white;
        }

        /* رنگ دکمه‌ها */
        .btn-icon.edit {
            background: #28a745;
        }

        .btn-icon.edit:hover {
            background: #218838;
        }

        .btn-icon.delete {
            background: #dc3545;
        }

        .btn-icon.delete:hover {
            background: #c82333;
        }


        .tori {
            width: 100% !important;
        }

        h2 {
            text-align: center;
        }

        .desktop {
            background-color: #333;
            color: white;
            padding: 8px;
            border-radius: 10px;
        }
    </style>
</head>

<body>
    <?php if ($flashMessage): ?>
        <div id="flashMessage" style="
    position: fixed;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    background-color: <?= $flashSuccess ? '#28a745' : '#dc3545' ?>;
    color: white;
    padding: 20px 40px;
    font-size: 18px;
    border-radius: 10px;
    box-shadow: 0 0 10px rgba(0,0,0,0.5);
    z-index: 9999;
">
            <?= $flashMessage ?>
        </div>
        <script>
            setTimeout(() => {
                document.getElementById('flashMessage').style.display = 'none';
            }, 3000); // بعد از 3 ثانیه محو شود
        </script>
    <?php endif; ?>


    <div class="content">
        <div class="header">
            <div class="logoflex">
                <div class="logoright"><img src="WhatsApp Image 2025-06-24 at 14.57.19_9a8f3760.jpg" class="you"></div>
                <div class="searchbox"><ion-icon name="search-outline"></ion-icon><input type="text" id="liveSearch"
                        placeholder="جستجو"></div>
                <div class="language"><input type="text" id="adsDate2"></div>
            </div>
        </div>

        <div class="main-section">
            <div class="form-box">
                <h3>ثبت / ویرایش مشتری</h3>
                <form method="POST" id="customerForm">
                    <input type="hidden" name="customer_id" id="edit-id">

                    <label>اسم مشتری:</label>
                    <input type="text" name="company_name" id="company_name" placeholder="نام مشتری" required>

                    <label>شماره تماس:</label>
                    <input type="text" name="phone" id="phone" placeholder="شماره تماس" required>

                    <label>آدرس:</label>
                    <input type="text" name="address" id="address" placeholder="آدرس" required>

                    <label>تاریخ ثبت:</label>
                    <input type="text" class="tori" name="created_at" id="adsDate" placeholder="تاریخ ثبت" required>

                    <div class="btn-group" style="margin-top:20px; display:flex; gap:10px;">
                        <button type="submit" class="submit-btn" id="submitBtn">ثبت / ویرایش</button>
                        <button type="reset" class="cancel-btn">کنسل</button>
                    </div>
                </form>
            </div>


            <div class="list">
                <h2>لیست مشتریان</h2>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>نام مشتری</th>
                            <th>تلفن</th>
                            <th>آدرس</th>
                            <th>تاریخ</th>
                            <th>عملیات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= $row['customer_id'] ?></td>
                                <td><?= $row['company_name'] ?></td>
                                <td><?= $row['phone'] ?></td>
                                <td><?= $row['address'] ?></td>
                                <td><?= $row['created_at'] ?></td>
                                <td>
                                    <div class="btn-container">
                                        <button class="btn-icon edit" data-id="<?= $row['customer_id'] ?>" title="ویرایش">
                                            <ion-icon name="create-outline"></ion-icon>
                                        </button>
                                        <a href="?delete=<?= $row['customer_id'] ?>"
                                            onclick="return confirm('آیا مطمئن هستید؟')" class="btn-icon delete"
                                            title="حذف">
                                            <ion-icon name="trash-outline"></ion-icon>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

            <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
            <script>
                const exchangeRate = <?= $exchange_rate ?>;
                function calculateTotal() {
                    const price = parseFloat(document.getElementById('product_price').value) || 0;
                    const qty = parseInt(document.getElementById('quantity').value) || 0;
                    const totalAfg = price * qty;
                    const totalUsd = totalAfg / exchangeRate;
                    document.getElementById('totalAfg').innerText = totalAfg.toFixed(2);
                    document.getElementById('totalUsd').innerText = totalUsd.toFixed(2);
                }

                document.getElementById('product_price').addEventListener('input', calculateTotal);
                document.getElementById('quantity').addEventListener('input', calculateTotal);

                // ویرایش مشتری
                document.querySelectorAll('.btn-icon.edit').forEach(btn => {
                    btn.addEventListener('click', function () {
                        let customer_id = this.dataset.id;
                        fetch(`?get=${customer_id}`).then(res => res.json()).then(data => {
                            document.getElementById('edit-id').value = data.customer_id;
                            document.getElementById('company_name').value = data.company_name;
                            document.getElementById('product').value = data.product;
                            document.getElementById('quantity').value = data.quantity;
                            document.getElementById('product_price').value = data.product_price;
                            document.getElementById('phone').value = data.phone;
                            document.getElementById('address').value = data.address;
                            document.getElementById('adsDate').value = data.created_at;
                            calculateTotal();
                        });
                    });
                });

                // search
                document.getElementById("liveSearch").addEventListener("keyup", function () {
                    let value = this.value.toLowerCase();
                    document.querySelectorAll("table tbody tr").forEach(tr => {
                        tr.style.display = tr.textContent.toLowerCase().includes(value) ? "" : "none";
                    });
                });
            </script>

            <script>
                const flashMessage = <?= json_encode($flashMessage) ?>;
                const flashSuccess = <?= json_encode($flashSuccess) ?>;
                if (flashMessage) {
                    const flash = document.getElementById('flashMessage');
                    flash.style.backgroundColor = flashSuccess ? '#28a745' : '#dc3545';
                    flash.innerText = flashMessage;
                    flash.style.display = 'block';
                    flash.style.opacity = '1';
                    setTimeout(() => { flash.style.transition = 'opacity 1s'; flash.style.opacity = '0'; }, 2500);
                    setTimeout(() => { flash.style.display = 'none'; }, 3500);
                }
            </script>
            <script>
                const exchangeRate = <?= $exchange_rate ?>;

                function calculateTotal() {
                    const price = parseFloat(document.getElementById('product_price').value) || 0;
                    const qty = parseInt(document.getElementById('quantity').value) || 0;
                    const totalAfg = price * qty;
                    const totalUsd = totalAfg / exchangeRate;
                    document.getElementById('totalAfg').innerText = totalAfg.toFixed(2);
                    document.getElementById('totalUsd').innerText = totalUsd.toFixed(2);
                }

                document.getElementById('product_price').addEventListener('input', calculateTotal);
                document.getElementById('quantity').addEventListener('input', calculateTotal);

                // ویرایش مشتری
                document.querySelectorAll('.btn-icon.edit').forEach(btn => {
                    btn.addEventListener('click', function () {
                        let customer_id = this.dataset.id;
                        fetch(`?get=${customer_id}`)
                            .then(res => res.json())
                            .then(data => {
                                document.getElementById('edit-id').value = data.customer_id;
                                document.getElementById('company_name').value = data.company_name;
                                document.getElementById('product').value = data.product_id; // حتما id
                                document.getElementById('quantity').value = data.quantity;
                                document.getElementById('product_price').value = data.product_price;
                                document.getElementById('phone').value = data.phone;
                                document.getElementById('address').value = data.address;
                                document.getElementById('adsDate').value = data.created_at;
                                calculateTotal();
                            });
                    });
                });
            </script>


            <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
            <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
            <script src="jQuery/lib/bootstrap.min.js"></script>
            <script src="jQuery/jquery.js"></script>
            <script src="calender/calender-timezone-fixed.js"></script>
            <script src="calender/kamadatepicker.min.js"></script>
</body>

</html>