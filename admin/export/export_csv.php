<?php
/**
 * Export CSV
 * GET /admin/export/export_csv.php?start_date=YYYY-MM-DD&end_date=YYYY-MM-DD
 */

session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: ../login.php');
    exit;
}

require_once __DIR__ . '/../../config/database.php';

try {
    $db = getDB();
    
    // Get date range
    $startDate = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-01');
    $endDate = isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-t');
    
    // Get visitors
    $sql = "SELECT * FROM visitors 
            WHERE tanggal_tamu BETWEEN :start_date AND :end_date
            ORDER BY tanggal_tamu ASC, waktu_tamu ASC";
    
    $stmt = $db->prepare($sql);
    $stmt->execute(['start_date' => $startDate, 'end_date' => $endDate]);
    $visitors = $stmt->fetchAll();
    
    // Set headers for CSV download
    $filename = 'Data_Buku_Tamu_' . $startDate . '_' . $endDate . '.csv';
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Pragma: no-cache');
    header('Expires: 0');
    
    // Create output stream
    $output = fopen('php://output', 'w');
    
    // Add BOM for UTF-8 (Excel compatibility)
    fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
    
    // CSV headers
    $headers = [
        'No',
        'Nama Tamu',
        'Nomor HP',
        'Email',
        'Instansi',
        'Tujuan Tamu',
        'Jumlah Pengikut',
        'Nama Pengikut',
        'Total Orang',
        'Tanggal Tamu',
        'Waktu Tamu',
        'Tanggal Input'
    ];
    fputcsv($output, $headers);
    
    // CSV data
    $no = 1;
    foreach ($visitors as $visitor) {
        $row = [
            $no++,
            $visitor['nama'],
            $visitor['no_hp'],
            $visitor['email'] ?: '',
            $visitor['instansi'],
            $visitor['tujuan_tamu'],
            $visitor['jumlah_pengikut'],
            $visitor['nama_pengikut'] ?: '',
            $visitor['total_orang'],
            date('d/m/Y', strtotime($visitor['tanggal_tamu'])),
            date('H:i', strtotime($visitor['waktu_tamu'])),
            date('d/m/Y H:i', strtotime($visitor['created_at']))
        ];
        fputcsv($output, $row);
    }
    
    fclose($output);
    exit;
    
} catch (PDOException $e) {
    die('Terjadi kesalahan pada server');
}
?>


