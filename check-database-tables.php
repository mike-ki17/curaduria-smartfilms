<?php

/**
 * Database Tables Check Script
 * This script checks what tables exist in the MySQL database
 */

// Database configuration
$host = 'smartfilms.cggbegiabxep.us-east-2.rds.amazonaws.com';
$port = '3306';
$database = 'smartfilms_films_test';
$username = 'sf_usr';
$password = 'ZKpBX5dNmTH5C2Ggf2QR';

echo "Checking database tables...\n";
echo "Host: $host\n";
echo "Database: $database\n";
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
    
    echo "✅ Database connection successful!\n\n";
    
    // Check existing tables
    $stmt = $pdo->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    echo "📋 Existing tables (" . count($tables) . "):\n";
    foreach ($tables as $table) {
        echo "  ✓ $table\n";
    }
    
    echo "\n";
    
    // Check for specific Laravel tables
    $requiredTables = [
        'users',
        'sessions', 
        'migrations',
        'cache',
        'jobs',
        'categories',
        'subcategories',
        'cortos',
        'evaluations',
        'permissions',
        'roles',
        'model_has_permissions',
        'model_has_roles',
        'role_has_permissions',
        'personal_access_tokens'
    ];
    
    echo "🔍 Checking required Laravel tables:\n";
    foreach ($requiredTables as $table) {
        if (in_array($table, $tables)) {
            echo "  ✅ $table - EXISTS\n";
        } else {
            echo "  ❌ $table - MISSING\n";
        }
    }
    
    // Check sessions table specifically
    if (in_array('sessions', $tables)) {
        echo "\n📊 Sessions table structure:\n";
        $stmt = $pdo->query("DESCRIBE sessions");
        $columns = $stmt->fetchAll();
        foreach ($columns as $column) {
            echo "  - {$column['Field']} ({$column['Type']})\n";
        }
    }
    
} catch (PDOException $e) {
    echo "❌ Database connection failed!\n";
    echo "Error: " . $e->getMessage() . "\n";
}

echo "\nCheck completed.\n";
