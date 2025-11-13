<?php
session_start();
$conn = new mysqli("localhost", "root", "", "mojeeb_db");
if ($conn->connect_error)
    die("Connection failed: " . $conn->connect_error);

$usd_to_afn = $conn->query("SELECT rate FROM exchange_rate ORDER BY date DESC LIMIT 1")->fetch_assoc()['rate'] ?? 68;

$start_date = $_GET['start_date'] ?? '';
$end_date = $_GET['end_date'] ?? '';
$date_filter_customers = $start_date && $end_date ? " AND p.created_at BETWEEN '$start_date 00:00:00' AND '$end_date 23:59:59'" : "";
$date_filter_companies = $start_date && $end_date ? " AND p.created_at BETWEEN '$start_date 00:00:00' AND '$end_date 23:59:59'" : "";

// گزارش مشتریان
$report_customers = $conn->query("
SELECT c.customer_id, c.company_name,
SUM(p.amount_afg) AS total_purchase_afg,
SUM(p.amount_usd) AS total_purchase_usd,
IFNULL(SUM(cp.payment_amount_afg),0) AS total_paid_afg,
IFNULL(SUM(cp.payment_amount_usd),0) AS total_paid_usd,
(SUM(p.amount_afg) - IFNULL(SUM(cp.payment_amount_afg),0)) AS remain_afg,
(SUM(p.amount_usd) - IFNULL(SUM(cp.payment_amount_usd),0)) AS remain_usd
FROM customers c
LEFT JOIN purchasescp p ON p.customer_id = c.customer_id $date_filter_customers
LEFT JOIN customer_payments cp ON cp.debt_id = p.purchase_id
GROUP BY c.customer_id
ORDER BY c.company_name ASC
");

// گزارش شرکت‌ها
$report_companies = $conn->query("
SELECT s.supplier_id, s.name AS supplier_name,
SUM(p.product_price * p.quantity) AS total_purchase
FROM suppliers s
LEFT JOIN company_purchases p ON p.supplier_id = s.supplier_id $date_filter_companies
GROUP BY s.supplier_id
ORDER BY s.name ASC
");
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>گزارش مالی جامع</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Tahoma, sans-serif;
            background: #f4f6f9;
        }



        .header {
            background: #5f6671ff;
            color: white;
            text-align: center;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .table th,
        .table td {
            text-align: center;
            vertical-align: middle;
        }

        .table-striped>tbody>tr:nth-of-type(odd) {
            background: #e9f2ff;
        }

        .table-hover tbody tr:hover {
            background: #d1e3ff;
        }

        .btn-print {
            margin-bottom: 10px;
        }

        .search-input {
            max-width: 300px;
            margin-bottom: 10px;
        }

        .no-print {
            margin-bottom: 15px;
        }

        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>

<body class="container mt-4">

    <div class="header text-center mb-4"
        style="background: linear-gradient(90deg, #626b75ff, #00c6ff); color:#fff; padding:15px; border-radius:10px;">
        <h1>📊 گزارش جامع مالی مشتریان و شرکت‌ها</h1>
    </div>

    <form class="row g-2 mb-3 no-print justify-content-center text-center" method="GET">
        <div class="col-auto">
            <input type="date" name="start_date" class="form-control text-center"
                value="<?= htmlspecialchars($start_date) ?>" placeholder="تاریخ شروع">
        </div>
        <div class="col-auto">
            <input type="date" name="end_date" class="form-control text-center"
                value="<?= htmlspecialchars($end_date) ?>" placeholder="تاریخ پایان">
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-primary">فیلتر تاریخ</button>
        </div>
    </form>

    <?php if ($start_date && $end_date): ?>
        <div class="text-center mb-3">
            <strong>نمایش گزارش از <?= htmlspecialchars($start_date) ?> تا <?= htmlspecialchars($end_date) ?></strong>
        </div>
    <?php endif; ?>

    <!-- جدول مشتری‌ها -->
    <input type="text" id="searchCustomer" class="form-control search-input no-print mb-3 text-center"
        placeholder="جستجوی مشتری...">
    <div class="mb-5" id="reportCustomers">
        <h3 class="text-center mt-4 mb-2" style="color:#007bff;">💰 گزارش مشتری‌ها</h3>
        <button class="btn btn-info btn-print no-print mb-2" onclick="printTable('reportCustomersTable')">🖨 چاپ
            مشتری‌ها</button>
        <table id="reportCustomersTable" class="table table-bordered table-striped table-hover text-center"
            style="background-color:#e6f2ff;">
            <thead class="table-primary">
                <tr>
                    <th>#</th>
                    <th>مشتری</th>
                    <th>جمع خرید (AFN)</th>
                    <th>جمع خرید (USD)</th>
                    <th>پرداخت شده (AFN)</th>
                    <th>پرداخت شده (USD)</th>
                    <th>مانده (AFN)</th>
                    <th>مانده (USD)</th>
                </tr>
            </thead>
            <tbody>
                <?php $i = 1;
                while ($row = $report_customers->fetch_assoc()): ?>
                    <tr>
                        <td><?= $i++ ?></td>
                        <td><?= htmlspecialchars($row['company_name']) ?></td>
                        <td><?= number_format($row['total_purchase_afg'], 2) ?></td>
                        <td><?= number_format($row['total_purchase_usd'], 2) ?></td>
                        <td><?= number_format($row['total_paid_afg'], 2) ?></td>
                        <td><?= number_format($row['total_paid_usd'], 2) ?></td>
                        <td><?= number_format($row['remain_afg'], 2) ?></td>
                        <td><?= number_format($row['remain_usd'], 2) ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <!-- جدول شرکت‌ها -->
    <input type="text" id="searchCompany" class="form-control search-input no-print mb-3 text-center"
        placeholder="جستجوی شرکت...">
    <div id="reportCompanies">
        <h3 class="text-center mt-4 mb-2" style="color:#28a745;">🏢 گزارش شرکت‌ها</h3>
        <button class="btn btn-success btn-print no-print mb-2" onclick="printTable('reportCompaniesTable')">🖨 چاپ
            شرکت‌ها</button>
        <table id="reportCompaniesTable" class="table table-bordered table-striped table-hover text-center"
            style="background-color:#e6ffe6;">
            <thead class="table-success">
                <tr>
                    <th>#</th>
                    <th>شرکت</th>
                    <th>جمع خرید (AFN)</th>
                </tr>
            </thead>
            <tbody>
                <?php $i = 1;
                while ($row = $report_companies->fetch_assoc()): ?>
                    <tr>
                        <td><?= $i++ ?></td>
                        <td><?= htmlspecialchars($row['supplier_name']) ?></td>
                        <td><?= number_format($row['total_purchase'], 2) ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <script>
        // جستجوی زنده مشتری
        document.getElementById('searchCustomer').addEventListener('input', function () {
            let val = this.value.toLowerCase();
            document.querySelectorAll('#reportCustomersTable tbody tr').forEach(tr => {
                tr.style.display = tr.innerText.toLowerCase().includes(val) ? '' : 'none';
            });
        });

        // جستجوی زنده شرکت
        document.getElementById('searchCompany').addEventListener('input', function () {
            let val = this.value.toLowerCase();
            document.querySelectorAll('#reportCompaniesTable tbody tr').forEach(tr => {
                tr.style.display = tr.innerText.toLowerCase().includes(val) ? '' : 'none';
            });
        });

        // چاپ جدول مجزا
        function printTable(tableId) {
            let tableContent = document.getElementById(tableId).outerHTML;
            let win = window.open('', '', 'height=700,width=900');
            win.document.write('<html><head><title>چاپ گزارش</title>');
            win.document.write('<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">');
            win.document.write('<style>body{direction:rtl;font-family:Tahoma,sans-serif;} table{width:100%;border-collapse:collapse;} th,td{border:1px solid #000;padding:5px;text-align:center;} th{background-color:#007bff;color:#fff;}</style>');
            win.document.write('</head><body>');
            win.document.write(tableContent);
            win.document.write('</body></html>');
            win.document.close();
            win.print();
        }
    </script>
</body>