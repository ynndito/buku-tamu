<?php
/**
 * Form Fields API
 * GET /api/form-fields.php (public for guest form)
 * GET /api/form-fields.php?admin=1 (admin only, includes inactive)
 */

header('Content-Type: application/json');
require_once __DIR__ . '/../config/database.php';

// Check if admin request
$isAdmin = isset($_GET['admin']) && $_GET['admin'] == '1';

if ($isAdmin) {
    session_start();
    if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
        http_response_code(401);
        echo json_encode([
            'success' => false,
            'message' => 'Unauthorized'
        ]);
        exit;
    }
}

try {
    $db = getDB();
    
    // Build query
    if ($isAdmin) {
        // Admin: get all fields
        $stmt = $db->query("SELECT * FROM form_fields ORDER BY created_at ASC");
    } else {
        // Guest: get only active fields
        $stmt = $db->query("SELECT * FROM form_fields WHERE is_active = 1 ORDER BY created_at ASC");
    }
    
    $fields = $stmt->fetchAll();
    
    // Convert boolean values
    foreach ($fields as &$field) {
        $field['is_required'] = (bool)$field['is_required'];
        $field['is_active'] = (bool)$field['is_active'];
    }
    
    echo json_encode([
        'success' => true,
        'data' => $fields
    ]);
    
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Terjadi kesalahan pada server'
    ]);
}
?>



