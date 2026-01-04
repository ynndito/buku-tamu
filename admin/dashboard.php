<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/../config/database.php';

try {
    $db = getDB();
    
    // Get statistics
    $totalVisitors = $db->query("SELECT COUNT(*) as total FROM visitors")->fetch()['total'];
    $todayVisitors = $db->query("SELECT COUNT(*) as total FROM visitors WHERE DATE(tanggal_tamu) = CURDATE()")->fetch()['total'];
    $monthVisitors = $db->query("SELECT COUNT(*) as total FROM visitors WHERE MONTH(tanggal_tamu) = MONTH(CURDATE()) AND YEAR(tanggal_tamu) = YEAR(CURDATE())")->fetch()['total'];
    $withPengikut = $db->query("SELECT COUNT(*) as total FROM visitors WHERE jumlah_pengikut > 0")->fetch()['total'];
    
} catch (PDOException $e) {
    $totalVisitors = 0;
    $todayVisitors = 0;
    $monthVisitors = 0;
    $withPengikut = 0;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Buku Tamu Digital KPU</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-gradient-to-br from-slate-50 to-gray-100 min-h-screen">
    <!-- Navbar -->
    <nav class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 py-4 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-full flex items-center justify-center shadow-md bg-white">
    <img src="../assets/img/logo-kpu.png"
         alt="Logo KPU"
         class="w-9 h-9 object-contain">
</div>
                <div>
                    <h1 class="text-xl font-bold text-gray-800">Dashboard Admin</h1>
                    <p class="text-xs text-gray-500">Buku Tamu Digital</p>
                </div>
            </div>
            <div class="flex gap-4 items-center">
                <span class="text-sm text-gray-600"><?php echo htmlspecialchars($_SESSION['admin_username']); ?></span>
                <a href="visitors.php" class="px-4 py-2 bg-[#8B1538] text-white rounded-lg hover:bg-[#6B0F2D] transition">Kelola Data Tamu</a>
                <a href="logout.php" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">Logout</a>
            </div>
        </div>
    </nav>

    <!-- Stats -->
    <div class="max-w-7xl mx-auto px-4 py-8">
        <div class="grid md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-2xl p-6 shadow-lg border-l-4 border-[#8B1538]">
                <p class="text-gray-600 text-sm mb-2">Total Tamu</p>
                <p class="text-4xl font-bold text-[#8B1538]"><?php echo $totalVisitors; ?></p>
            </div>
            <div class="bg-white rounded-2xl p-6 shadow-lg border-l-4 border-blue-500">
                <p class="text-gray-600 text-sm mb-2">Tamu Hari Ini</p>
                <p class="text-4xl font-bold text-blue-600"><?php echo $todayVisitors; ?></p>
            </div>
            <div class="bg-white rounded-2xl p-6 shadow-lg border-l-4 border-green-500">
                <p class="text-gray-600 text-sm mb-2">Tamu Bulan Ini</p>
                <p class="text-4xl font-bold text-green-600"><?php echo $monthVisitors; ?></p>
            </div>
            <div class="bg-white rounded-2xl p-6 shadow-lg border-l-4 border-orange-500">
                <p class="text-gray-600 text-sm mb-2">Dengan Pengikut</p>
                <p class="text-4xl font-bold text-orange-600"><?php echo $withPengikut; ?></p>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-lg p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Selamat Datang, <?php echo htmlspecialchars($_SESSION['admin_username']); ?>!</h2>
            <p class="text-gray-600 mb-6">Gunakan menu di atas untuk mengelola data tamu.</p>
            
            <div class="grid md:grid-cols-2 gap-4">
                <a href="visitors.php" class="p-6 bg-gradient-to-br from-[#8B1538] to-[#6B0F2D] text-white rounded-lg hover:shadow-lg transition">
                    <h3 class="text-lg font-bold mb-2">📋 Kelola Data Tamu</h3>
                    <p class="text-sm opacity-90">Lihat, tambah, edit, dan hapus data tamu</p>
                </a>
                <a href="export.php" class="p-6 bg-gradient-to-br from-red-600 to-red-700 text-white rounded-lg hover:shadow-lg transition">
                    <h3 class="text-lg font-bold mb-2">📄 Export Laporan</h3>
                    <p class="text-sm opacity-90">Cetak laporan data tamu (PDF/CSV)</p>
                </a>
            </div>
        </div>
    </div>
</body>
</html>
