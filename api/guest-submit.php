<?php
/**
 * Guest Form Submit API
 * POST /api/guest-submit.php
 */

header('Content-Type: application/json');
require_once __DIR__ . '/../config/database.php';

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

try {
    $db = getDB();
    
    // Get active form fields
    $stmt = $db->query("SELECT * FROM form_fields WHERE is_active = 1 ORDER BY id");
    $formFields = $stmt->fetchAll();
    
    // Validate required fields
    $errors = [];
    foreach ($formFields as $field) {
        if ($field['is_required'] == 1) {
            $fieldName = $field['name'];
            if (!isset($input[$fieldName]) || trim($input[$fieldName]) === '') {
                $errors[] = "Field '{$field['label']}' wajib diisi";
            }
        }
    }
    
    if (!empty($errors)) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'Validasi gagal',
            'errors' => $errors
        ]);
        exit;
    }
    
    // Start transaction
    $db->beginTransaction();
    
    // Prepare visitor data
    $visitorData = [
        'nama' => isset($input['nama']) ? trim($input['nama']) : null,
        'telepon' => isset($input['telepon']) ? trim($input['telepon']) : null,
        'email' => isset($input['email']) ? trim($input['email']) : null,
        'asal_instansi' => isset($input['asal_instansi']) ? trim($input['asal_instansi']) : null,
        'tujuan_kunjungan' => isset($input['tujuan_kunjungan']) ? trim($input['tujuan_kunjungan']) : null,
        'bertemu_dengan' => isset($input['bertemu_dengan']) ? trim($input['bertemu_dengan']) : null,
        'is_rombongan' => isset($input['is_rombongan']) ? (int)$input['is_rombongan'] : 0,
        'jumlah_rombongan' => isset($input['jumlah_rombongan']) ? (int)$input['jumlah_rombongan'] : 0,
        'nama_perwakilan' => isset($input['nama_perwakilan']) ? trim($input['nama_perwakilan']) : null,
        'telepon_perwakilan' => isset($input['telepon_perwakilan']) ? trim($input['telepon_perwakilan']) : null,
        'tanggal_kunjungan' => isset($input['tanggal_kunjungan']) ? $input['tanggal_kunjungan'] : null,
        'waktu_kunjungan' => isset($input['waktu_kunjungan']) ? $input['waktu_kunjungan'] : null,
    ];
    
    // Insert visitor
    $sql = "INSERT INTO visitors (nama, telepon, email, asal_instansi, tujuan_kunjungan, bertemu_dengan, 
            is_rombongan, jumlah_rombongan, nama_perwakilan, telepon_perwakilan, tanggal_kunjungan, waktu_kunjungan) 
            VALUES (:nama, :telepon, :email, :asal_instansi, :tujuan_kunjungan, :bertemu_dengan, 
            :is_rombongan, :jumlah_rombongan, :nama_perwakilan, :telepon_perwakilan, :tanggal_kunjungan, :waktu_kunjungan)";
    
    $stmt = $db->prepare($sql);
    $stmt->execute($visitorData);
    $visitorId = $db->lastInsertId();
    
    // Insert custom fields
    foreach ($formFields as $field) {
        $fieldName = $field['name'];
        // Skip standard fields (already in visitors table)
        $standardFields = ['nama', 'telepon', 'email', 'asal_instansi', 'tujuan_kunjungan', 
                          'bertemu_dengan', 'is_rombongan', 'jumlah_rombongan', 'nama_perwakilan', 
                          'telepon_perwakilan', 'tanggal_kunjungan', 'waktu_kunjungan'];
        
        if (!in_array($fieldName, $standardFields) && isset($input[$fieldName])) {
            $value = trim($input[$fieldName]);
            if ($value !== '') {
                $stmt = $db->prepare("INSERT INTO visitor_custom_fields (visitor_id, field_id, value) 
                                     VALUES (:visitor_id, :field_id, :value)
                                     ON DUPLICATE KEY UPDATE value = :value");
                $stmt->execute([
                    'visitor_id' => $visitorId,
                    'field_id' => $field['id'],
                    'value' => $value
                ]);
            }
        }
    }
    
    // Commit transaction
    $db->commit();
    
    echo json_encode([
        'success' => true,
        'message' => 'Data berhasil disimpan. Terima kasih telah mengunjungi KPU.',
        'visitor_id' => $visitorId
    ]);
    
} catch (PDOException $e) {
    if ($db->inTransaction()) {
        $db->rollBack();
    }
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Terjadi kesalahan pada server: ' . $e->getMessage()
    ]);
} catch (Exception $e) {
    if ($db->inTransaction()) {
        $db->rollBack();
    }
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Terjadi kesalahan: ' . $e->getMessage()
    ]);
}
?>



