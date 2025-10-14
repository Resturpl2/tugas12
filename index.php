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
    <title>Ambatukam.id</title>

    <!-- Bootstrap & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            display: flex;
            min-height: 100vh;
            overflow-x: hidden;
            background: linear-gradient(135deg, #141E30, #243B55);
            color: #fff;
        }

        /* 🌌 Background efek neon */
        .bg-shape {
            position: fixed;
            width: 400px;
            height: 400px;
            border-radius: 50%;
            filter: blur(120px);
            opacity: 0.6;
            animation: float 10s ease-in-out infinite alternate;
            z-index: 0;
        }
        .bg-shape.one { top: 10%; left: 10%; background: #00b4d8; }
        .bg-shape.two { bottom: 15%; right: 10%; background: #0077b6; }
        @keyframes float { from { transform: translateY(0); } to { transform: translateY(-40px); } }

        /* 📁 Sidebar */
        .sidebar {
            width: 240px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(12px);
            color: #fff;
            position: fixed;
            height: 100%;
            display: flex;
            flex-direction: column;
            z-index: 1000;
            border-right: 1px solid rgba(255, 255, 255, 0.2);
            transition: transform 0.3s ease;
        }

        .sidebar h4 {
            text-align: center;
            padding: 25px 0;
            margin: 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            font-weight: 600;
        }

        .sidebar a {
            color: #e4e4e4;
            text-decoration: none;
            padding: 12px 20px;
            display: block;
            transition: 0.3s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: rgba(255, 255, 255, 0.15);
            color: #fff;
            padding-left: 25px;
        }

        /* 📱 Responsif sidebar */
        @media (max-width: 991px) {
            .sidebar {
                transform: translateX(-100%);
                position: fixed;
            }
            .sidebar.active {
                transform: translateX(0);
            }
        }

        /* 📄 Konten utama */
        .content {
            margin-left: 240px;
            flex: 1;
            z-index: 1;
            transition: margin-left 0.3s ease;
        }

        @media (max-width: 991px) {
            .content {
                margin-left: 0;
            }
        }

        /* 🔝 Topbar */
        .topbar {
            background: rgba(255, 255, 255, 0.1);
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            padding: 12px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            backdrop-filter: blur(10px);
            position: sticky;
            top: 0;
            z-index: 900;
        }

        .menu-toggle {
            font-size: 24px;
            cursor: pointer;
            display: none;
        }

        @media (max-width: 991px) {
            .menu-toggle {
                display: block;
            }
        }

        /* 📦 Card */
        .card {
            border: none;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(12px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            transition: all 0.3s;
            color: #fff;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        }
    </style>
</head>
<body>

    <div class="bg-shape one"></div>
    <div class="bg-shape two"></div>

    <!-- 📁 Sidebar -->
    <div class="sidebar" id="sidebar">
        <h4>Ambatukam.id</h4>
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
        <div class="topbar">
            <div class="d-flex align-items-center gap-3">
                <i class="bi bi-list menu-toggle" id="menuToggle"></i>
                <h5 class="m-0">Dashboard</h5>
            </div>
            <div class="d-flex align-items-center gap-3">
                <div class="dropdown">
                    <a href="#" class="text-decoration-none text-reset dropdown-toggle" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle fs-5"></i> <?= htmlspecialchars($user) ?>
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

        <div class="main p-4">
            <div class="card p-4 mb-4 text-center">
                <h4>Selamat Datang, <?= htmlspecialchars($user) ?> 👋</h4>
                <p>Anda berhasil login</p>
            </div>

            <div class="row g-4">
                <div class="col-md-4 col-12">
                    <div class="card p-4 text-center">
                        <i class="bi bi-people fs-2 text-info mb-2"></i>
                        <h6>Pengguna Aktif</h6>
                        <h3 class="fw-bold">2M</h3>
                    </div>
                </div>
                <div class="col-md-4 col-12">
                    <div class="card p-4 text-center">
                        <i class="bi bi-envelope fs-2 text-success mb-2"></i>
                        <h6>Pesan Baru</h6>
                        <h3 class="fw-bold">999+</h3>
                    </div>
                </div>
                <div class="col-md-4 col-12">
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
        const sidebar = document.getElementById("sidebar");
        const menuToggle = document.getElementById("menuToggle");

        menuToggle.addEventListener("click", () => {
            sidebar.classList.toggle("active");
        });
    </script>
</body>
</html>
