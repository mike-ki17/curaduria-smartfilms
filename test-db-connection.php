<?php

/**
 * Database Connection Test Script
 * This script tests the MySQL database connection using the provided credentials
 */

// Database configuration
$host = 'smartfilms.cggbegiabxep.us-east-2.rds.amazonaws.com';
$port = '3306';
$database = 'smartfilms_films_test';
$username = 'sf_usr';
$password = 'ZKpBX5dNmTH5C2Ggf2QR';

echo "Testing database connection...\n";
echo "Host: $host\n";
echo "Port: $port\n";
echo "Database: $database\n";
echo "Username: $username\n";
echo "\n";

try {
    // Create PDO connection
    $dsn = "mysql:host=$host;port=$port;dbname=$database;charset=utf8mb4";
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];
    
    $pdo = new PDO($dsn, $username, $password, $options);
    
    echo "✅ Database connection successful!\n";
    
    // Test a simple query
    $stmt = $pdo->query("SELECT VERSION() as version");
    $version = $stmt->fetch();
    echo "MySQL Version: " . $version['version'] . "\n";
    
    // Test if we can see tables
    $stmt = $pdo->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    echo "Tables in database: " . count($tables) . "\n";
    if (!empty($tables)) {
        echo "Available tables:\n";
        foreach ($tables as $table) {
            echo "  - $table\n";
        }
    } else {
        echo "No tables found. You may need to run migrations.\n";
    }
    
} catch (PDOException $e) {
    echo "❌ Database connection failed!\n";
    echo "Error: " . $e->getMessage() . "\n";
    echo "\nTroubleshooting tips:\n";
    echo "1. Check if the database server is running\n";
    echo "2. Verify the credentials are correct\n";
    echo "3. Ensure the database exists\n";
    echo "4. Check firewall settings\n";
    echo "5. Verify network connectivity\n";
}

echo "\nTest completed.\n";
