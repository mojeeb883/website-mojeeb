<!-- <!DOCTYPE html>
<html lang="en" dir="rtl">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <link rel="stylesheet" href="jQuery/lib/bootstrap.min.css">
  <style>
    .nav {
      background-color: #444;
      padding: 10px 30px;

    }

    .nav li a {
      color: white;
    }

    .nav ul li a :hover {
      background-color: #444;
    }

    .slide {

      width: 100%;
      height: 89.8vh;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      z-index: 0;
    }

    .d-block {
      object-fit: cover;

    }
  </style>
</head>

<body>

  <ul class="nav justify-content-center ">
    <li class="nav-item">
      <a class="nav-link active" aria-current="page" href="darjHsab.php">خرید از شرکت </a>
    </li>
    <li class="nav-item">
      <a class="nav-link" href="#">درج خرید</a>
    </li>
    <li class="nav-item">
      <a class="nav-link" href="#">رسید پول</a>
    </li>
    <li class="nav-item">
      <a class="nav-link" href="home.php">خانه</a>
    </li>
  </ul>




  <script src="jQuery/lib/bootstrap.min.js"></script>
  <script src="jQuery/jquery.js"></script>
  <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
  <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</body>

</html> -->



<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>

<body>
  <!DOCTYPE html>
  <html lang="fa" dir="rtl">

  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Navbar مدرن با پس‌زمینه</title>
    <link rel="stylesheet" href="jQuery/lib/bootstrap.min.css">
    <style>
      body {
        margin: 0;
        font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
        background: url("https://images.unsplash.com/photo-1503264116251-35a269479413?auto=format&fit=crop&w=1600&q=80") no-repeat center center/cover;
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
        background: rgba(252, 253, 254, 1);
        padding: 12px 40px;
        border-radius: 0 0 20px 20px;
        /* box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3); */
        backdrop-filter: blur(8px);
      }

      .navbar-custom .nav-link {
        color: #484747ff !important;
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
        /* margin-top: 120px; */
        margin:180px auto;
      }

      .hero-text h1 {
        font-size: 50px;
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
            <a class="nav-link active" href="darjHsab.php">
              <ion-icon name="cart-outline"></ion-icon> خرید از شرکت
            </a>
          </li>
          <li class="nav-item mx-2">
            <a class="nav-link" href="#">
              <ion-icon name="bag-add-outline"></ion-icon> درج خرید
            </a>
          </li>
          <li class="nav-item mx-2">
            <a class="nav-link" href="#">
              <ion-icon name="cash-outline"></ion-icon> رسید پول
            </a>
          </li>
          <li class="nav-item mx-2">
            <a class="nav-link" href="home.php">
              <ion-icon name="home-outline"></ion-icon> برگشت
            </a>
          </li>
        </ul>
      </div>
    </nav>

    <div class="hero-text">
      <h1>به فروشگاه مواد تعمیراتی مجیب الرحمن خوش آمدید </h1>
    </div>

    <!-- <script src="jQuery/lib/bootstrap.min.js"></script>
    <script src="jQuery/jquery.js"></script> -->
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
  </body>

  </html>

</body>

</html>