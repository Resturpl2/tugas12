<?php
session_start();

// Login sederhana tanpa database
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);

    if ($username === "admin" && $password === "123") {
        $_SESSION["user"] = $username;
        header("Location: index.php");
        exit();
    } elseif ($username === "user" && $password === "user123") {
        $_SESSION["user"] = $username;
        header("Location: index.php");
        exit();
    } else {
        $error = "❌ Username atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login | SB Admin Pro</title>
<style>
    * {
        box-sizing: border-box;
        font-family: 'Poppins', sans-serif;
    }

    body {
        margin: 0;
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        flex-direction: column;
        background: linear-gradient(135deg, #141E30, #243B55);
        color: #fff;
        overflow: hidden;
    }

    /* 💎 Kotak Login */
    .login-box {
        width: 90%;
        max-width: 360px;
        padding: 40px 30px;
        border-radius: 20px;
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(12px);
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.25);
        text-align: center;
        animation: fadeIn 1s ease;
        z-index: 1;
    }

    h2 {
        font-weight: 600;
        margin-bottom: 25px;
        font-size: 22px;
    }

    input {
        width: 100%;
        padding: 12px;
        margin: 8px 0;
        border-radius: 10px;
        border: none;
        outline: none;
        font-size: 14px;
        transition: 0.3s;
    }

    input:focus {
        box-shadow: 0 0 8px rgba(0, 255, 255, 0.5);
    }

    .btn {
        width: 100%;
        padding: 12px;
        background: #00b4d8;
        border: none;
        border-radius: 10px;
        color: white;
        cursor: pointer;
        transition: 0.3s;
        font-weight: 500;
        font-size: 15px;
        margin-top: 10px;
    }

    .btn:hover {
        background: #0077b6;
        transform: translateY(-2px);
    }

    .error {
        background: rgba(255, 0, 0, 0.2);
        padding: 10px;
        border-radius: 8px;
        margin-bottom: 10px;
        color: #ffb3b3;
        font-size: 14px;
        animation: fadeIn 0.6s ease;
    }

    /* 🔮 Efek latar belakang neon */
    .bg-shape {
        position: absolute;
        border-radius: 50%;
        filter: blur(120px);
        opacity: 0.6;
        z-index: 0;
        animation: float 10s ease-in-out infinite alternate;
    }

    .shape1 {
        width: 350px;
        height: 350px;
        background: #00b4d8;
        top: 10%;
        left: 10%;
    }

    .shape2 {
        width: 400px;
        height: 400px;
        background: #0077b6;
        bottom: 10%;
        right: 15%;
    }

    /* 🌀 Animasi */
    @keyframes float {
        from { transform: translateY(0); }
        to { transform: translateY(-40px); }
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* 📱 Responsif */
    @media (max-width: 768px) {
        .login-box { padding: 30px 20px; }
    }

    @media (max-width: 480px) {
        .login-box { width: 90%; padding: 25px 15px; }
        h2 { font-size: 20px; }
        input, .btn { font-size: 13px; }
    }
</style>
</head>
<body>

<!-- 🔮 Background efek -->
<div class="bg-shape shape1"></div>
<div class="bg-shape shape2"></div>

<!-- 📦 Login box -->
<div class="login-box">
    <h2>Login ke Dashboard</h2>

    <?php if (!empty($error)): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="username" placeholder="Username" required autocomplete="off">
        <input type="password" name="password" placeholder="Password" required>
        <button class="btn" type="submit">Masuk</button>
    </form>
</div>

</body>
</html>
