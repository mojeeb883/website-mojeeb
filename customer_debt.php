<?php
session_start();
$conn = new mysqli("localhost", "root", "", "mojeeb_db");
if ($conn->connect_error)
    die("Connection failed: " . $conn->connect_error);

$success = "";

// --- ثبت پرداخت ---
if (isset($_POST['add_payment'])) {
    $debt_id = intval($_POST['debt_id']);
    $amount_afg = floatval($_POST['amount_afg']);
    $amount_usd = floatval($_POST['amount_usd']);

    // گرفتن customer_id از جدول بدهی‌ها
    $debt = $conn->query("SELECT customer_id, remaining_afg, remaining_usd FROM customer_debts WHERE debt_id=$debt_id")->fetch_assoc();
    if (!$debt)
        die("بدهی انتخاب شده معتبر نیست!");
    $customer_id = $debt['customer_id'];

    // ثبت پرداخت
    $stmt = $conn->prepare("
        INSERT INTO customer_payments 
        (customer_id, debt_id, payment_amount_afg, payment_amount_usd, payment_date)
        VALUES (?, ?, ?, ?, NOW())
    ");
    $stmt->bind_param("iidd", $customer_id, $debt_id, $amount_afg, $amount_usd);
    $stmt->execute();
    $stmt->close();

    // کاهش مانده بدهی
    $stmt = $conn->prepare("
        UPDATE customer_debts 
        SET remaining_afg = remaining_afg - ?, remaining_usd = remaining_usd - ? 
        WHERE debt_id=?
    ");
    $stmt->bind_param("ddi", $amount_afg, $amount_usd, $debt_id);
    $stmt->execute();
    $stmt->close();

    $success = "پرداخت با موفقیت ثبت شد!";
}

// --- ویرایش پرداخت ---
if (isset($_POST['edit_payment'])) {
    $payment_id = intval($_POST['payment_id']);
    $debt_id = intval($_POST['debt_id']);
    $amount_afg = floatval($_POST['amount_afg']);
    $amount_usd = floatval($_POST['amount_usd']);

    // بازگرداندن بدهی قبلی
    $old = $conn->query("SELECT debt_id, payment_amount_afg, payment_amount_usd FROM customer_payments WHERE payment_id=$payment_id")->fetch_assoc();
    $stmt = $conn->prepare("
        UPDATE customer_debts 
        SET remaining_afg = remaining_afg + ?, remaining_usd = remaining_usd + ? 
        WHERE debt_id=?
    ");
    $stmt->bind_param("ddi", $old['payment_amount_afg'], $old['payment_amount_usd'], $old['debt_id']);
    $stmt->execute();
    $stmt->close();

    // بروزرسانی پرداخت
    $debt = $conn->query("SELECT customer_id FROM customer_debts WHERE debt_id=$debt_id")->fetch_assoc();
    $customer_id = $debt['customer_id'];
    $stmt = $conn->prepare("
        UPDATE customer_payments 
        SET debt_id=?, customer_id=?, payment_amount_afg=?, payment_amount_usd=? 
        WHERE payment_id=?
    ");
    $stmt->bind_param("ii ddi", $debt_id, $customer_id, $amount_afg, $amount_usd, $payment_id);
    $stmt->execute();
    $stmt->close();

    // کاهش بدهی جدید
    $stmt = $conn->prepare("
        UPDATE customer_debts 
        SET remaining_afg = remaining_afg - ?, remaining_usd = remaining_usd - ? 
        WHERE debt_id=?
    ");
    $stmt->bind_param("ddi", $amount_afg, $amount_usd, $debt_id);
    $stmt->execute();
    $stmt->close();

    $success = "پرداخت با موفقیت ویرایش شد!";
}

// --- حذف پرداخت ---
if (isset($_GET['delete_payment'])) {
    $payment_id = intval($_GET['delete_payment']);
    $pay = $conn->query("SELECT debt_id, payment_amount_afg, payment_amount_usd FROM customer_payments WHERE payment_id=$payment_id")->fetch_assoc();

    // بازگرداندن بدهی
    $stmt = $conn->prepare("
        UPDATE customer_debts 
        SET remaining_afg = remaining_afg + ?, remaining_usd = remaining_usd + ? 
        WHERE debt_id=?
    ");
    $stmt->bind_param("ddi", $pay['payment_amount_afg'], $pay['payment_amount_usd'], $pay['debt_id']);
    $stmt->execute();
    $stmt->close();

    // حذف پرداخت
    $stmt = $conn->prepare("DELETE FROM customer_payments WHERE payment_id=?");
    $stmt->bind_param("i", $payment_id);
    $stmt->execute();
    $stmt->close();

    $success = "پرداخت با موفقیت حذف شد!";
}

// --- دریافت لیست پرداخت‌ها ---
$payments = $conn->query("
    SELECT cp.*, c.company_name
    FROM customer_payments cp
    JOIN customers c ON cp.customer_id = c.customer_id
    ORDER BY cp.payment_date DESC
");

// --- دریافت لیست مشتری‌ها و بدهی‌ها ---
$customers = $conn->query("SELECT customer_id, company_name FROM customers ORDER BY company_name ASC");
$debts = $conn->query("
    SELECT d.debt_id, c.company_name, d.remaining_afg, d.remaining_usd
    FROM customer_debts d
    JOIN customers c ON d.customer_id = c.customer_id
    WHERE d.remaining_afg > 0 OR d.remaining_usd > 0
    ORDER BY c.company_name ASC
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
            height: 90vh;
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
            display: flex;
            flex-direction: column;
            align-items: center;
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

        .list a {
            background-color: rgb(44, 44, 44);
            padding: 5px 30px;
            color: white;
            border-radius: 10px;
            width: 100%;
            align-items: center;
            list-style: none;
            text-decoration: none;
            text-align: center;

        }

        .list a:hover {
            background-color: #909390b1;
        }


        .action-icons.edit {
            background-color: #4caf50;
            /* سبز */
            color: white;
            padding: 5px 10px;
            border-radius: 6px;
            text-decoration: none;
        }

        .action-icons.delete {
            background-color: #f44336;
            /* قرمز */
            color: white;
            padding: 5px 10px;
            border-radius: 6px;
            text-decoration: none;
        }

        .success-msg {
            background: #4caf50;
            color: white;
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 10px;
            text-align: center;
        }
    </style>
</head>

<body>


    <div class="content">
        <div class="header">
            <div class="logoflex">
                <div class="logoright">
                    <img src="../WhatsApp Image 2025-06-24 at 14.57.19_9a8f3760.jpg" class="you" alt="عکس پروفایل">
                </div>
                <div class="searchbox">
                    <ion-icon name="search-outline"></ion-icon>
                    <input type="text" placeholder="جستجو" />
                </div>
                <div class="language">
                    <input type="date">
                </div>
            </div>
        </div>


        <?php if ($success): ?>
            <div class="success-msg"><?= $success ?></div>
        <?php endif; ?>

        <div class="main-section">

            <div class="form-box">
                <h3>ثبت / ویرایش پرداخت</h3>
                <form method="POST">
                    <input type="hidden" name="payment_id" id="payment_id">
                    <label>انتخاب بدهی:</label>
                    <select name="debt_id" required>
                        <option value="">-- انتخاب بدهی --</option>
                        <?php while ($row = $debts->fetch_assoc()): ?>
                            <option value="<?= $row['debt_id'] ?>">
                                <?= htmlspecialchars($row['company_name']) ?> | AFN: <?= $row['remaining_afg'] ?> | USD:
                                <?= $row['remaining_usd'] ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                    <label>مبلغ پرداخت (AFN):</label>
                    <input type="text" name="amount_afg" required>
                    <label>مبلغ پرداخت (USD):</label>
                    <input type="text" name="amount_usd" required>
                    <button type="submit" name="add_payment" class="submit-btn">ثبت پرداخت</button>
                    <button type="submit" name="edit_payment" class="submit-btn">ویرایش پرداخت</button>
                </form>
            </div>

            <div class="list">
                <h3>لیست پرداخت‌ها</h3>
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>مشتری</th>
                            <th>AFN</th>
                            <th>USD</th>
                            <th>تاریخ</th>
                            <th>عملیات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($payments->num_rows > 0):
                            $i = 1;
                            while ($p = $payments->fetch_assoc()): ?>
                                <tr>
                                    <td><?= $i++ ?></td>
                                    <td><?= htmlspecialchars($p['company_name']) ?></td>
                                    <td><?= $p['payment_amount_afg'] ?></td>
                                    <td><?= $p['payment_amount_usd'] ?></td>
                                    <td><?= $p['payment_date'] ?></td>
                                    <td>
                                        <a href="?delete_payment=<?= $p['payment_id'] ?>" style="color:red;"
                                            onclick="return confirm('آیا مطمئن هستید؟')">حذف</a>
                                    </td>
                                </tr>
                            <?php endwhile; else: ?>
                            <tr>
                                <td colspan="6">هیچ پرداختی ثبت نشده است</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <script>
                $(document).ready(function () {
                    // بارگذاری بدهی‌ها بر اساس مشتری
                    function loadDebts(customer_id, selected_debt = '') {
                        if (customer_id) {
                            $.ajax({
                                url: 'get_debts.php',
                                type: 'POST',
                                data: { customer_id: customer_id },
                                success: function (data) {
                                    $('#debt_id').html(data);
                                    if (selected_debt) $('#debt_id').val(selected_debt);
                                }
                            });
                        } else {
                            $('#debt_id').html('<option value="">ابتدا مشتری را انتخاب کنید</option>');
                        }
                    }

                    $('#customer_id').change(function () {
                        loadDebts($(this).val());
                    });

                    // ویرایش پرداخت
                    $('.edit-btn').click(function (e) {
                        e.preventDefault();
                        var id = $(this).data('id');
                        var customer = $(this).data('customer');
                        var debt = $(this).data('debt');
                        var afg = $(this).data('afg');
                        var usd = $(this).data('usd');

                        $('#payment_id').val(id);
                        $('#customer_id').val(customer);
                        loadDebts(customer, debt);
                        $('#payment_amount_afg').val(afg);
                        $('#payment_amount_usd').val(usd);
                        $('#submit-btn').attr('name', 'edit').text('ویرایش پرداخت');
                    });
                });
            </script>

            <script>
                setTimeout(function () {
                    var success = document.getElementById('flash-message');
                    if (success) {
                        flash.style.opacity = '0'; setTimeout(() => flash.remove(), 500);


                    }
                }, 3000);
            </script>



            <script src="jQuery/lib/bootstrap.min.js"></script>
            <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
            <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</body>

</html>