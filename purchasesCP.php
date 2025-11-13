<?php
session_start();
$conn = new mysqli("localhost", "root", "", "mojeeb_db");
if ($conn->connect_error) die("اتصال ناکام شد: " . $conn->connect_error);

// گرفتن نرخ دالر از جدول exchange_rate
$rate_res = $conn->query("SELECT rate FROM exchange_rate ORDER BY date DESC LIMIT 1");
$usd_to_afn = $rate_res->fetch_assoc()['rate'] ?? 68;

// --- حذف خرید ---
if (isset($_GET['delete_id'])) {
    $del_id = intval($_GET['delete_id']);
    // برگرداندن موجودی محصول
    $res = $conn->query("SELECT product_id, quantity FROM purchasescp WHERE purchase_id=$del_id");
    if ($res && $res->num_rows > 0) {
        $row = $res->fetch_assoc();
        $conn->query("UPDATE products SET quantity = quantity + {$row['quantity']} WHERE product_id={$row['product_id']}");
    }
    $stmt = $conn->prepare("DELETE FROM purchasescp WHERE purchase_id=?");
    $stmt->bind_param("i", $del_id);
    $stmt->execute();
    $stmt->close();
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// --- ویرایش خرید ---
$edit_purchase = null;
if (isset($_GET['edit_id'])) {
    $edit_id = intval($_GET['edit_id']);
    $stmt = $conn->prepare("SELECT * FROM purchasescp WHERE purchase_id=?");
    $stmt->bind_param("i", $edit_id);
    $stmt->execute();
    $edit_purchase = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

// --- ثبت یا بروزرسانی خرید ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customer_id = intval($_POST['customer_id']);
    $product_id = intval($_POST['product_id']);
    $quantity = intval($_POST['quantity']); 

    // اطلاعات محصول
    $stmt = $conn->prepare("SELECT price_per_unit, unit_weight, quantity FROM products WHERE product_id=?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $product = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($product) {
        $unit_price = floatval($product['price_per_unit']);
        $total_afg = $unit_price * $quantity;
        $total_usd = $total_afg / $usd_to_afn;
        $total_weight = floatval($product['unit_weight']) * $quantity;

        if (!empty($_POST['edit_id'])) {
            $edit_id = intval($_POST['edit_id']);
            // بازگرداندن موجودی قبلی
            $res = $conn->query("SELECT product_id, quantity FROM purchasescp WHERE purchase_id=$edit_id");
            if ($res && $res->num_rows > 0) {
                $old = $res->fetch_assoc();
                $conn->query("UPDATE products SET quantity = quantity + {$old['quantity']} WHERE product_id={$old['product_id']}");
            }
            // کاهش موجودی جدید
            $conn->query("UPDATE products SET quantity = quantity - $quantity WHERE product_id=$product_id");
            // آپدیت خرید
            $stmt = $conn->prepare("
                UPDATE purchasescp 
                SET customer_id=?, product_id=?, quantity=?, amount_afg=?, amount_usd=?, total_weight=?, created_at=NOW()
                WHERE purchase_id=?
            ");
            $stmt->bind_param("iiidddi", $customer_id, $product_id, $quantity, $total_afg, $total_usd, $total_weight, $edit_id);
            $stmt->execute();
            $stmt->close();
        } else {
            // بررسی موجودی کافی
            if ($product['quantity'] < $quantity) {
                die("❌ موجودی کافی نیست! موجودی فعلی: {$product['quantity']}");
            }
            // کاهش موجودی
            $conn->query("UPDATE products SET quantity = quantity - $quantity WHERE product_id=$product_id");
            // ثبت خرید جدید
            $stmt = $conn->prepare("
                INSERT INTO purchasescp (customer_id, product_id, quantity, amount_afg, amount_usd, total_weight, created_at) 
                VALUES (?, ?, ?, ?, ?, ?, NOW())
            ");
            $stmt->bind_param("iiiddd", $customer_id, $product_id, $quantity, $total_afg, $total_usd, $total_weight);
            $stmt->execute();
            $stmt->close();
        }
    }
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// --- دریافت لیست خریدها با ستون‌های پرداخت و مانده ---
$sql = "
SELECT 
    p.purchase_id, p.customer_id, p.product_id, p.quantity, p.amount_afg, p.amount_usd, p.total_weight, p.created_at,
    c.company_name,
    pr.name AS product_name, pr.price_per_unit,
    IFNULL(SUM(cp.payment_amount_afg),0) AS paid_afg,
    IFNULL(SUM(cp.payment_amount_usd),0) AS paid_usd,
    (p.amount_afg - IFNULL(SUM(cp.payment_amount_afg),0)) AS remaining_afg,
    (p.amount_usd - IFNULL(SUM(cp.payment_amount_usd),0)) AS remaining_usd
FROM purchasescp AS p
INNER JOIN customers AS c ON p.customer_id = c.customer_id
INNER JOIN products AS pr ON p.product_id = pr.product_id
LEFT JOIN customer_payments AS cp ON cp.debt_id = p.purchase_id
GROUP BY p.purchase_id
ORDER BY p.created_at DESC
";
$purchasescp = $conn->query($sql);

// --- دریافت مشتریان و محصولات ---
$customers = $conn->query("SELECT customer_id, company_name FROM customers ORDER BY company_name ASC");
$products = $conn->query("SELECT product_id, name, price_per_unit, unit_weight, quantity FROM products ORDER BY name ASC");

$productsArray = [];
while ($row = $products->fetch_assoc()) {
    $productsArray[] = $row;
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
            font-size: 18px;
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

        .list button {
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

        .action-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            border-radius: 6px;
            text-decoration: none;
            color: white;
            transition: all 0.3s ease;
            margin: 0 2px;
            cursor: pointer;
        }

        .edit-btn {
            background-color: #4caf50;
            /* سبز */
        }

        .edit-btn:hover {
            background-color: #45a045;
            transform: scale(1.1);
        }

        .delete-btn {
            background-color: #f44336;
            /* قرمز */
        }

        .delete-btn:hover {
            background-color: #d7372f;
            transform: scale(1.1);
        }

        .action-btn ion-icon {
            font-size: 18px;
        }
    </style>
</head>

<body>

    <div class="content">
        <div class="header">
            <div class="logoflex">
                <div class="logoright">
                    <img src="WhatsApp Image 2025-06-24 at 14.57.19_9a8f3760.jpg" class="you"
                        alt="عکس پروفایل">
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

      <div class="main-section">
    <div class="form-box">
        <h3>خرید جدید / ویرایش خرید</h3>
        <form method="POST" action="">
            <!-- فیلد مخفی برای ویرایش -->
            <input type="hidden" name="edit_id" id="edit_id"
                value="<?= isset($edit_purchase['purchase_id']) ? $edit_purchase['purchase_id'] : '' ?>">

            <!-- انتخاب مشتری -->
            <label for="customerSelect">مشتری:</label>
            <select name="customer_id" id="customerSelect" required>
                <option value="">-- انتخاب مشتری --</option>
                <?php
                $customers->data_seek(0);
                while ($row = $customers->fetch_assoc()): ?>
                    <option value="<?= $row['customer_id'] ?>" <?= (isset($edit_purchase['customer_id']) && $edit_purchase['customer_id'] == $row['customer_id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($row['company_name']) ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <!-- انتخاب محصول -->
            <label for="productSelect">محصول:</label>
            <select name="product_id" id="productSelect" required>
                <option value="">-- انتخاب محصول --</option>
                <?php foreach ($productsArray as $row): ?>
                    <option value="<?= $row['product_id'] ?>" 
                        data-price="<?= $row['price_per_unit'] ?>" 
                        data-weight="<?= $row['unit_weight'] ?>" 
                        data-stock="<?= $row['quantity'] ?>"
                        <?= (isset($edit_purchase['product_id']) && $edit_purchase['product_id'] == $row['product_id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($row['name']) ?> (موجودی: <?= $row['quantity'] ?>)
                    </option>
                <?php endforeach; ?>
            </select>

            <!-- نمایش قیمت شاخه -->
            <p id="singlePrice" style="margin-top:5px; font-weight:bold; color:#007bff;">
                قیمت شاخه: 0.00 افغانی
            </p>

            <!-- تعداد -->
            <label for="quantity">تعداد:</label>
            <input type="number" name="quantity" id="quantity"
                value="<?= isset($edit_purchase['quantity']) ? $edit_purchase['quantity'] : 1 ?>" min="1" required>

            <!-- نمایش جمع کل -->
            <p id="totalDisplay" style="font-weight:bold; margin-top:5px; color:#28a745;">
                مبلغ کل:
                <?= isset($edit_purchase['amount_afg']) ? number_format($edit_purchase['amount_afg'],2) : '0.00' ?> افغانی |
                <?= isset($edit_purchase['amount_usd']) ? number_format($edit_purchase['amount_usd'],2) : '0.00' ?> دالر
            </p>

            <!-- دکمه‌ها -->
            <div class="btn-group" style="margin-top:15px; display:flex; gap:10px;">
                <button type="submit" class="submit-btn">
                    <?= isset($edit_purchase) ? "بروزرسانی خرید" : "ثبت خرید" ?>
                </button>
                <button type="reset" class="cancel-btn"
                    onclick="window.location='<?= $_SERVER['PHP_SELF'] ?>'; return false;">کنسل</button>
            </div>
        </form>
    </div>

    <!-- جدول خریدها -->
    <div class="list">
        <table>
            <thead>
                <tr>
                    <th>شماره</th>
                    <th>مشتری</th>
                    <th>محصول</th>
                    <th>تعداد</th>
                    <th>قیمت شاخه (AFN)</th>
                    <th>مبلغ کل (AFN)</th>
                    <th>مبلغ کل (USD)</th>
                    <th>پرداخت شده (AFN)</th>
                    <th>مانده (AFN)</th>
                    <th>تاریخ</th>
                    <th>عملیات</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($purchasescp && $purchasescp->num_rows > 0): $i=1; ?>
                    <?php while ($row = $purchasescp->fetch_assoc()): ?>
                        <tr>
                            <td><?= $i++ ?></td>
                            <td><?= htmlspecialchars($row['company_name']) ?></td>
                            <td><?= htmlspecialchars($row['product_name']) ?></td>
                            <td><?= $row['quantity'] ?></td>
                            <td><?= number_format($row['price_per_unit'],2) ?></td>
                            <td><?= number_format($row['amount_afg'],2) ?></td>
                            <td><?= number_format($row['amount_usd'],2) ?></td>
                            <td><?= number_format($row['paid_afg'],2) ?></td>
                            <td><?= number_format($row['remaining_afg'],2) ?></td>
                            <td><?= $row['created_at'] ?></td>
                            <td>
                                <a href="?edit_id=<?= $row['purchase_id'] ?>" class="action-btn edit-btn" title="ویرایش">
                                    <ion-icon name="create-outline"></ion-icon>
                                </a>
                                <a href="?delete_id=<?= $row['purchase_id'] ?>" class="action-btn delete-btn" title="حذف" onclick="return confirm('آیا مطمئن هستید؟');">
                                    <ion-icon name="trash-outline"></ion-icon>
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="11">هیچ خریدی ثبت نشده است</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

        <script>
        const usdRate = <?= $usd_to_afn ?>;

        document.addEventListener("DOMContentLoaded", () => {
            const productSelect = document.getElementById("productSelect");
            const quantityInput = document.getElementById("quantity");
            const singlePrice = document.getElementById("singlePrice");
            const totalDisplay = document.getElementById("totalDisplay");

            function updatePrice() {
                const option = productSelect.options[productSelect.selectedIndex];
                const price = parseFloat(option.getAttribute("data-price")) || 0;
                const qty = parseInt(quantityInput.value) || 0;
                const stock = parseInt(option.getAttribute("data-stock")) || 0;

                if (qty > stock) {
                    alert(`❌ موجودی کافی نیست! موجودی فعلی: ${stock}`);
                    quantityInput.value = stock;
                }

                const totalAfg = price * qty;
                const totalUsd = totalAfg / usdRate;

                singlePrice.textContent = `قیمت شاخه: ${price.toFixed(2)} افغانی`;
                totalDisplay.textContent = `مبلغ کل: ${totalAfg.toFixed(2)} افغانی | ${totalUsd.toFixed(2)} دالر`;
            }

            productSelect.addEventListener("change", updatePrice);
            quantityInput.addEventListener("input", updatePrice);

            updatePrice(); // بروزرسانی اولیه
        });
        </script>

        <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
        <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</body>

</html>