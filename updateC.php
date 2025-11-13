<?php

include_once("customers.php");
$id = $_GET['id'];
$result = $conn->query("SELECT * FROM customers WHERE id=$id");
$row = $result->fetch_assoc();

if (isset($_POST['update'])) {
    $company = $_POST['company_name'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $product = $_POST['product'];
    $amount_afg = $_POST['amount_afg'];
    $amount_usd = $_POST['amount_usd'];
    $balance_afg = $_POST['balance_afg'];
    $balance_usd = $_POST['balance_usd'];
    $withdraw = $_POST['withdraw'];
    $report = $_POST['report'];
    $date = $_POST['created_at'];

    $sql = "UPDATE customers SET 
                company_name='$company',
                phone='$phone',
                address='$address',
                product='$product',
                amount_afg='$amount_afg',
                amount_usd='$amount_usd',
                balance_afg='$balance_afg',
                balance_usd='$balance_usd',
                withdraw='$withdraw',
                report='$report',
                created_at='$date'
            WHERE id=$id";
    $conn->query($sql);
    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>ویرایش مشتری</title>
    <style>
        body {
            font-family: Tahoma;
            margin: 20px;
            background: #f5f5f5;
        }

        form {
            background: #fff;
            padding: 15px;
            border-radius: 10px;
        }

        input,
        select,
        textarea {
            padding: 5px;
            margin: 5px 0;
            width: 100%;
        }
    </style>
</head>

<body>

    <h2>ویرایش مشتری</h2>
    <form method="POST">
        <input type="text" name="company_name" value="<?= $row['company_name'] ?>" required>
        <input type="text" name="phone" value="<?= $row['phone'] ?>" required>
        <input type="text" name="address" value="<?= $row['address'] ?>" required>
        <!-- <select name="product" required>
            <option <?= $row['product'] == "آهن باب" ? "selected" : "" ?>>آهن باب</option>
            <option <?= $row['product'] == "سمنت" ? "selected" : "" ?>>سمنت</option>
            <option <?= $row['product'] == "میل‌گرد" ? "selected" : "" ?>>میل‌گرد</option>
            <option <?= $row['product'] == "دیگر" ? "selected" : "" ?>>دیگر</option>
        </select> -->
        <input type="number" step="0.01" name="amount_afg" value="<?= $row['amount_afg'] ?>">
        <input type="number" step="0.01" name="amount_usd" value="<?= $row['amount_usd'] ?>">
        <input type="number" step="0.01" name="balance_afg" value="<?= $row['balance_afg'] ?>">
        <input type="number" step="0.01" name="balance_usd" value="<?= $row['balance_usd'] ?>">
        <input type="number" step="0.01" name="withdraw" value="<?= $row['withdraw'] ?>">
        <textarea name="report"><?= $row['report'] ?></textarea>
        <input type="date" name="created_at" value="<?= $row['created_at'] ?>">
        <button type="submit" name="update">بروز رسانی</button>
    </form>

</body>

</html>