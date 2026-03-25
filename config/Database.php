<?php
// ============================================================
//  config/Database.php — Connexion PDO Singleton
// ============================================================
class Database
{
    private static ?PDO $instance = null;

    private static string $host     = 'localhost';
    private static string $dbName   = 'scholia';
    private static string $user     = 'root';
    private static string $password = ''; // vide par défaut sur XAMPP

    private function __construct() {}

    public static function getInstance(): PDO
    {
        if (self::$instance === null) {
            try {
                self::$instance = new PDO(
                    'mysql:host=' . self::$host . ';dbname=' . self::$dbName . ';charset=utf8mb4',
                    self::$user,
                    self::$password,
                    [
                        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    ]
                );
            } catch (PDOException $e) {
                die('<p style="color:red;padding:20px;">Erreur de connexion BDD : ' . $e->getMessage() . '</p>');
            }
        }
        return self::$instance;
    }
}
