<?php
/**
 * Create Form Field API (Admin Only)
 * POST /api/form-field-create.php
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

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Method not allowed'
    ]);
    exit;
}

// Get input
$input = json_decode(file_get_contents('php://input'), true);

if (!$input) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Invalid JSON data'
    ]);
    exit;
}

// Validate required fields
$label = isset($input['label']) ? trim($input['label']) : '';
$name = isset($input['name']) ? trim($input['name']) : '';
$type = isset($input['type']) ? trim($input['type']) : 'text';
$isRequired = isset($input['is_required']) ? (int)$input['is_required'] : 0;
$isActive = isset($input['is_active']) ? (int)$input['is_active'] : 1;

if (empty($label) || empty($name)) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Label dan name field wajib diisi'
    ]);
    exit;
}

// Validate type
$allowedTypes = ['text', 'textarea', 'number', 'date', 'time', 'email', 'tel'];
if (!in_array($type, $allowedTypes)) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Type field tidak valid'
    ]);
    exit;
}

// Sanitize name (only alphanumeric and underscore)
$name = preg_replace('/[^a-zA-Z0-9_]/', '', $name);

try {
    $db = getDB();
    
    // Check if name already exists
    $stmt = $db->prepare("SELECT id FROM form_fields WHERE name = ?");
    $stmt->execute([$name]);
    if ($stmt->fetch()) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'Field name sudah digunakan'
        ]);
        exit;
    }
    
    // Insert new field
    $stmt = $db->prepare("INSERT INTO form_fields (label, name, type, is_required, is_active) 
                         VALUES (:label, :name, :type, :is_required, :is_active)");
    $stmt->execute([
        'label' => $label,
        'name' => $name,
        'type' => $type,
        'is_required' => $isRequired,
        'is_active' => $isActive
    ]);
    
    $fieldId = $db->lastInsertId();
    
    echo json_encode([
        'success' => true,
        'message' => 'Field berhasil ditambahkan',
        'field_id' => $fieldId
    ]);
    
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Terjadi kesalahan pada server: ' . $e->getMessage()
    ]);
}
?>



