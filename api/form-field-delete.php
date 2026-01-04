<?php
/**
 * Delete/Update Form Field API (Admin Only)
 * DELETE /api/form-field-delete.php (delete)
 * PUT /api/form-field-delete.php (toggle active/inactive)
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

$method = $_SERVER['REQUEST_METHOD'];

try {
    $db = getDB();
    
    if ($method === 'DELETE') {
        // Delete field
        $input = json_decode(file_get_contents('php://input'), true);
        $fieldId = isset($input['id']) ? (int)$input['id'] : 0;
        
        if ($fieldId <= 0) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'Field ID tidak valid'
            ]);
            exit;
        }
        
        // Check if field exists
        $stmt = $db->prepare("SELECT id FROM form_fields WHERE id = ?");
        $stmt->execute([$fieldId]);
        if (!$stmt->fetch()) {
            http_response_code(404);
            echo json_encode([
                'success' => false,
                'message' => 'Field tidak ditemukan'
            ]);
            exit;
        }
        
        // Delete field (cascade will delete visitor_custom_fields)
        $stmt = $db->prepare("DELETE FROM form_fields WHERE id = ?");
        $stmt->execute([$fieldId]);
        
        echo json_encode([
            'success' => true,
            'message' => 'Field berhasil dihapus'
        ]);
        
    } elseif ($method === 'PUT') {
        // Toggle active/inactive
        $input = json_decode(file_get_contents('php://input'), true);
        $fieldId = isset($input['id']) ? (int)$input['id'] : 0;
        $isActive = isset($input['is_active']) ? (int)$input['is_active'] : 0;
        
        if ($fieldId <= 0) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'Field ID tidak valid'
            ]);
            exit;
        }
        
        // Update field status
        $stmt = $db->prepare("UPDATE form_fields SET is_active = ? WHERE id = ?");
        $stmt->execute([$isActive, $fieldId]);
        
        echo json_encode([
            'success' => true,
            'message' => 'Status field berhasil diupdate'
        ]);
        
    } else {
        http_response_code(405);
        echo json_encode([
            'success' => false,
            'message' => 'Method not allowed'
        ]);
    }
    
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Terjadi kesalahan pada server'
    ]);
}
?>



