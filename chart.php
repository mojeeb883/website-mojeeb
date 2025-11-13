<?php
$conn = new mysqli("localhost", "root", "", "mojeeb_db");
if ($conn->connect_error)
    die("اتصال ناکام شد: " . $conn->connect_error);

// --- داده‌ها از جدول products ---
$sales_week = array_fill(0, 7, 0);
$sales_month = array_fill(1, 12, 0);
$sales_year = [];

$res = $conn->query("SELECT created_at, quantity, name AS product FROM products");
while ($row = $res->fetch_assoc()) {
    $date = strtotime($row['created_at']);
    $qty = intval($row['quantity']);

    // فروش هفتگی
    $day = date('w', $date);
    $day_index = ($day == 0) ? 6 : $day - 1; // شنبه = 0
    $sales_week[$day_index] += $qty;

    // فروش ماهانه
    $month = intval(date('n', $date));
    $sales_month[$month] += $qty;

    // فروش سالانه
    $yr = date('Y', $date);
    if (!isset($sales_year[$yr]))
        $sales_year[$yr] = 0;
    $sales_year[$yr] += $qty;
}

// چارت دایره‌ای
$pie_labels = [];
$pie_data = [];
$res = $conn->query("SELECT name AS product, SUM(quantity) AS total_qty FROM products GROUP BY name");
while ($row = $res->fetch_assoc()) {
    $pie_labels[] = $row['product'];
    $pie_data[] = intval($row['total_qty']);
}

// رنگ‌های تصادفی
function randomColor()
{
    return 'hsl(' . rand(0, 360) . ',70%,60%)';
}
$pie_colors = array_map(function () {
    return randomColor(); }, $pie_labels);

$week_labels = ["شنبه", "یکشنبه", "دوشنبه", "سه‌شنبه", "چهارشنبه", "پنج‌شنبه", "جمعه"];
$month_labels = ["حمل", "ثور", "جوزا", "سرطان", "اسد", "سنبله", "میزان", "عقرب", "قوس", "جدی", "دلو", "حوت"];
$year_labels = array_keys($sales_year);
$year_data = array_values($sales_year);
?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>چارت محصولات</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {
            font-family: Tahoma, sans-serif;
            margin: 0;
            padding: 0;
        }

        .charts-footer {
            position: fixed;
            bottom: 50px;
            left: 43%;
            transform: translateX(-50%);
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            width: 90%;
            max-width: 1200px;
            padding: 15px;
            box-sizing: border-box;
            border-top: 2px solid #ddd;
            z-index: 100;
            border-radius: 8px 8px 0 0;
        }

        .chart-box {
            flex: 1;
            text-align: center;
            padding: 10px;
        }

        .chart-box .button-group button {
            background-color: #4081c1e7;
            color: white;
            border: 1px solid white;
            border-radius: 10px;
            padding: 10px;
            margin: 0 10px;
            cursor: pointer;
            transition: 0.3s;
        }

        .chart-box .button-group button:hover {
            transform: scale(1.1);
            background-color: #4081c1c0;
        }

        #lineChart {
            width: 100% !important;
            height: 280px !important;
        }

        #pieChart {
            width: 80% !important;
            max-width: 380px;
            height: 280px !important;
            margin: 0 auto;
        }
    </style>
</head>

<body>

    <div class="charts-footer">
        <!-- چارت دایره‌ای -->
        <div class="chart-box">
            <h4>فروش محصولات</h4>
            <canvas id="pieChart"></canvas>
        </div>

        <!-- چارت خطی -->
        <div class="chart-box">
            <div class="button-group">
                <button onclick="updateChart('week')">هفتگی</button>
                <button onclick="updateChart('month')">ماهانه</button>
                <button onclick="updateChart('year')">سالانه</button>
            </div>
            <canvas id="lineChart"></canvas>
        </div>
    </div>

    <script>
        const weekLabels = <?= json_encode($week_labels) ?>;
        const monthLabels = <?= json_encode($month_labels) ?>;
        const yearLabels = <?= json_encode($year_labels) ?>;

        const salesWeek = <?= json_encode($sales_week) ?>;
        const salesMonth = <?= json_encode(array_values($sales_month)) ?>;
        const salesYear = <?= json_encode($year_data) ?>;

        const pieLabels = <?= json_encode($pie_labels) ?>;
        const pieData = <?= json_encode($pie_data) ?>;
        const pieColors = <?= json_encode($pie_colors) ?>;

        const ctxLine = document.getElementById('lineChart').getContext('2d');
        let lineChart = new Chart(ctxLine, {
            type: 'line',
            data: {
                labels: weekLabels,
                datasets: [{
                    label: 'تعداد محصولات',
                    data: salesWeek,
                    borderColor: 'rgba(75,192,192,1)',
                    backgroundColor: 'rgba(75,192,192,0.2)',
                    fill: true,
                    tension: 0.3
                }]
            },
            options: { scales: { y: { beginAtZero: true } } }
        });

        function updateChart(type) {
            if (type == 'week') { lineChart.data.labels = weekLabels; lineChart.data.datasets[0].data = salesWeek; }
            else if (type == 'month') { lineChart.data.labels = monthLabels; lineChart.data.datasets[0].data = salesMonth; }
            else if (type == 'year') { lineChart.data.labels = yearLabels; lineChart.data.datasets[0].data = salesYear; }
            lineChart.update();
        }

        new Chart(document.getElementById('pieChart').getContext('2d'), {
            type: 'pie',
            data: { labels: pieLabels, datasets: [{ data: pieData, backgroundColor: pieColors }] },
            options: { plugins: { legend: { position: 'bottom' } } }
        });
    </script>

</body>

</html>