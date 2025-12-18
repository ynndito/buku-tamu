<?php
/**
 * Export PDF API (Admin Only)
 * GET /api/export-pdf.php?month=2024-01
 */

session_start();
require_once __DIR__ . '/../config/database.php';

// Check authentication
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    http_response_code(401);
    die('Unauthorized');
}

// Check if dompdf is available
if (!class_exists('Dompdf\Dompdf')) {
    // Try to include dompdf autoloader
    $dompdfPath = __DIR__ . '/../vendor/dompdf/dompdf/autoload.inc.php';
    if (file_exists($dompdfPath)) {
        require_once $dompdfPath;
    } else {
        die('Dompdf library tidak ditemukan. Silakan install melalui Composer: composer require dompdf/dompdf');
    }
}

use Dompdf\Dompdf;
use Dompdf\Options;

try {
    $db = getDB();
    
    // Get month filter (default: current month)
    $monthFilter = isset($_GET['month']) ? trim($_GET['month']) : date('Y-m');
    
    // Get visitors for the month
    $sql = "SELECT nama, telepon, email, asal_instansi, tujuan_kunjungan, 
                   bertemu_dengan, is_rombongan, jumlah_rombongan, nama_perwakilan, 
                   telepon_perwakilan, tanggal_kunjungan, waktu_kunjungan, created_at
            FROM visitors 
            WHERE DATE_FORMAT(tanggal_kunjungan, '%Y-%m') = :month
            ORDER BY tanggal_kunjungan ASC, waktu_kunjungan ASC";
    
    $stmt = $db->prepare($sql);
    $stmt->execute(['month' => $monthFilter]);
    $visitors = $stmt->fetchAll();
    
    // Get month name in Indonesian
    $monthNames = [
        '01' => 'Januari', '02' => 'Februari', '03' => 'Maret',
        '04' => 'April', '05' => 'Mei', '06' => 'Juni',
        '07' => 'Juli', '08' => 'Agustus', '09' => 'September',
        '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
    ];
    $monthParts = explode('-', $monthFilter);
    $monthName = $monthNames[$monthParts[1]] . ' ' . $monthParts[0];
    
    // Generate HTML for PDF
    $html = '
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="UTF-8">
        <style>
            body {
                font-family: Arial, sans-serif;
                font-size: 11px;
                margin: 0;
                padding: 20px;
            }
            .header {
                text-align: center;
                margin-bottom: 30px;
                border-bottom: 3px solid #8B1538;
                padding-bottom: 15px;
            }
            .header h1 {
                color: #8B1538;
                margin: 5px 0;
                font-size: 18px;
            }
            .header h2 {
                color: #333;
                margin: 5px 0;
                font-size: 14px;
                font-weight: normal;
            }
            .info {
                margin-bottom: 20px;
                text-align: center;
            }
            table {
                width: 100%;
                border-collapse: collapse;
                margin-bottom: 30px;
            }
            th {
                background-color: #8B1538;
                color: white;
                padding: 8px;
                text-align: left;
                border: 1px solid #ddd;
                font-size: 10px;
            }
            td {
                padding: 6px;
                border: 1px solid #ddd;
                font-size: 9px;
            }
            tr:nth-child(even) {
                background-color: #f9f9f9;
            }
            .footer {
                margin-top: 40px;
                display: flex;
                justify-content: space-between;
            }
            .signature {
                text-align: center;
                width: 200px;
            }
            .signature-line {
                border-top: 1px solid #333;
                margin-top: 60px;
                padding-top: 5px;
            }
        </style>
    </head>
    <body>
        <div class="header">
            <h1>KOMISI PEMILIHAN UMUM REPUBLIK INDONESIA</h1>
            <h2>LAPORAN DATA PENGUNJUNG</h2>
        </div>
        
        <div class="info">
            <p><strong>Periode: ' . $monthName . '</strong></p>
            <p>Total Pengunjung: ' . count($visitors) . ' orang</p>
        </div>
        
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Telepon</th>
                    <th>Asal</th>
                    <th>Tujuan</th>
                    <th>Tanggal</th>
                    <th>Waktu</th>
                    <th>Rombongan</th>
                </tr>
            </thead>
            <tbody>';
    
    $no = 1;
    foreach ($visitors as $visitor) {
        $html .= '<tr>';
        $html .= '<td>' . $no++ . '</td>';
        $html .= '<td>' . htmlspecialchars($visitor['nama']) . '</td>';
        $html .= '<td>' . htmlspecialchars($visitor['telepon'] ?? '') . '</td>';
        $html .= '<td>' . htmlspecialchars($visitor['asal_instansi'] ?? '') . '</td>';
        $html .= '<td>' . htmlspecialchars(substr($visitor['tujuan_kunjungan'] ?? '', 0, 50)) . '</td>';
        $html .= '<td>' . ($visitor['tanggal_kunjungan'] ? date('d/m/Y', strtotime($visitor['tanggal_kunjungan'])) : '') . '</td>';
        $html .= '<td>' . ($visitor['waktu_kunjungan'] ? date('H:i', strtotime($visitor['waktu_kunjungan'])) : '') . '</td>';
        $html .= '<td>' . ($visitor['is_rombongan'] ? 'Ya (' . ($visitor['jumlah_rombongan'] ?? 0) . ')' : 'Tidak') . '</td>';
        $html .= '</tr>';
    }
    
    $html .= '
            </tbody>
        </table>
        
        <div class="footer">
            <div></div>
            <div class="signature">
                <div class="signature-line">
                    <p>Jakarta, ' . date('d F Y') . '</p>
                    <p>Petugas Administrasi</p>
                    <br><br><br>
                    <p>_________________________</p>
                </div>
            </div>
        </div>
    </body>
    </html>';
    
    // Configure Dompdf
    $options = new Options();
    $options->set('isRemoteEnabled', true);
    $options->set('isHtml5ParserEnabled', true);
    $options->set('defaultFont', 'Arial');
    
    $dompdf = new Dompdf($options);
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'landscape');
    $dompdf->render();
    
    // Output PDF
    $filename = 'laporan-pengunjung-' . $monthFilter . '.pdf';
    $dompdf->stream($filename, ['Attachment' => 1]);
    exit;
    
} catch (PDOException $e) {
    http_response_code(500);
    die('Terjadi kesalahan pada server: ' . $e->getMessage());
} catch (Exception $e) {
    http_response_code(500);
    die('Terjadi kesalahan: ' . $e->getMessage());
}
?>

