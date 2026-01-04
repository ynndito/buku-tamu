<?php
/**
 * Export PDF Buku Tamu - Print Ready
 */

ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    exit('Unauthorized');
}

require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/../../config/database.php';

use Dompdf\Dompdf;
use Dompdf\Options;

/* =========================
   HELPER
========================= */
function limitText($text, $limit = 40) {
    if (empty($text)) return '-';
    $text = strtoupper($text);
    return mb_strlen($text) > $limit
        ? mb_substr($text, 0, $limit) . '…'
        : $text;
}

try {

    $db = getDB();

    $startDate = $_GET['start_date'] ?? date('Y-m-01');
    $endDate   = $_GET['end_date'] ?? date('Y-m-t');

    $stmt = $db->prepare("
        SELECT *
        FROM visitors
        WHERE tanggal_tamu BETWEEN :start AND :end
        ORDER BY tanggal_tamu ASC, waktu_tamu ASC
    ");
    $stmt->execute([
        'start' => $startDate,
        'end'   => $endDate
    ]);

    $visitors = $stmt->fetchAll();

    /* =========================
       HTML PDF
    ========================= */
    $html = '
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>
@page {
    size: A4 portrait;
    margin: 1.5cm;
}

body {
    font-family: Arial, Helvetica, sans-serif;
    font-size: 9pt;
}

.header {
    text-align: center;
    border-bottom: 3px solid #8B1538;
    margin-bottom: 14px;
    padding-bottom: 8px;
}

.header h1 {
    margin: 0;
    font-size: 16pt;
    color: #8B1538;
}

.header h2 {
    margin: 4px 0 0;
    font-size: 11pt;
}

.info {
    text-align: center;
    font-size: 9pt;
    margin-bottom: 10px;
}

table {
    width: 100%;
    border-collapse: collapse;
    table-layout: fixed;
}

th, td {
    word-wrap: break-word;
    word-break: break-word;
    white-space: normal;
}

thead th {
    background: #8B1538;
    color: #fff;
    font-size: 8.5pt;
    padding: 5px;
    border: 1px solid #6B0F2D;
}

tbody td {
    border: 1px solid #ccc;
    padding: 4px;
    font-size: 8.5pt;
}

tbody tr:nth-child(even) {
    background: #f5f5f5;
}

.text-center { text-align: center; }

.summary {
    margin-top: 10px;
    padding: 8px;
    background: #f1f1f1;
    border-left: 4px solid #8B1538;
}

.footer {
    margin-top: 30px;
}

.signature {
    width: 220px;
    float: right;
    text-align: center;
}
</style>
</head>

<body>

<div class="header">
    <h1>BUKU TAMU DIGITAL</h1>
    <h2>KOMISI PEMILIHAN UMUM KOTA PROBOLINGGO</h2>
</div>

<div class="info">
    <p><strong>Periode:</strong> '.date('d F Y', strtotime($startDate)).' s/d '.date('d F Y', strtotime($endDate)).'</p>
    <p><strong>Tanggal Cetak:</strong> '.date('d F Y H:i').' WIB</p>
    <p><strong>Total Tamu:</strong> '.count($visitors).' Orang</p>
</div>

<table>
<thead>
<tr>
    <th style="width:4%">No</th>
    <th style="width:14%">Nama</th>
    <th style="width:11%">No. HP</th>
    <th style="width:13%">Instansi</th>
    <th style="width:24%">Tujuan</th>
    <th style="width:6%">Pngk</th>
    <th style="width:6%">Total</th>
    <th style="width:11%">Tanggal</th>
    <th style="width:11%">Waktu</th>
</tr>
</thead>
<tbody>';

    $no = 1;
    $totalOrang = 0;

    foreach ($visitors as $v) {
        $totalOrang += $v['total_orang'];

        $html .= '
<tr>
    <td class="text-center">'.$no++.'</td>
    <td>'.limitText($v['nama'], 28).'</td>
    <td class="text-center">'.limitText($v['no_hp'], 15).'</td>
    <td>'.limitText($v['instansi'], 24).'</td>
    <td>'.limitText($v['tujuan_tamu'], 45).'</td>
    <td class="text-center">'.($v['jumlah_pengikut'] ?: '-').'</td>
    <td class="text-center">'.$v['total_orang'].'</td>
    <td class="text-center">'.date('d/m/Y', strtotime($v['tanggal_tamu'])).'</td>
    <td class="text-center">'.date('H:i', strtotime($v['waktu_tamu'])).'</td>
</tr>';
    }

    $html .= '
</tbody>
</table>

<div class="summary">
    <strong>Ringkasan:</strong><br>
    Total Data Tamu: '.count($visitors).' Orang<br>
    Total Orang (Termasuk Pengikut): '.$totalOrang.' Orang
</div>

<div class="footer">
    <div class="signature">
        Probolinggo, '.date('d F Y').'<br>
        Petugas Administrasi<br><br><br>
        _________________________<br>
        (Nama & Tanda Tangan)
    </div>
</div>

</body>
</html>';

    /* =========================
       DOMPDF
    ========================= */
    $options = new Options();
    $options->set('isRemoteEnabled', true);
    $options->set('isHtml5ParserEnabled', true);
    $options->set('defaultFont', 'Arial');

    $dompdf = new Dompdf($options);
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();
    $dompdf->stream(
        'Laporan_Buku_Tamu_'.$startDate.'_'.$endDate.'.pdf',
        ['Attachment' => 0]
    );
    exit;

} catch (Exception $e) {
    die('Error: '.$e->getMessage());
}
