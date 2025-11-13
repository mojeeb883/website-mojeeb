<?php
// db.php
$conn = new mysqli("localhost", "root", "", "mojeeb_db");
if ($conn->connect_error)
    die("Connection failed: " . $conn->connect_error);

// پیام فلش
$success = $error = "";

// ===================== درج یا ویرایش پرداخت =====================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $payment_id = intval($_POST['payment_id'] ?? 0);
    $purchase_id = intval($_POST['purchase_id']);
    $paid_amount = floatval($_POST['paid_amount']);
    $payment_date = $_POST['payment_date'];

    // بررسی وجود خرید
    $check = $conn->query("SELECT * FROM company_purchases WHERE purchase_id=$purchase_id");
    if ($check->num_rows == 0) {
        $error = "خطا: خرید انتخاب شده وجود ندارد!";
    } else {
        if ($payment_id > 0) {
            // ویرایش پرداخت
            $stmt = $conn->prepare("UPDATE purchase_payments SET purchase_id=?, paid_amount=?, payment_date=? WHERE payment_id=?");
            $stmt->bind_param("idsi", $purchase_id, $paid_amount, $payment_date, $payment_id);
            if ($stmt->execute()) {
                $stmt->close();
                // ریدایرکت بعد از ویرایش تا فرم خالی شود
                header("Location: payment_comp.php?success=پرداخت ویرایش شد ✅");
                exit();
            } else {
                $error = "خطا در ویرایش: " . $stmt->error;
                $stmt->close();
            }
        } else {
            // ثبت پرداخت جدید
            $stmt = $conn->prepare("INSERT INTO purchase_payments (purchase_id, paid_amount, payment_date) VALUES (?,?,?)");
            $stmt->bind_param("ids", $purchase_id, $paid_amount, $payment_date);
            if ($stmt->execute()) {
                $stmt->close();
                // ریدایرکت بعد از ثبت تا فرم خالی شود
                header("Location: payment_comp.php?success=پرداخت ثبت شد ✅");
                exit();
            } else {
                $error = "خطا در ثبت: " . $stmt->error;
                $stmt->close();
            }
        }
    }
}


// ===================== حذف پرداخت =====================
if (isset($_GET['delete'])) {
    $del_id = intval($_GET['delete']);
    $success = $conn->query("DELETE FROM purchase_payments WHERE payment_id=$del_id") ? "پرداخت حذف شد ❌" : "خطا در حذف!";
}

// ===================== گرفتن داده برای ویرایش =====================
$editRow = null;
if (isset($_GET['edit_id'])) {
    $eid = intval($_GET['edit_id']);
    $editRow = $conn->query("SELECT * FROM purchase_payments WHERE payment_id=$eid")->fetch_assoc();
}

// ===================== گرفتن لیست پرداخت‌ها =====================
$payments = $conn->query("
    SELECT pay.payment_id, pay.paid_amount, pay.payment_date,
           pur.purchase_id, pur.bill_number, sup.name AS supplier_name
    FROM purchase_payments AS pay
    LEFT JOIN company_purchases AS pur ON pay.purchase_id = pur.purchase_id
    LEFT JOIN suppliers AS sup ON pur.supplier_id = sup.supplier_id
    ORDER BY pay.payment_id DESC
");

// ===================== گرفتن لیست خریدها برای کشویی =====================
$purchase_list = $conn->query("SELECT purchase_id, bill_number FROM company_purchases ORDER BY purchase_id ASC");

// ===================== گرفتن جدول خریدها با مجموع پرداخت =====================
$purchases = $conn->query("
    SELECT cp.*, 
           IFNULL(SUM(pp.paid_amount),0) AS paid,
           cp.product_price - IFNULL(SUM(pp.paid_amount),0) AS remaining
    FROM company_purchases cp
    LEFT JOIN purchase_payments pp ON pp.purchase_id = cp.purchase_id
    GROUP BY cp.purchase_id
    ORDER BY cp.purchase_id ASC
");
$usd_to_afn = 65.35; // می‌توانید این را از API هم بگیرید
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
            background-color: #333;
        }

        .language input {
            width: 130px;
        }
        h4{
            color: white;
            font-size: 25px;
        }
        h5{
            color: white;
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


        <div class="main-section">
            <div class="form-box">
                <h3><?= isset($editRow) ? "ویرایش پرداخت" : "ثبت پرداخت جدید" ?></h3>

                <form method="POST" id="paymentForm">
                    <input type="hidden" name="payment_id" value="<?= $editRow['payment_id'] ?? 0 ?>">

                    <label>شماره خرید:</label>
                    <select name="purchase_id" required>
                        <option value="">انتخاب کنید</option>
                        <?php while ($row = $purchase_list->fetch_assoc()): ?>
                            <option value="<?= $row['purchase_id'] ?>" <?= isset($editRow['purchase_id']) && $editRow['purchase_id'] == $row['purchase_id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($row['bill_number']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>

                    <label>مبلغ پرداخت (USD):</label>
                    <input type="text" step="0.01" name="paid_amount" id="usdInput"
                        value="<?= $editRow['paid_amount'] ?? '' ?>" required>

                    <label>مبلغ پرداخت (AFN):</label>
                    <input type="text" step="0.01" name="paid_amount_afn" id="afnInput"
                        value="<?= $editRow['paid_amount_afn'] ?? '' ?>" readonly required>

                    <!-- لیبل نمایش مجموع -->
                    <p id="totalLabel">مبلغ کل: <?= $editRow['paid_amount_afn'] ?? 0 ?> افغانی |
                        <?= $editRow['paid_amount'] ?? 0 ?> دالر
                    </p>

                    <label>تاریخ و ساعت پرداخت:</label>
                    <input type="text" name="payment_date" id="adsDate2"
                        value="<?= isset($editRow['payment_date']) ? date('Y-m-d\TH:i', strtotime($editRow['payment_date'])) : date('Y-m-d\TH:i') ?>"
                        required>

                    <div class="btn-group">
                        <button type="submit"
                            class="submit-btn"><?= isset($editRow) ? "ویرایش شود" : "ثبت شود" ?></button>
                        <button type="reset" class="cancel-btn" onclick="clearAFN()">پاک شود</button>
                    </div>
                </form>
            </div>

            <div class="list">
                <h5>ثبت  پرداخت ها</h5>
                <table>
                    <thead>
                        <tr>
                            <th>شماره پرداخت</th>
                            <th>شماره بل</th>
                            <th>نام شرکت</th>
                            <th>مبلغ پرداخت</th>
                            <th>تاریخ پرداخت</th>
                            <th>عملیات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $usd_to_afn = 68.35; // نرخ تبدیل واقعی یا از API بگیر
                        if ($payments && $payments->num_rows > 0):
                            while ($row = $payments->fetch_assoc()):
                                $paid_afn = $row['paid_amount'] * $usd_to_afn;
                                ?>
                                <tr>
                                    <td><?= $row['payment_id'] ?></td>
                                    <td><?= htmlspecialchars($row['bill_number']) ?></td>
                                    <td><?= htmlspecialchars($row['supplier_name']) ?></td>
                                    <td><?= number_format($row['paid_amount'], 2) ?> USD / <?= number_format($paid_afn, 2) ?>
                                        AFN</td>
                                    <td><?= $row['payment_date'] ?></td>
                                    <td>
                                        <a href="?edit_id=<?= $row['payment_id'] ?>" class="action-icons edit"
                                            style="background-color:#4CAF50;color:white;padding:3px 8px;border-radius:5px;">✏</a>
                                        <a href="?delete=<?= $row['payment_id'] ?>" class="action-icons delete"
                                            style="background-color:#f44336;color:white;padding:3px 8px;border-radius:5px;"
                                            onclick="return confirm('مطمئن هستید؟')">🗑</a>
                                    </td>
                                </tr>
                                <?php
                            endwhile;
                        else:
                            ?>
                            <tr>
                                <td colspan="6">هنوز پرداختی ثبت نشده است.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>




            <!-- جدول خریدها با مجموع پرداخت -->
            <div class="list">
                <h4>جدول پرداخت ها</h4>
                <table>
                    <thead>
                        <tr>
                            <th>شماره خرید</th>
                            <th>شماره بل</th>
                            <th>قیمت کل</th>
                            <th>پرداخت شده</th>
                            <th>باقی مانده</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($purchases && $purchases->num_rows > 0): ?>
                            <?php while ($row = $purchases->fetch_assoc()):
                                $usd_to_afn = 68.35; // نرخ تبدیل واقعی یا از API بگیر
                                $product_price_afn = $row['product_price'] * $usd_to_afn;
                                $paid_afn = $row['paid'] * $usd_to_afn;
                                $remaining_afn = $row['remaining'] * $usd_to_afn;
                                ?>
                                <tr>
                                    <td><?= $row['purchase_id'] ?></td>
                                    <td><?= htmlspecialchars($row['name'] ?? $row['bill_number']) ?></td>
                                    <td><?= number_format($row['product_price'], 2) ?> USD /
                                        <?= number_format($product_price_afn, 2) ?> AFN
                                    </td>
                                    <td><?= number_format($row['paid'], 2) ?> USD / <?= number_format($paid_afn, 2) ?> AFN</td>
                                    <td><?= number_format($row['remaining'], 2) ?> USD / <?= number_format($remaining_afn, 2) ?>
                                        AFN</td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5">هیچ خریدی ثبت نشده است.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>


            <script>
                const usdInput = document.getElementById('usdInput');
                const afnInput = document.getElementById('afnInput');
                const totalLabel = document.getElementById('totalLabel');
                const usdToAfnRate = <?= $usd_to_afn ?>; // نرخ دلار به افغانی از PHP

                function updateAFN() {
                    let usd = parseFloat(usdInput.value) || 0;
                    let afn = usd * usdToAfnRate;
                    afnInput.value = afn.toFixed(2);
                    totalLabel.textContent = `مبلغ کل: ${afn.toFixed(2)} افغانی | ${usd.toFixed(2)} دالر`;
                }

                usdInput.addEventListener('input', updateAFN);

                function clearAFN() {
                    usdInput.value = '';
                    afnInput.value = '';
                    totalLabel.textContent = `مبلغ کل: 0 افغانی | 0 دالر`;
                }

                // بارگذاری اولیه
                updateAFN();
            </script>





            <script src="jQuery/lib/bootstrap.min.js"></script>
            <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
            <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
            <script src="calender/calender-timezone-fixed.js"></script>
            <script src="calender/kamadatepicker.min.js"></script>
</body>

</html>