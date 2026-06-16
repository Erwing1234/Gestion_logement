<?php
// ================================================================
// config/database.php  —  Connexion MySQL (WAMP / XAMPP)
// ================================================================
class Database {
    private static ?PDO $instance = null;

    // ── Modifiez ces valeurs selon votre config WAMP ─────────────
    private static string $host     = 'localhost';
    private static string $dbname   = 'cite_universite';
    private static string $user     = 'root';
    private static string $password = '';   // vide par défaut sur WAMP
    // ─────────────────────────────────────────────────────────────

    public static function getInstance(): PDO {
        if (self::$instance === null) {
            $dsn = "mysql:host=".self::$host
                 . ";dbname=".self::$dbname
                 . ";charset=utf8mb4";
            self::$instance = new PDO($dsn, self::$user, self::$password, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        }
        return self::$instance;
    }
}
