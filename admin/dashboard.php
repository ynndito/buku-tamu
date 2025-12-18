<?php
/**
 * Admin Dashboard
 * GET /admin/dashboard.php
 */

session_start();

// Check authentication
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: ../login.html');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Buku Tamu Digital KPU</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-gradient-to-br from-slate-50 to-gray-100">
    <!-- Redirect to main index with admin tab -->
    <script>
        // Store admin session flag
        sessionStorage.setItem('admin_logged_in', 'true');
        window.location.href = '../index.html#admin';
    </script>
    <div class="min-h-screen flex items-center justify-center">
        <p class="text-gray-600">Mengalihkan ke dashboard...</p>
    </div>
</body>
</html>

