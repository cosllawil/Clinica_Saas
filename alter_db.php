<?php
require_once __DIR__ . '/app/Core/Database.php';

$_ENV['DB_HOST'] = '127.0.0.1';
$_ENV['DB_DATABASE'] = 'clinisaas';
$_ENV['DB_USERNAME'] = 'root';
$_ENV['DB_PASSWORD'] = 'Y]8sL]QBH!@lujbw';

try {
    $db = Database::connection();
    
    // Add columns if they don't exist
    $db->exec("ALTER TABLE usuarios ADD COLUMN dni VARCHAR(20) DEFAULT NULL");
    $db->exec("ALTER TABLE usuarios ADD COLUMN foto VARCHAR(255) DEFAULT NULL");
    
    echo "Columns added successfully.\n";
} catch (PDOException $e) {
    if (strpos($e->getMessage(), 'Duplicate column name') !== false) {
        echo "Columns already exist.\n";
    } else {
        echo "Error: " . $e->getMessage() . "\n";
    }
}
