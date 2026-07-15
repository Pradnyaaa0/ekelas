<?php
session_start();
require_once(__DIR__ . '/../config/database.php');
require_once(__DIR__ . '/../includes/auth.php');

requireSiswa();

// Ambil ID siswa dari session
$siswa_id = $_SESSION['user_id'] ?? null;

if (!$siswa_id) {
    header('Location: /login.php');
    exit;
}

// Ambil data siswa dari database
$stmt = $conn->prepare("SELECT nama, email FROM siswa WHERE id = ?");
$stmt->execute([$siswa_id]);
$siswa = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$siswa) {
    die('Data siswa tidak ditemukan.');
}

$nama  = $siswa['nama'];
$email = $siswa['email'];
$role  = 'Siswa';

$current_page = basename($_SERVER['PHP_SELF'], '.php');
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profil Siswa</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body {
            margin: 0;
            padding: 0;
            background-color: #f8f9fa;
        }
        .navbar-ekelas {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 50px;
            background-color: #0d6efd;
            color: white;
            z-index: 100;
            padding: 0 1.5rem;
        }
        .ekelas-brand {
            font-weight: 600;
            font-size: 18px;
            color: white;
        }
        .nav-link-ekelas {
            color: white;
            text-decoration: none;
            font-weight: 500;
        }
        .nav-link-ekelas:hover {
            color: #e2e6ea;
        }
        .sidebar {
            background-color: #1f2d3d;
            position: fixed;
            top: 50px;
            bottom: 0;
            left: 0;
            width: 240px;
            z-index: 99;
        }
        .sidebar-sticky {
            height: calc(100vh - 50px);
            overflow-y: auto;
        }
        .profile-img {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 0.5rem;
        }
        .profile-name {
            color: #fff;
            font-weight: 600;
            margin-bottom: 0;
        }
        .profile-role {
            font-size: 0.85rem;
            color: #adb5bd;
            margin-bottom: 1rem;
        }
        .nav-link {
            font-weight: 500;
            color: #fff;
            padding: 0.65rem 1rem;
            display: flex;
            align-items: center;
            border-radius: 0.4rem;
            transition: background-color 0.2s ease;
            margin-bottom: 0.5rem;
        }
        .nav-link i {
            margin-right: 0.75rem;
            font-size: 1rem;
        }
        .nav-link.active-custom {
            background-color: #3c4a5b;
            color: #fff;
            font-weight: bold;
            border-left: 4px solid #ffa500;
            padding-left: calc(1rem - 4px);
        }
        .nav-link:hover {
            background-color: #3c4a5b;
            color: #fff;
        }
        .main-content {
            margin-top: 50px;
            margin-left: 240px;
            padding: 2rem;
        }
        .profile-card {
            max-width: 600px;
            background-color: white;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .profile-icon {
            font-size: 60px;
            color: #0d6efd;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar-ekelas d-flex justify-content-between align-items-center">
    <div class="d-flex align-items-center gap-2">
        <i class="fas fa-graduation-cap text-white"></i>
        <span class="ekelas-brand">eKelas</span>
    </div>
    <div class="d-flex align-items-center gap-4">
        <a href="/siswa/dashboard.php" class="nav-link-ekelas">
            <i class="fas fa-globe"></i> Dashboard
        </a>
        <div class="dropdown">
            <a href="#" class="nav-link-ekelas dropdown-toggle" data-bs-toggle="dropdown">
                <i class="fas fa-user-circle"></i> <?= htmlspecialchars($nama) ?>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="/siswa/profil.php">Profil</a></li>
                <li><a class="dropdown-item" href="/logout.php">Logout</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Sidebar -->
<nav id="sidebarMenu" class="sidebar">
    <div class="sidebar-sticky d-flex flex-column align-items-center pt-3">
        <img src="https://i1.sndcdn.com/artworks-0EgHrWMz1UMPzydf-WDPNsg-t500x500.jpg" alt="Profile" class="profile-img">
        <p class="profile-name"><?= htmlspecialchars($nama) ?></p>
        <small class="profile-role"><?= $role ?></small>

        <ul class="nav flex-column w-100 mt-4 px-2">
            <li class="nav-item">
                <a class="nav-link <?= ($current_page == 'dashboard') ? 'active-custom' : '' ?>" href="/siswa/dashboard.php">
                    <i class="fas fa-clock"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= ($current_page == 'kursus' || $current_page == 'materi') ? 'active-custom' : '' ?>" href="/siswa/kursus/">
                    <i class="fas fa-book"></i> Kursus Saya
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= ($current_page == 'profil') ? 'active-custom' : '' ?>" href="/siswa/profil.php">
                    <i class="fas fa-user"></i> Profil
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= ($current_page == 'detail' && strpos($_SERVER['REQUEST_URI'], '/nilai/') !== false) ? 'active-custom' : '' ?>" href="/siswa/latihan/nilai/detail.php">
                    <i class="fas fa-chart-line"></i> Nilai & Progress
                </a>
            </li>
        </ul>
    </div>
</nav>

<!-- Konten Profil -->
<main class="main-content">
    <div class="profile-card mx-auto">
        <div class="text-center mb-4">
            <i class="fas fa-user-circle profile-icon"></i>
            <h4 class="mt-2"><?= htmlspecialchars($nama) ?></h4>
            <p class="text-muted"><?= htmlspecialchars($role) ?></p>
        </div>

        <table class="table table-bordered">
            <tr>
                <th>Nama</th>
                <td><?= htmlspecialchars($nama) ?></td>
            </tr>
            <tr>
                <th>Email</th>
                <td><?= htmlspecialchars($email) ?></td>
            </tr>
            <tr>
                <th>Role</th>
                <td><?= htmlspecialchars($role) ?></td>
            </tr>
        </table>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
