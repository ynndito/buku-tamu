<?php
/**
 * Debug API - Test save_visitor.php
 * Akses: http://localhost/Bukutamu/debug_api.php
 */

header('Content-Type: text/html; charset=utf-8');
require_once __DIR__ . '/config/database.php';

echo "<h1>Debug API Save Visitor</h1>";

// Test data
$testData = [
    'nama' => 'TEST NAMA',
    'no_hp' => '081234567890',
    'email' => 'test@example.com',
    'instansi' => 'TEST INSTANSI',
    'tujuan_tamu' => 'TEST TUJUAN',
    'tanggal_tamu' => date('Y-m-d'),
    'jumlah_pengikut' => 2,
    'nama_pengikut' => 'TEST PENGIKUT',
    'total_orang' => 3
];

echo "<h2>Test Data:</h2>";
echo "<pre>";
print_r($testData);
echo "</pre>";

// Test database connection
try {
    $db = getDB();
    echo "<p style='color: green;'>✓ Database connection OK</p>";
    
    // Test insert
    $sql = "INSERT INTO visitors (nama, no_hp, email, instansi, tujuan_tamu, jumlah_pengikut, 
            nama_pengikut, total_orang, tanggal_tamu, waktu_tamu) 
            VALUES (:nama, :no_hp, :email, :instansi, :tujuan_tamu, :jumlah_pengikut, 
            :nama_pengikut, :total_orang, :tanggal_tamu, :waktu_tamu)";
    
    $stmt = $db->prepare($sql);
    $result = $stmt->execute([
        'nama' => $testData['nama'],
        'no_hp' => $testData['no_hp'],
        'email' => $testData['email'],
        'instansi' => $testData['instansi'],
        'tujuan_tamu' => $testData['tujuan_tamu'],
        'jumlah_pengikut' => $testData['jumlah_pengikut'],
        'nama_pengikut' => $testData['nama_pengikut'],
        'total_orang' => $testData['total_orang'],
        'tanggal_tamu' => $testData['tanggal_tamu'],
        'waktu_tamu' => date('H:i:s')
    ]);
    
    if ($result) {
        echo "<p style='color: green;'>✓ Test insert successful! ID: " . $db->lastInsertId() . "</p>";
        
        // Delete test data
        $db->prepare("DELETE FROM visitors WHERE nama = 'TEST NAMA'")->execute();
        echo "<p style='color: blue;'>✓ Test data deleted</p>";
    } else {
        echo "<p style='color: red;'>✗ Test insert failed</p>";
    }
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>✗ Error: " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<p><a href='index.html'>→ Kembali ke Form</a></p>";
?>

