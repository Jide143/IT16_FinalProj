<?php
// Database Connection Test for InfinityFree
// Upload this to your htdocs and visit: yourdomain.com/test_db.php

$host = 'sql104.infinityfree.com';
$port = '3306';
$database = 'if0_40724202_kostal_beach';
$username = 'if0_40724202';
$password = 'A6nLtJBGtGPc04D';

echo "<h1>Database Connection Test</h1>";
echo "<hr>";

try {
    $dsn = "mysql:host=$host;port=$port;dbname=$database;charset=utf8mb4";
    $pdo = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
    
    echo "<p style='color: green; font-size: 20px;'>✅ <strong>Connected successfully!</strong></p>";
    echo "<p><strong>Server Info:</strong> " . $pdo->getAttribute(PDO::ATTR_SERVER_VERSION) . "</p>";
    
    // Check tables
    $stmt = $pdo->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    if (count($tables) > 0) {
        echo "<h3>Tables found (" . count($tables) . "):</h3>";
        echo "<ul>";
        foreach ($tables as $table) {
            echo "<li>$table</li>";
        }
        echo "</ul>";
    } else {
        echo "<p style='color: orange;'>⚠️ <strong>Database is empty!</strong> You need to import your database_backup.sql file.</p>";
        echo "<p>Go to phpMyAdmin → Import → Choose database_backup.sql → Click Go</p>";
    }
    
} catch (PDOException $e) {
    echo "<p style='color: red; font-size: 20px;'>❌ <strong>Connection failed!</strong></p>";
    echo "<p><strong>Error:</strong> " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<p><small>Delete this file after testing for security!</small></p>";
?>
