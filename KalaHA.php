<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Navbar مدرن</title>
    <link rel="stylesheet" href="jQuery/lib/bootstrap.min.css">
    <style>
        body {
            margin: 0;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background: url("https://images.unsplash.com/photo-1519389950473-47ba0277781c?auto=format&fit=crop&w=1600&q=80") no-repeat center center/cover;
            height: 100vh;
        }

        .overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.55);
            z-index: -1;
        }

        .navbar-custom {
            background: rgba(44, 62, 80, 0.85);
            padding: 12px 40px;
            border-radius: 0 0 20px 20px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
            backdrop-filter: blur(8px);
        }

        .navbar-custom .nav-link {
            color: #fff !important;
            font-weight: 500;
            font-size: 17px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 8px 15px;
            border-radius: 10px;
        }

        .navbar-custom .nav-link:hover {
            background: #3498db;
            color: #fff !important;
            transform: translateY(-2px);
        }

        .navbar-custom .nav-link.active {
            background: #ffd700;
            color: #000 !important;
            font-weight: 600;
        }

        .hero-text {
            text-align: center;
            color: white;
            margin-top: 120px;
        }

        .hero-text h1 {
            font-size: 45px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .hero-text p {
            font-size: 20px;
            color: #ddd;
        }
    </style>
</head>

<body>
    <div class="overlay"></div>

    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container-fluid justify-content-center">
            <ul class="navbar-nav">
                <li class="nav-item mx-2">
                    <a class="nav-link active" aria-current="page" href="darjAjnas.php">
                        <ion-icon name="cube-outline"></ion-icon> درج اجناس
                    </a>
                </li>
                <li class="nav-item mx-2">
                    <a class="nav-link" href="#">
                        <ion-icon name="pricetags-outline"></ion-icon> درج واحد های خرید
                    </a>
                </li>
                <li class="nav-item mx-2">
                    <a class="nav-link" href="#">
                        <ion-icon name="cash-outline"></ion-icon> درج مصارف و کرایه
                    </a>
                </li>
            </ul>
        </div>
    </nav>

    <div class="hero-text">
        <h1>سیستم مدیریت فروشگاها ودوکان ها</h1>
        <p>اینجا همه‌چیز ساده و مدرن مدیریت می‌شود</p>
    </div>

    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</body>

</html>