<?php
/**
 * Update Visitor API (Admin)
 * PUT /api/update_visitor.php
 */

session_start();
header('Content-Type: application/json');
require_once __DIR__ . '/../config/database.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'PUT') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);

if (!$input || !isset($input['id'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'ID visitor diperlukan']);
    exit;
}

$id = (int)$input['id'];

// Validate and sanitize input
$errors = [];

// Nama (wajib, KAPITAL)
$nama = isset($input['nama']) ? trim(strtoupper($input['nama'])) : '';
if (empty($nama)) {
    $errors['nama'] = 'Nama lengkap wajib diisi';
}

// Nomor HP (wajib, 10-13 digit)
$no_hp = isset($input['no_hp']) ? preg_replace('/[^0-9]/', '', $input['no_hp']) : '';
if (empty($no_hp)) {
    $errors['no_hp'] = 'Nomor HP wajib diisi';
} elseif (!preg_match('/^[0-9]{10,13}$/', $no_hp)) {
    $errors['no_hp'] = 'Nomor HP harus 10-13 digit angka';
}

// Email (opsional)
$email = isset($input['email']) ? trim($input['email']) : null;
if ($email && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'Format email tidak valid';
}

// Instansi (wajib, KAPITAL)
$instansi = isset($input['instansi']) ? trim(strtoupper($input['instansi'])) : '';
if (empty($instansi)) {
    $errors['instansi'] = 'Asal/Instansi wajib diisi';
}

// Tujuan Tamu (wajib, KAPITAL)
$tujuan_tamu = isset($input['tujuan_tamu']) ? trim(strtoupper($input['tujuan_tamu'])) : '';
if (empty($tujuan_tamu)) {
    $errors['tujuan_tamu'] = 'Tujuan tamu wajib diisi';
}

// Tanggal Tamu (wajib)
$tanggal_tamu = isset($input['tanggal_tamu']) ? trim($input['tanggal_tamu']) : '';
if (empty($tanggal_tamu)) {
    $errors['tanggal_tamu'] = 'Tanggal tamu wajib diisi';
}

// Waktu Tamu
$waktu_tamu = isset($input['waktu_tamu']) ? trim($input['waktu_tamu']) : date('H:i:s');

// Jumlah Pengikut
$jumlah_pengikut = isset($input['jumlah_pengikut']) ? (int)$input['jumlah_pengikut'] : 0;
if ($jumlah_pengikut < 0) {
    $jumlah_pengikut = 0;
}

// Nama Pengikut (opsional, KAPITAL)
$nama_pengikut = isset($input['nama_pengikut']) && !empty($input['nama_pengikut']) 
    ? trim(strtoupper($input['nama_pengikut'])) : null;

// Total Orang
$total_orang = 1 + $jumlah_pengikut;

if (!empty($errors)) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Validasi gagal',
        'errors' => $errors
    ]);
    exit;
}

try {
    $db = getDB();
    
    // Check if visitor exists
    $checkStmt = $db->prepare("SELECT id FROM visitors WHERE id = ?");
    $checkStmt->execute([$id]);
    if (!$checkStmt->fetch()) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Data tamu tidak ditemukan']);
        exit;
    }
    
    $sql = "UPDATE visitors SET 
            nama = :nama, 
            no_hp = :no_hp, 
            email = :email, 
            instansi = :instansi, 
            tujuan_tamu = :tujuan_tamu, 
            jumlah_pengikut = :jumlah_pengikut, 
            nama_pengikut = :nama_pengikut, 
            total_orang = :total_orang, 
            tanggal_tamu = :tanggal_tamu, 
            waktu_tamu = :waktu_tamu
            WHERE id = :id";
    
    $stmt = $db->prepare($sql);
    $stmt->execute([
        'id' => $id,
        'nama' => $nama,
        'no_hp' => $no_hp,
        'email' => $email,
        'instansi' => $instansi,
        'tujuan_tamu' => $tujuan_tamu,
        'jumlah_pengikut' => $jumlah_pengikut,
        'nama_pengikut' => $nama_pengikut,
        'total_orang' => $total_orang,
        'tanggal_tamu' => $tanggal_tamu,
        'waktu_tamu' => $waktu_tamu
    ]);
    
    echo json_encode([
        'success' => true,
        'message' => 'Data tamu berhasil diperbarui'
    ]);
    
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Terjadi kesalahan pada server'
    ]);
}
?>


