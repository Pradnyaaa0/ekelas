<!-- Sidebar Admin -->
<nav id="sidebar" class="col-md-3 col-lg-2 d-md-block bg-dark sidebar collapse">
    <div class="position-sticky pt-3">
        <div class="text-center mb-4">
            <h6 class="mt-2 text-white"><?= $_SESSION['nama'] ?? 'Administrator' ?></h6>
        </div>

        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link text-white <?= ($current_page == 'dashboard') ? 'active-custom' : '' ?>" href="/admin/dashboard.php">
                    <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white <?= ($current_page == 'manajemen kursus') ? 'active-custom' : '' ?>" href="/admin/kursus/index.php">
                    <i class="fas fa-book me-2"></i> Kursus
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white <?= ($current_page == 'manajemen materi') ? 'active-custom' : '' ?>" href="/admin/materi/index.php">
                    <i class="fas fa-file-alt me-2"></i> Materi
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white <?= ($current_page == 'manajemen soal') ? 'active-custom' : '' ?>" href="/admin/soal/index.php">
                    <i class="fas fa-question-circle me-2"></i> Soal
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white <?= ($current_page == 'nilai siswa') ? 'active-custom' : '' ?>" href="/admin/nilai/index.php">
                    <i class="fas fa-chart-bar me-2"></i> Nilai Siswa
                </a>
            </li>
            <li class="nav-item mt-3">
                <a class="nav-link text-danger" href="../../logout.php">
                    <i class="fas fa-sign-out-alt me-2"></i> Logout
                </a>
            </li>
        </ul>
    </div>
</nav>
