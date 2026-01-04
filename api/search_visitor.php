<?php
/**
 * Search Visitor API (Admin)
 * GET /api/search_visitor.php?q=keyword
 */

session_start();
header('Content-Type: application/json');
require_once __DIR__ . '/../config/database.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$keyword = isset($_GET['q']) ? trim($_GET['q']) : '';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;

if ($page < 1) $page = 1;
if ($limit < 1) $limit = 10;

$offset = ($page - 1) * $limit;

try {
    $db = getDB();
    
    if (!empty($keyword)) {
        $searchTerm = "%{$keyword}%";
        $countSql = "SELECT COUNT(*) as total FROM visitors 
                     WHERE nama LIKE :search 
                     OR instansi LIKE :search 
                     OR tujuan_tamu LIKE :search 
                     OR no_hp LIKE :search";
        
        $countStmt = $db->prepare($countSql);
        $countStmt->execute(['search' => $searchTerm]);
        $total = $countStmt->fetch()['total'];
        
        $sql = "SELECT * FROM visitors 
                WHERE nama LIKE :search 
                OR instansi LIKE :search 
                OR tujuan_tamu LIKE :search 
                OR no_hp LIKE :search
                ORDER BY created_at DESC 
                LIMIT :limit OFFSET :offset";
        
        $stmt = $db->prepare($sql);
        $stmt->bindValue(':search', $searchTerm);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
    } else {
        $countStmt = $db->query("SELECT COUNT(*) as total FROM visitors");
        $total = $countStmt->fetch()['total'];
        
        $sql = "SELECT * FROM visitors 
                ORDER BY created_at DESC 
                LIMIT :limit OFFSET :offset";
        
        $stmt = $db->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
    }
    
    $visitors = $stmt->fetchAll();
    
    // Format dates
    foreach ($visitors as &$visitor) {
        $visitor['tanggal_tamu'] = $visitor['tanggal_tamu'] ? date('d/m/Y', strtotime($visitor['tanggal_tamu'])) : '';
        $visitor['waktu_tamu'] = $visitor['waktu_tamu'] ? date('H:i', strtotime($visitor['waktu_tamu'])) : '';
    }
    
    echo json_encode([
        'success' => true,
        'data' => $visitors,
        'pagination' => [
            'page' => $page,
            'limit' => $limit,
            'total' => (int)$total,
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


