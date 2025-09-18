<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Path ke file database SQLite
$dbDir = __DIR__ . '/db';
if (!file_exists($dbDir)) {
    mkdir($dbDir, 0777, true);
}

$db_file = $dbDir . '/batik.db';

try {
    // Koneksi ke SQLite
    $db = new PDO("sqlite:$db_file");
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("❌ Connection failed: " . $e->getMessage());
}
?>
