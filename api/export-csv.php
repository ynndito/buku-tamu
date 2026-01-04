<?php
/**
 * Export CSV API (Admin Only)
 * GET /api/export-csv.php
 */

session_start();
require_once __DIR__ . '/../config/database.php';

// Check authentication
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    http_response_code(401);
    die('Unauthorized');
}

try {
    $db = getDB();
    
    // Get query parameters
    $dateFilter = isset($_GET['date']) ? trim($_GET['date']) : '';
    $monthFilter = isset($_GET['month']) ? trim($_GET['month']) : '';
    
    // Build query
    $whereConditions = [];
    $params = [];
    
    if (!empty($dateFilter)) {
        $whereConditions[] = "tanggal_kunjungan = :date";
        $params['date'] = $dateFilter;
    } elseif (!empty($monthFilter)) {
        $whereConditions[] = "DATE_FORMAT(tanggal_kunjungan, '%Y-%m') = :month";
        $params['month'] = $monthFilter;
    }
    
    $whereClause = !empty($whereConditions) ? 'WHERE ' . implode(' AND ', $whereConditions) : '';
    
    // Get visitors
    $sql = "SELECT nama, telepon, email, asal_instansi, tujuan_kunjungan, 
                   bertemu_dengan, is_rombongan, jumlah_rombongan, nama_perwakilan, 
                   telepon_perwakilan, tanggal_kunjungan, waktu_kunjungan, created_at
            FROM visitors 
            {$whereClause}
            ORDER BY created_at DESC";
    
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    $visitors = $stmt->fetchAll();
    
    // Set headers for CSV download
    $filename = 'data-pengunjung-' . date('Y-m-d') . '.csv';
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Pragma: no-cache');
    header('Expires: 0');
    
    // Create output stream
    $output = fopen('php://output', 'w');
    
    // Add BOM for UTF-8
    fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
    
    // CSV headers
    $headers = [
        'No',
        'Nama',
        'Telepon',
        'Email',
        'Asal Institusi',
        'Tujuan Kunjungan',
        'Bertemu Dengan',
        'Rombongan',
        'Jumlah Rombongan',
        'Nama Pemimpin Rombongan',
        'Telepon Pemimpin',
        'Tanggal Kunjungan',
        'Waktu Kunjungan',
        'Tanggal Input'
    ];
    fputcsv($output, $headers);
    
    // CSV data
    $no = 1;
    foreach ($visitors as $visitor) {
        $row = [
            $no++,
            $visitor['nama'],
            $visitor['telepon'] ?? '',
            $visitor['email'] ?? '',
            $visitor['asal_instansi'] ?? '',
            $visitor['tujuan_kunjungan'] ?? '',
            $visitor['bertemu_dengan'] ?? '',
            $visitor['is_rombongan'] ? 'Ya' : 'Tidak',
            $visitor['jumlah_rombongan'] ?? 0,
            $visitor['nama_perwakilan'] ?? '',
            $visitor['telepon_perwakilan'] ?? '',
            $visitor['tanggal_kunjungan'] ?? '',
            $visitor['waktu_kunjungan'] ?? '',
            date('Y-m-d H:i:s', strtotime($visitor['created_at']))
        ];
        fputcsv($output, $row);
    }
    
    fclose($output);
    exit;
    
} catch (PDOException $e) {
    http_response_code(500);
    die('Terjadi kesalahan pada server');
}
?>



