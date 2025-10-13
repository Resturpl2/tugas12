<?php
session_start();

// Login sederhana (tanpa database)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);

    if ($username === "admin" && $password === "12345") {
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
    * { box-sizing: border-box; font-family: 'Poppins', sans-serif; }

    body {
        margin: 0;
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        overflow: hidden;
        transition: all 1s ease;
        background: linear-gradient(135deg, #141E30, #243B55);
        color: #fff;
    }

    /* ☀️ MODE TERANG */
    body.light-mode {
        background: linear-gradient(135deg, #e0eafc, #cfdef3);
        color: #222;
    }

    /* 🔘 Tombol mode */
    header {
        position: absolute;
        top: 25px;
        right: 30px;
    }

    .mode-btn {
        padding: 10px 18px;
        border: none;
        border-radius: 10px;
        cursor: pointer;
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(10px);
        color: #fff;
        font-weight: 500;
        transition: 0.4s;
    }

    .light-mode .mode-btn {
        background: rgba(0, 0, 0, 0.1);
        color: #222;
    }

    .mode-btn:hover { transform: scale(1.05); }

    /* ✨ Login box */
    .login-box {
        width: 340px;
        padding: 40px;
        border-radius: 20px;
        text-align: center;
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(12px);
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.2);
        animation: fadeIn 1s ease;
        transition: all 0.8s ease;
    }

    .light-mode .login-box {
        background: rgba(255, 255, 255, 0.7);
        box-shadow: 0 0 25px rgba(0, 0, 0, 0.1);
    }

    h2 {
        margin-bottom: 20px;
        font-weight: 600;
        letter-spacing: 1px;
    }

    input {
        width: 100%;
        padding: 12px;
        margin: 10px 0;
        border-radius: 10px;
        border: none;
        outline: none;
        font-size: 14px;
        transition: 0.3s;
    }

    input:focus { box-shadow: 0 0 8px rgba(0, 255, 255, 0.5); }

    .light-mode input:focus {
        box-shadow: 0 0 8px rgba(0, 0, 0, 0.3);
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
    }

    .btn:hover {
        background: #0077b6;
        transform: translateY(-2px);
    }

    .light-mode .btn {
        background: #2ecc71;
    }

    .light-mode .btn:hover {
        background: #27ae60;
    }

    .error {
        background: rgba(255, 0, 0, 0.2);
        padding: 10px;
        border-radius: 8px;
        margin-bottom: 10px;
        color: #ffb3b3;
        animation: fadeIn 0.6s ease;
    }

    .light-mode .error {
        color: #c0392b;
        background: rgba(255, 0, 0, 0.1);
    }

    /* 🔮 Efek background neon */
    .bg-shape {
        position: absolute;
        border-radius: 50%;
        filter: blur(120px);
        opacity: 0.6;
        z-index: -1;
        animation: float 10s ease-in-out infinite alternate;
    }
    .shape1 { width: 350px; height: 350px; background: #00b4d8; top: 10%; left: 10%; }
    .shape2 { width: 400px; height: 400px; background: #0077b6; bottom: 10%; right: 15%; }

    .light-mode .shape1 { background: #a1c4fd; }
    .light-mode .shape2 { background: #c2e9fb; }

    @keyframes float {
        from { transform: translateY(0); }
        to { transform: translateY(-40px); }
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-20px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>
</head>
<body>

<!-- 🌗 Tombol mode -->
<header>
    <button class="mode-btn" onclick="toggleMode()">🌙/☀️</button>
</header>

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

<script>
function toggleMode() {
    document.body.classList.toggle('light-mode');
}
</script>

</body>
</html>
