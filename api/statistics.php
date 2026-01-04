<?php
/**
 * Statistics API (Admin Only)
 * GET /api/statistics.php
 */

session_start();
header('Content-Type: application/json');
require_once __DIR__ . '/../config/database.php';

// Check authentication
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    http_response_code(401);
    echo json_encode([
        'success' => false,
        'message' => 'Unauthorized'
    ]);
    exit;
}

try {
    $db = getDB();
    
    // Total visitors
    $stmt = $db->query("SELECT COUNT(*) as total FROM visitors");
    $totalVisitors = $stmt->fetch()['total'];
    
    // Visitors this month
    $stmt = $db->query("SELECT COUNT(*) as total FROM visitors 
                       WHERE MONTH(created_at) = MONTH(CURRENT_DATE()) 
                       AND YEAR(created_at) = YEAR(CURRENT_DATE())");
    $monthlyVisitors = $stmt->fetch()['total'];
    
    // Rombongan count
    $stmt = $db->query("SELECT COUNT(*) as total FROM visitors WHERE is_rombongan = 1");
    $rombonganCount = $stmt->fetch()['total'];
    
    // Visitors last month (for comparison)
    $stmt = $db->query("SELECT COUNT(*) as total FROM visitors 
                       WHERE MONTH(created_at) = MONTH(CURRENT_DATE() - INTERVAL 1 MONTH) 
                       AND YEAR(created_at) = YEAR(CURRENT_DATE() - INTERVAL 1 MONTH)");
    $lastMonthVisitors = $stmt->fetch()['total'];
    
    // Calculate percentage change
    $monthlyChange = 0;
    if ($lastMonthVisitors > 0) {
        $monthlyChange = round((($monthlyVisitors - $lastMonthVisitors) / $lastMonthVisitors) * 100, 1);
    } elseif ($monthlyVisitors > 0) {
        $monthlyChange = 100;
    }
    
    // Weekly visitors (last 7 days)
    $stmt = $db->query("SELECT COUNT(*) as total FROM visitors 
                       WHERE created_at >= DATE_SUB(CURRENT_DATE(), INTERVAL 7 DAY)");
    $weeklyVisitors = $stmt->fetch()['total'];
    
    // Last week visitors (for comparison)
    $stmt = $db->query("SELECT COUNT(*) as total FROM visitors 
                       WHERE created_at >= DATE_SUB(CURRENT_DATE(), INTERVAL 14 DAY) 
                       AND created_at < DATE_SUB(CURRENT_DATE(), INTERVAL 7 DAY)");
    $lastWeekVisitors = $stmt->fetch()['total'];
    
    $weeklyChange = 0;
    if ($lastWeekVisitors > 0) {
        $weeklyChange = round((($weeklyVisitors - $lastWeekVisitors) / $lastWeekVisitors) * 100, 1);
    } elseif ($weeklyVisitors > 0) {
        $weeklyChange = 100;
    }
    
    echo json_encode([
        'success' => true,
        'data' => [
            'total_visitors' => (int)$totalVisitors,
            'monthly_visitors' => (int)$monthlyVisitors,
            'monthly_change' => $monthlyChange,
            'weekly_visitors' => (int)$weeklyVisitors,
            'weekly_change' => $weeklyChange,
            'rombongan_count' => (int)$rombonganCount
        ]
    ]);
    
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Terjadi kesalahan pada server'
    ]);
}
?>



