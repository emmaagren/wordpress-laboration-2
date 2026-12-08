<?php

require_once("includes/config.php");

// Ansluter till databasen.
$db = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME, DB_PORT);

// Kontrollerar databasanslutningen.
if ($db->connect_error) {
    die("Anslutningen misslyckades.");
}

$db->set_charset("utf8mb4");

// Skapar tabellen bucketlist.
$sql = "CREATE TABLE IF NOT EXISTS bucketlist (
    id INT AUTO_INCREMENT PRIMARY KEY, 
    name VARCHAR(100) NOT NULL,
    description TEXT NOT NULL, 
    priority INT NOT NULL, 
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
)";

// Kör SQL-frågan.
if ($db->query($sql)) {
    echo "Tabellen bucketlist har skapats!";
} else {
    echo "Ett fel uppstod när tabellen skulle skapas.";
}

// Stänger databasanslutningen.
$db->close();