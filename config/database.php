=<?php
declare(strict_types=1);

class Database
{
    private string $host;
    private string $db_name;
    private string $username;
    private string $password;
    private int $port = 3306;
    public ?PDO $conn = null;

    public function __construct()
    {
        $this->host = (string) (getenv('MYSQLHOST') ?: getenv('DB_HOST') ?: ($_ENV['MYSQLHOST'] ?? $_ENV['DB_HOST'] ?? 'localhost'));
        $this->db_name = (string) (getenv('MYSQLDATABASE') ?: getenv('DB_NAME') ?: ($_ENV['MYSQLDATABASE'] ?? $_ENV['DB_NAME'] ?? 'trungtam_tienganh'));
        $this->username = (string) (getenv('MYSQLUSER') ?: getenv('DB_USER') ?: ($_ENV['MYSQLUSER'] ?? $_ENV['DB_USER'] ?? 'root'));
        $this->password = (string) (getenv('MYSQLPASSWORD') ?: getenv('DB_PASS') ?: ($_ENV['MYSQLPASSWORD'] ?? $_ENV['DB_PASS'] ?? ''));

        $port = getenv('MYSQLPORT') ?: getenv('DB_PORT') ?: ($_ENV['MYSQLPORT'] ?? $_ENV['DB_PORT'] ?? '3306');
        $this->port = ctype_digit((string) $port) ? (int) $port : 3306;
    }

    public function getConnection(): PDO
    {
        if ($this->conn instanceof PDO) {
            return $this->conn;
        }

        $dsn = sprintf(
            'mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
            $this->host,
            $this->port,
            $this->db_name
        );

        try {
            $this->conn = new PDO($dsn, $this->username, $this->password, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
            return $this->conn;
        } catch (PDOException $exception) {
            error_log('Database connection failed: ' . $exception->getMessage());
            throw new RuntimeException('Không thể kết nối cơ sở dữ liệu.', 0, $exception);
        }
    }
}