<?php
/**
 * Visitors List API (Admin Only)
 * GET /api/visitors-list.php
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
    
    // Get query parameters
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
    $search = isset($_GET['search']) ? trim($_GET['search']) : '';
    $dateFilter = isset($_GET['date']) ? trim($_GET['date']) : '';
    
    // Calculate offset
    $offset = ($page - 1) * $limit;
    
    // Build query
    $whereConditions = [];
    $params = [];
    
    if (!empty($search)) {
        $whereConditions[] = "(nama LIKE :search OR telepon LIKE :search OR asal_instansi LIKE :search OR tujuan_kunjungan LIKE :search)";
        $params['search'] = "%{$search}%";
    }
    
    if (!empty($dateFilter)) {
        $whereConditions[] = "tanggal_kunjungan = :date";
        $params['date'] = $dateFilter;
    }
    
    $whereClause = !empty($whereConditions) ? 'WHERE ' . implode(' AND ', $whereConditions) : '';
    
    // Get total count
    $countSql = "SELECT COUNT(*) as total FROM visitors {$whereClause}";
    $countStmt = $db->prepare($countSql);
    $countStmt->execute($params);
    $total = $countStmt->fetch()['total'];
    
    // Get visitors
    $sql = "SELECT id, nama, telepon, email, asal_instansi, tujuan_kunjungan, 
                   bertemu_dengan, is_rombongan, jumlah_rombongan, nama_perwakilan, 
                   telepon_perwakilan, tanggal_kunjungan, waktu_kunjungan, created_at
            FROM visitors 
            {$whereClause}
            ORDER BY created_at DESC 
            LIMIT :limit OFFSET :offset";
    
    $stmt = $db->prepare($sql);
    foreach ($params as $key => $value) {
        $stmt->bindValue(":{$key}", $value);
    }
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    $visitors = $stmt->fetchAll();
    
    // Format dates
    foreach ($visitors as &$visitor) {
        $visitor['tanggal_kunjungan'] = $visitor['tanggal_kunjungan'] ? date('Y-m-d', strtotime($visitor['tanggal_kunjungan'])) : null;
        $visitor['waktu_kunjungan'] = $visitor['waktu_kunjungan'] ? date('H:i', strtotime($visitor['waktu_kunjungan'])) : null;
        $visitor['created_at'] = date('Y-m-d H:i:s', strtotime($visitor['created_at']));
    }
    
    echo json_encode([
        'success' => true,
        'data' => $visitors,
        'pagination' => [
            'page' => $page,
            'limit' => $limit,
            'total' => $total,
            'total_pages' => ceil($total / $limit)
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



