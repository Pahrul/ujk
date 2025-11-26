<?php
const DB_HOST = "localhost";     // DB server IP Address
const DB_NAME = "sekolah_ujk";   // Database / Schema name
const DB_USER = "ppkpipos1";     // Database user
const DB_PASS = "ppkpipos1";     // Database password

function db(): PDO
{
    static $pdo;

    if (!$pdo) {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=UTF8";
            $pdo = new PDO($dsn, DB_USER, DB_PASS);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            // Tampilkan pesan aman atau log ke file
            die("Database connection failed: " . $e->getMessage());
        }
    }

    return $pdo;
}
