<?php
declare(strict_types=1);

class Database
{
    private string $host;
    private string $dbName;
    private string $username;
    private string $password;
    private string $charset = 'utf8mb4';
    private ?PDO $conn = null;

    public function __construct()
    {
        // Valores por defecto para XAMPP; se pueden sobrescribir con variables de entorno
        // (DB_HOST, DB_NAME, DB_USER, DB_PASS) sin dejar credenciales reales en el código.
        $this->host     = self::env('DB_HOST', 'localhost');
        $this->dbName   = self::env('DB_NAME', 'bd_abarrotes');
        $this->username = self::env('DB_USER', 'root');
        $this->password = self::env('DB_PASS', '');
    }

    private static function env(string $clave, string $porDefecto): string
    {
        $valor = getenv($clave);
        return ($valor !== false && $valor !== '') ? $valor : $porDefecto;
    }

    public function getConnection(): PDO
    {
        if ($this->conn !== null) {
            return $this->conn;
        }

        $dsn = "mysql:host={$this->host};dbname={$this->dbName};charset={$this->charset}";
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        $this->conn = new PDO($dsn, $this->username, $this->password, $options);
        return $this->conn;
    }
}
