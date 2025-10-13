<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}
$user = $_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - SB Admin Pro</title>

    <!-- Bootstrap & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        /* 🎨 Warna dasar dan tema */
        :root {
            --bg-light: linear-gradient(135deg, #e0eafc, #cfdef3);
            --bg-dark: linear-gradient(135deg, #141E30, #243B55);
            --text-light: #000;
            --text-dark: #fff;
            --card-bg-light: rgba(255, 255, 255, 0.85);
            --card-bg-dark: rgba(255, 255, 255, 0.1);
        }

        /* 🌌 Style dasar */
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            display: flex;
            min-height: 100vh;
            overflow-x: hidden;
            background: var(--bg-dark);
            color: var(--text-dark);
            transition: background 1s, color 1s;
        }

        /* 🔵 Efek blur neon melayang */
        .bg-shape {
            position: fixed;
            width: 400px;
            height: 400px;
            border-radius: 50%;
            filter: blur(120px);
            opacity: 0.6;
            animation: float 10s ease-in-out infinite alternate;
            z-index: 0; /* tetap di bawah semua elemen UI */
        }

        .bg-shape.one { top: 10%; left: 10%; background: #00b4d8; }
        .bg-shape.two { bottom: 15%; right: 10%; background: #0077b6; }

        @keyframes float {
            from { transform: translateY(0); }
            to { transform: translateY(-40px); }
        }

        /* 📁 Sidebar */
        .sidebar {
            width: 240px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(12px);
            position: fixed;
            height: 100%;
            display: flex;
            flex-direction: column;
            z-index: 10; /* cukup tinggi tapi tidak menutupi dropdown */
            animation: slideInLeft 0.6s ease;
            border-right: 1px solid rgba(255, 255, 255, 0.2);
        }

        @keyframes slideInLeft {
            from { transform: translateX(-100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }

        .sidebar h4 {
            text-align: center;
            padding: 25px 0;
            margin: 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            font-weight: 600;
            letter-spacing: 1px;
            color: inherit;
        }

        .sidebar a {
            color: inherit;
            text-decoration: none;
            padding: 12px 20px;
            display: block;
            transition: 0.3s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: rgba(255, 255, 255, 0.15);
            padding-left: 25px;
        }

        /* 📄 Konten utama */
        .content {
            margin-left: 240px;
            flex: 1;
            z-index: 5;
            animation: fadeIn 1s ease;
            position: relative;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* 🔝 Topbar */
        .topbar {
            background: rgba(255, 255, 255, 0.85);
            border-bottom: 1px solid rgba(0, 0, 0, 0.1);
            padding: 12px 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            backdrop-filter: blur(10px);
            z-index: 20; /* agar dropdown muncul di atas sidebar */
            transition: background 0.6s, color 0.6s;
        }

        .dark-mode .topbar {
            background: rgba(255, 255, 255, 0.05);
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            color: var(--text-dark);
        }

        .light-mode .topbar {
            background: rgba(255, 255, 255, 0.9);
            color: var(--text-light);
        }

        /* 📦 Card */
        .card {
            border: none;
            border-radius: 12px;
            background: var(--card-bg-dark);
            backdrop-filter: blur(12px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            transition: all 0.3s, color 0.5s;
            color: var(--text-dark);
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        }

        /* 🌗 Mode terang & gelap */
        .dark-mode {
            background: var(--bg-dark);
            color: var(--text-dark);
        }

        .light-mode {
            background: var(--bg-light);
            color: var(--text-light);
        }

        .light-mode .sidebar {
            background: rgba(255, 255, 255, 0.7);
            color: var(--text-light);
        }

        .light-mode .card {
            background: var(--card-bg-light);
            color: var(--text-light);
        }

        /* 🌞 Tombol mode toggle */
        .mode-toggle {
            cursor: pointer;
            font-size: 20px;
            transition: transform 0.3s;
        }

        .mode-toggle:hover {
            transform: rotate(20deg);
        }

        /* 🧭 Dropdown text fix */
        .dropdown-menu {
            z-index: 9999 !important; /* pastikan selalu di atas sidebar */
        }
    </style>
</head>
<body class="dark-mode">

    <!-- 🔵 Background efek neon -->
    <div class="bg-shape one"></div>
    <div class="bg-shape two"></div>

    <!-- 📁 Sidebar -->
    <div class="sidebar">
        <h4>Ambatukam</h4>
        <a href="#" class="active"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a>
        <a href="#"><i class="bi bi-people me-2"></i>Users</a>
        <a href="#"><i class="bi bi-gear me-2"></i>Settings</a>
        <a href="#"><i class="bi bi-bar-chart-line me-2"></i>Reports</a>

        <div class="mt-auto text-center p-3" style="font-size: 13px;">
            Login sebagai <b><?= htmlspecialchars($user) ?></b>
        </div>
    </div>

    <!-- 🧩 Konten utama -->
    <div class="content">

        <!-- 🔝 Topbar -->
        <div class="topbar">
            <h5 class="m-0">Dashboard</h5>
            <div class="d-flex align-items-center gap-3">
                <i class="bi bi-brightness-high mode-toggle" id="modeToggle"></i>
                <div class="dropdown">
                    <a href="#" class="text-decoration-none dropdown-toggle" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle fs-5 me-1"></i> <?= htmlspecialchars($user) ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="#"><i class="bi bi-person me-2"></i>Profil</a></li>
                        <li><a class="dropdown-item" href="#"><i class="bi bi-gear me-2"></i>Pengaturan</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- 📊 Isi Dashboard -->
        <div class="main p-4">
            <div class="card p-4 mb-4">
                <h4>Selamat Datang, <?= htmlspecialchars($user) ?> 👋</h4>
                <p>Anda berhasil login!</p>
            </div>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card p-4 text-center">
                        <i class="bi bi-people fs-2 text-info mb-2"></i>
                        <h6>Pengguna Aktif</h6>
                        <h3 class="fw-bold">2M</h3>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card p-4 text-center">
                        <i class="bi bi-envelope fs-2 text-success mb-2"></i>
                        <h6>Pesan Baru</h6>
                        <h3 class="fw-bold">0</h3>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card p-4 text-center">
                        <i class="bi bi-exclamation-circle fs-2 text-warning mb-2"></i>
                        <h6>Tugas Tertunda</h6>
                        <h3 class="fw-bold">999+</h3>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- 🧠 Script -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const toggle = document.getElementById("modeToggle");
        const body = document.body;
        let darkMode = true;

        toggle.addEventListener("click", () => {
            darkMode = !darkMode;
            body.classList.toggle("light-mode", !darkMode);
            body.classList.toggle("dark-mode", darkMode);

            // Ganti ikon sesuai mode
            toggle.className = darkMode
                ? "bi bi-brightness-high mode-toggle"
                : "bi bi-moon mode-toggle";
        });
    </script>
</body>
</html>
