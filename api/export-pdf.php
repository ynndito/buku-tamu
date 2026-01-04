<?php
/**
 * Export PDF API (Admin Only)
 * GET /api/export-pdf.php?month=2024-01
 */

session_start();

ini_set('display_errors', 1);
error_reporting(E_ALL);
ini_set('memory_limit', '512M');

require_once __DIR__ . '/../vendor/autoload.php'; // ✅ WAJIB
require_once __DIR__ . '/../config/database.php';

use Dompdf\Dompdf;
use Dompdf\Options;

// Check authentication
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    http_response_code(401);
    exit('Unauthorized');
}

try {
    $db = getDB();

    $monthFilter = isset($_GET['month']) ? trim($_GET['month']) : date('Y-m');

    $sql = "SELECT nama, telepon, asal_instansi, tujuan_kunjungan,
                   is_rombongan, jumlah_rombongan,
                   tanggal_kunjungan, waktu_kunjungan
            FROM visitors
            WHERE DATE_FORMAT(tanggal_kunjungan, '%Y-%m') = :month
            ORDER BY tanggal_kunjungan ASC, waktu_kunjungan ASC";

    $stmt = $db->prepare($sql);
    $stmt->execute(['month' => $monthFilter]);
    $visitors = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $bulan = [
        '01'=>'Januari','02'=>'Februari','03'=>'Maret','04'=>'April',
        '05'=>'Mei','06'=>'Juni','07'=>'Juli','08'=>'Agustus',
        '09'=>'September','10'=>'Oktober','11'=>'November','12'=>'Desember'
    ];
    [$tahun, $bln] = explode('-', $monthFilter);
    $periode = $bulan[$bln] . ' ' . $tahun;

    ob_start();
    ?>
    <html>
    <head>
        <style>
            body { font-family: Arial; font-size: 10px; }
            h1 { color:#8B1538; text-align:center; }
            table { width:100%; border-collapse:collapse; }
            th { background:#8B1538; color:#fff; padding:6px; }
            td { border:1px solid #ccc; padding:5px; }
        </style>
    </head>
    <body>
        <h1>LAPORAN BUKU TAMU KPU</h1>
        <p style="text-align:center;">Periode: <b><?= $periode ?></b></p>

        <table>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Telepon</th>
                <th>Asal</th>
                <th>Tujuan</th>
                <th>Tanggal</th>
                <th>Waktu</th>
            </tr>
            <?php foreach ($visitors as $i => $v): ?>
            <tr>
                <td><?= $i+1 ?></td>
                <td><?= strtoupper($v['nama']) ?></td>
                <td><?= $v['telepon'] ?></td>
                <td><?= strtoupper($v['asal_instansi']) ?></td>
                <td><?= strtoupper($v['tujuan_kunjungan']) ?></td>
                <td><?= date('d/m/Y', strtotime($v['tanggal_kunjungan'])) ?></td>
                <td><?= date('H:i', strtotime($v['waktu_kunjungan'])) ?></td>
            </tr>
            <?php endforeach ?>
        </table>
    </body>
    </html>
    <?php

    $html = ob_get_clean();

    $options = new Options();
    $options->set('isRemoteEnabled', true);

    $dompdf = new Dompdf($options);
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'landscape');
    $dompdf->render();

    $dompdf->stream("laporan-bukutamu-$monthFilter.pdf", [
        "Attachment" => false // ✅ langsung tampil, siap print
    ]);

} catch (Throwable $e) {
    http_response_code(500);
    echo "ERROR: " . $e->getMessage();
}
