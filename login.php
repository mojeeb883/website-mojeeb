<?php
session_start();

// اتصال به دیتابیس
$conn = new mysqli("localhost", "root", "", "mojeeb_db");
if ($conn->connect_error) {
	die("اتصال ناکام شد: " . $conn->connect_error);
}

// اگر کوکی موجود باشه و سیشن خالی باشه → لاگین اتومات
if (isset($_COOKIE["user"]) && !isset($_SESSION["user"])) {
	$_SESSION["user"] = $_COOKIE["user"];
	header("Location: home.php");
	exit;
}

// لاگین
if ($_SERVER["REQUEST_METHOD"] === "POST") {
	$username = $_POST["username"];
	$password = $_POST["password"];
	$remember = isset($_POST["remember"]);

	// چک کاربر در دیتابیس
	$stmt = $conn->prepare("SELECT * FROM users WHERE username=? LIMIT 1");
	$stmt->bind_param("s", $username);
	$stmt->execute();
	$res = $stmt->get_result();
	$user = $res->fetch_assoc();

	if ($user && hash("sha256", $password) === $user["password"]) {
		$_SESSION["user"] = $user["username"];

		// Remember me → ساخت کوکی
		if ($remember) {
			setcookie("user", $user["username"], time() + (86400 * 7), "/");
		}

		header("Location: home.php");
		exit;
	} else {
		$error = "❌ نام کاربری یا رمز عبور اشتباه است!";
	}
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
	<meta charset="UTF-8">
	<title>ورود</title>
	<style>
		body {
			margin: 0;
			padding: 0;
			font-family: 'Segoe UI', Tahoma, sans-serif;
			background: linear-gradient(135deg, #1e3a8a, #9fb8d5ff);
			display: flex;
			justify-content: center;
			align-items: center;
			height: 100vh;
		}

		.container {
			background: white;
			border-radius: 12px;
			padding: 2rem;
			width: 350px;
			box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
			text-align: center;
		}

		.container img {
			width: 50% !important;
			height: 50% !important;
		}

		.container h2 {
			margin-bottom: 10px;
			color: #1e3a8a;
		}

		.form-group {
			margin-bottom: 1rem;
			text-align: right;
		}

		label {
			font-size: 14px;
			font-weight: 600;
			color: #1e3a8a;
			display: block;
			margin-bottom: 0.3rem;
		}

		input[type="text"],
		input[type="password"] {
			width: 100%;
			padding: 10px;
			border: 1px solid #93c5fd;
			border-radius: 8px;
			font-size: 14px;
			box-sizing: border-box;
		}

		input:focus {
			outline: none;
			border-color: #2563eb;
			box-shadow: 0 0 6px rgba(37, 99, 235, 0.4);
		}

		.checkbox {
			display: flex;
			align-items: center;
			gap: 6px;
			font-size: 14px;
			color: #1e3a8a;
			margin: 0.5rem 0 1rem;
		}

		button {
			width: 100%;
			padding: 10px;
			background: #2563eb;
			border: none;
			border-radius: 8px;
			color: white;
			font-weight: 600;
			font-size: 15px;
			cursor: pointer;
			transition: 0.3s;
		}

		button:hover {
			background: #1d4ed8;
		}

		.error {
			color: red;
			font-size: 14px;
			margin-bottom: 1rem;
		}

		.register-link {
			margin-top: 1rem;
			font-size: 14px;
		}

		.register-link a {
			color: #2563eb;
			font-weight: 600;
			text-decoration: none;
		}

		.register-link a:hover {
			text-decoration: underline;
		}
	</style>
</head>

<body>

	<div class="container">
		<img src="WhatsApp Image 2025-06-24 at 14.57.19_9a8f3760.jpg" alt="لوگو"
			style="width:70px;height:70px;margin-bottom:1rem;">
		<h2>ورود به حساب</h2>
		<?php if (!empty($error)): ?>
			<p class="error"><?= $error ?></p>
		<?php endif; ?>

		<form method="post">
			<div class="form-group">
				<label>نام کاربری</label>
				<input type="text" name="username" required placeholder="نام کاربری خود را وارد کنید">
			</div>
			<div class="form-group">
				<label>رمز عبور</label>
				<input type="password" name="password" required placeholder="رمز عبور خود را وارد کنید">
			</div>
			<div class="checkbox">
				<input type="checkbox" name="remember" id="remember">
				<label for="remember">مرا به خاطر داشته باش</label>
			</div>
			<button type="submit">ورود</button>
		</form>

		<p class="register-link">
			حساب کاربری ندارید؟ <a href="register.php">ثبت نام</a>
		</p>
	</div>

</body>

</html>