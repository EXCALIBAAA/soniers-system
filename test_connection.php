<?php
// Simple database connection test for XAMPP
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'soniers_fitness_gym';

try {
    // Create connection
    $pdo = new PDO("mysql:host=$host;dbname=$database", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "✅ Database connection successful!<br>";
    echo "Database: $database<br>";
    echo "Host: $host<br><br>";
    
    // Test if tables exist
    $stmt = $pdo->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    if (count($tables) > 0) {
        echo "📋 Tables found: " . count($tables) . "<br>";
        foreach ($tables as $table) {
            echo "- " . $table . "<br>";
        }
    } else {
        echo "⚠️ No tables found. Database exists but is empty.";
    }
    
} catch(PDOException $e) {
    if (strpos($e->getMessage(), 'Unknown database') !== false) {
        echo "❌ Database '$database' does not exist yet.<br>";
        echo "Please create it in phpMyAdmin first.";
    } else {
        echo "❌ Connection failed: " . $e->getMessage();
    }
}
?>