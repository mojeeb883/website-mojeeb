<?php
$flashMessage = '';
$flashSuccess = false;

$conn = new mysqli("localhost", "root", "", "mojeeb_db");
if ($conn->connect_error)
    die("اتصال ناکام شد: " . $conn->connect_error);

// ثبت یا ویرایش
if (isset($_POST['save'])) {
    $motafareqa_id = $_POST['motafareqa_id'] ?? null;
    $customer_name = $_POST['customer_name'] ?? '';
    $debt_afn = isset($_POST['debt_amount_afn']) ? (float) $_POST['debt_amount_afn'] : 0;
    $debt_usd = isset($_POST['debt_amount_usd']) ? (float) $_POST['debt_amount_usd'] : 0;
    $type = $_POST['type'] ?? '';
    $amount_afn = isset($_POST['amount_afn']) ? (float) $_POST['amount_afn'] : 0;
    $amount_usd = isset($_POST['amount_usd']) ? (float) $_POST['amount_usd'] : 0;
    $paid_afn = isset($_POST['paid_amount_afn']) ? (float) $_POST['paid_amount_afn'] : 0;
    $paid_usd = isset($_POST['paid_amount_usd']) ? (float) $_POST['paid_amount_usd'] : 0;
    $remaining_afn = $amount_afn - $paid_afn;
    $remaining_usd = $amount_usd - $paid_usd;
    $description = $_POST['description'] ?? '';
    $created_at = $_POST['created_at'] ?? date('Y-m-d');

    if (!empty($motafareqa_id)) {
        // UPDATE
        $stmt = $conn->prepare("UPDATE motafareqa 
            SET customer_name=?, debt_amount_afn=?, debt_amount_usd=?, type=?,
                amount_afn=?, amount_usd=?, paid_amount_afn=?, paid_amount_usd=?,
                remaining_amount_afn=?, remaining_amount_usd=?, description=?, created_at=?
            WHERE motafareqa_id=?");
        $stmt->bind_param(
            "sddsddddddssi",
            $customer_name,
            $debt_afn,
            $debt_usd,
            $type,
            $amount_afn,
            $amount_usd,
            $paid_afn,
            $paid_usd,
            $remaining_afn,
            $remaining_usd,
            $description,
            $created_at,
            $motafareqa_id
        );
        $action = "ویرایش";
    } else {
        // INSERT
        $stmt = $conn->prepare("INSERT INTO motafareqa 
            (customer_name,debt_amount_afn,debt_amount_usd,type,amount_afn,amount_usd,
             paid_amount_afn,paid_amount_usd,remaining_amount_afn,remaining_amount_usd,description,created_at)
            VALUES (?,?,?,?,?,?,?,?,?,?,?,?)");
        $stmt->bind_param(
            "sddsddddddss",
            $customer_name,
            $debt_afn,
            $debt_usd,
            $type,
            $amount_afn,
            $amount_usd,
            $paid_afn,
            $paid_usd,
            $remaining_afn,
            $remaining_usd,
            $description,
            $created_at
        );
        $action = "ثبت";
    }

    if ($stmt->execute()) {
        $flashMessage = "عملیات $action با موفقیت انجام شد ✅";
        $flashSuccess = true;
    } else {
        $flashMessage = "خطا: " . $stmt->error;
        $flashSuccess = false;
    }
    $stmt->close();
}



// حذف
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $conn->query("DELETE FROM motafareqa WHERE motafareqa_id=$id");
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// گرفتن اطلاعات برای ویرایش
if (isset($_GET['get'])) {
    $id = (int) $_GET['get'];
    $res = $conn->query("SELECT * FROM motafareqa WHERE motafareqa_id=$id");
    echo json_encode($res->fetch_assoc());
    exit;
}

// لیست متفرقه‌ها
// لیست متفرقه‌ها
// لیست متفرقه‌ها
$motafareqa = $conn->query("
    SELECT 
        motafareqa_id,
        customer_name,
        (debt_amount_afn + amount_afn) AS total_afn,
        (debt_amount_usd + amount_usd) AS total_usd,
        paid_amount_afn,
        paid_amount_usd,
        (debt_amount_afn + amount_afn - paid_amount_afn) AS remaining_afn,
        (debt_amount_usd + amount_usd - paid_amount_usd) AS remaining_usd,
        type,
        description,
        created_at
    FROM motafareqa
    ORDER BY motafareqa_id DESC
");

?>


<!DOCTYPE html>
<html lang="en" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>مشتریان و تراکنش متفرقه</title>
    <link rel="stylesheet" href="style4.css">
    <link rel="stylesheet" href="calender/kamadatepicker.min.css">
    <style>
        body {
            font-family: Tahoma, sans-serif;
            margin: 0;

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

        .searchbox ion-icon{
            position: absolute;
            right: 4px;
            top: 7px;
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
            padding: px 10px !important;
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
            background-color: #222;
            padding: 20px;
            border-radius: 10px;
        }

        .form-box h3 {
            margin-top: 0;
            margin-bottom: 15px;
            font-size: 18px;
            text-align: center;
        }

        .form-box label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        .form-box input[type="text"],
        select {
            width: 100%;
            padding: 10px !important;
            margin-top: 10px;
            border-radius: 6px;
            border: none;
            outline: none;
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
            transition: 0.3s;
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

        .action-buttons {
            display: flex;
            gap: 5px;
            justify-content: center;
        }

        .editBtn {
            border: none;
            background-color: #28a745;
            /* سبز */
            color: white;
            cursor: pointer;
            font-size: 18px;
            padding: 5px 8px;
            border-radius: 5px;
            transition: transform 0.2s;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .editBtn:hover {
            transform: scale(1.1);
        }

        .deleteBtn {
            background-color: #dc3545;
            /* قرمز */
            color: white;
            text-decoration: none;
            font-size: 18px;
            padding: 5px 8px;
            border-radius: 5px;
            transition: transform 0.2s;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .deleteBtn:hover {
            transform: scale(1.1);
        }

        h3 {
            color: white;
            text-align: center;
            margin-bottom: 10px;
        }

        .mmm {
            width: 100% !important;
        }

        .language input {
            width: 130px;
        }

        .owp {
            background-color: #333;
            color: white;
            font-size: 15px;
            border-radius: 10px;
        }

        .bad {
            width: 100% !important;
        }

        .flash-message {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            padding: 15px 25px;
            border-radius: 8px;
            font-size: 18px;
            z-index: 9999;
            color: white;
            opacity: 1;
            transition: opacity 0.5s ease;
        }

        .flash-message.success {
            background: #4caf50;
        }

        /* سبز برای ویرایش */
        .flash-message.danger {
            background: #f44336;
        }

        /* قرمز برای حذف */
      
    </style>
</head>

<body>
    <div id="flashMessage" style="display:none; position:fixed; top:50%; left:50%; transform:translate(-50%,-50%);
    padding:20px 30px; border-radius:10px; font-size:18px; color:white; z-index:1000; opacity:0;"></div>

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
        <div class="main-section">
            <!-- فرم -->
            <div class="form-box">
                <h2>ثبت / ویرایش متفرقه</h2>
                <form method="POST" id="motafareqaForm">
                    <input type="hidden" name="motafareqa_id" id="motafareqa_id">

                    <label>نام مشتری:</label>
                    <input type="text" name="customer_name" id="customer_name" required>

                    <label>مبلغ کل (AFN):</label>
                    <input type="text" step="0.01" name="total_afn" id="totalAFN" required>

                    <label>مبلغ کل (USD):</label>
                    <input type="text" step="0.01" name="total_usd" id="totalUSD" required>

                    <label>نوع متفرقه:</label>
                    <select name="type" id="type" required>
                        <option value="هزینه">هزینه</option>
                        <option value="قرض">قرض</option>
                        <option value="سایر">سایر</option>
                    </select>

                    <label>پرداخت شده (AFN):</label>
                    <input type="text" step="0.01" name="paid_amount_afn" id="paidAFN" required>

                    <label>پرداخت شده (USD):</label>
                    <input type="text" step="0.01" name="paid_amount_usd" id="paidUSD" required>

                    <label>باقی مانده (AFN):</label>
                    <input type="text" step="0.01" name="remaining_afn" id="remainingAFN" readonly>

                    <label>باقی مانده (USD):</label>
                    <input type="text" step="0.01" name="remaining_usd" id="remainingUSD" readonly>

                    <label>توضیحات:</label>
                    <textarea name="description" class="owp " id="description" rows="3"></textarea>

                    <label>تاریخ:</label>
                    <input type="text" class="bad" name="created_at" id="adsDate" required>

                    <button type="submit" name="save" class="saveBtn">ثبت</button>
                </form>
            </div>

            <!-- لیست -->
            <div class="list">
                <h3>لیست متفرقه‌ها</h3>
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>مشتری</th>
                            <th>مبلغ کل (AFN)</th>
                            <th>مبلغ کل (USD)</th>
                            <th>نوع</th>
                            <th>پرداخت شده (AFN)</th>
                            <th>پرداخت شده (USD)</th>
                            <th>باقی مانده (AFN)</th>
                            <th>باقی مانده (USD)</th>
                            <th>توضیحات</th>
                            <th>تاریخ</th>
                            <th>عملیات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1;
                        while ($row = $motafareqa->fetch_assoc()): ?>
                            <tr>
                                <td><?= $i++ ?></td>
                                <td><?= htmlspecialchars($row['customer_name']) ?></td>
                                <td><?= $row['total_afn'] ?></td>
                                <td><?= $row['total_usd'] ?></td>
                                <td><?= htmlspecialchars($row['type']) ?></td>
                                <td><?= $row['paid_amount_afn'] ?></td>
                                <td><?= $row['paid_amount_usd'] ?></td>
                                <td><?= $row['remaining_afn'] ?></td>
                                <td><?= $row['remaining_usd'] ?></td>
                                <td><?= htmlspecialchars($row['description']) ?></td>
                                <td><?= $row['created_at'] ?></td>
                                <td>
                                    <div class="action-buttons">
                                        <!-- دکمه ویرایش -->
                                        <button type="button" class="editBtn" data-id="<?= $row['motafareqa_id'] ?>"
                                            data-name="<?= htmlspecialchars($row['customer_name'], ENT_QUOTES) ?>"
                                            data-totalafn="<?= number_format($row['total_afn'], 2, '.', '') ?>"
                                            data-totalusd="<?= number_format($row['total_usd'], 2, '.', '') ?>"
                                            data-type="<?= htmlspecialchars($row['type'], ENT_QUOTES) ?>"
                                            data-paidafn="<?= number_format($row['paid_amount_afn'], 2, '.', '') ?>"
                                            data-paidusd="<?= number_format($row['paid_amount_usd'], 2, '.', '') ?>"
                                            data-remainingafn="<?= number_format($row['remaining_afn'], 2, '.', '') ?>"
                                            data-remainingusd="<?= number_format($row['remaining_usd'], 2, '.', '') ?>"
                                            data-description="<?= htmlspecialchars($row['description'], ENT_QUOTES) ?>"
                                            data-date="<?= $row['created_at'] ?>" title="ویرایش">
                                            <ion-icon name="pencil-outline"></ion-icon>
                                        </button>

                                        <!-- دکمه حذف -->
                                        <a href="?delete=<?= $row['motafareqa_id'] ?>" class="deleteBtn"
                                            onclick="return confirm('آیا مطمئن هستید؟')" title="حذف">
                                            <ion-icon name="trash-outline"></ion-icon>
                                        </a>
                                    </div>
                                </td>



                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <script>
            // پر کردن فرم برای ویرایش
            document.querySelectorAll(".editBtn").forEach(btn => {
                btn.addEventListener("click", function () {
                    document.getElementById("motafareqa_id").value = this.dataset.id;
                    document.getElementById("customer_name").value = this.dataset.name;
                    document.getElementById("totalAFN").value = this.dataset.totalafn;
                    document.getElementById("totalUSD").value = this.dataset.totalusd;
                    document.getElementById("type").value = this.dataset.type;
                    document.getElementById("paidAFN").value = this.dataset.paidafn;
                    document.getElementById("paidUSD").value = this.dataset.paidusd;
                    document.getElementById("remainingAFN").value = this.dataset.remainingafn;
                    document.getElementById("remainingUSD").value = this.dataset.remainingusd;
                    document.getElementById("description").value = this.dataset.description;
                    document.getElementById("created_at").value = this.dataset.date;
                });
            });

            // محاسبه اتومات باقی مانده
            function calcRemaining() {
                let totalAFN = parseFloat(document.getElementById("totalAFN").value) || 0;
                let totalUSD = parseFloat(document.getElementById("totalUSD").value) || 0;
                let paidAFN = parseFloat(document.getElementById("paidAFN").value) || 0;
                let paidUSD = parseFloat(document.getElementById("paidUSD").value) || 0;

                document.getElementById("remainingAFN").value = (totalAFN - paidAFN).toFixed(2);
                document.getElementById("remainingUSD").value = (totalUSD - paidUSD).toFixed(2);
            }

            ["totalAFN", "totalUSD", "paidAFN", "paidUSD"].forEach(id => {
                document.getElementById(id).addEventListener("input", calcRemaining);
            });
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




        <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
        <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
        <script src="calender/calender-timezone-fixed.js"></script>
        <script src="calender/kamadatepicker.min.js"></script>

</body>

</html>