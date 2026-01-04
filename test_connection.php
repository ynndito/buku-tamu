<?php
/**
 * Test Database Connection
 * Akses: http://localhost/Bukutamu/test_connection.php
 */

require_once __DIR__ . '/config/database.php';

echo "<h1>Test Database Connection</h1>";

try {
    $db = getDB();
    echo "<p style='color: green;'>✓ Database connection successful!</p>";
    
    // Test query
    $stmt = $db->query("SELECT COUNT(*) as total FROM visitors");
    $total = $stmt->fetch()['total'];
    echo "<p>Total visitors in database: <strong>$total</strong></p>";
    
    // Check admins table
    $stmt = $db->query("SELECT COUNT(*) as total FROM admins");
    $adminTotal = $stmt->fetch()['total'];
    echo "<p>Total admins: <strong>$adminTotal</strong></p>";
    
    echo "<hr>";
    echo "<h2>Database Info:</h2>";
    echo "<ul>";
    echo "<li>Host: " . DB_HOST . "</li>";
    echo "<li>Database: " . DB_NAME . "</li>";
    echo "<li>User: " . DB_USER . "</li>";
    echo "</ul>";
    
    echo "<hr>";
    echo "<p><a href='index.html'>→ Go to Guest Form</a> | <a href='admin/login.php'>→ Go to Admin Login</a></p>";
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>✗ Database connection failed!</p>";
    echo "<p>Error: " . $e->getMessage() . "</p>";
    echo "<p>Please check:</p>";
    echo "<ul>";
    echo "<li>MySQL is running</li>";
    echo "<li>Database 'buku_tamu' exists</li>";
    echo "<li>Config in config/database.php is correct</li>";
    echo "</ul>";
}
?>

