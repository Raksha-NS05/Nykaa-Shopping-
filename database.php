<?php
class Database {
    private $host;
    private $db_name;
    private $username;
    private $password;
    private $port;
    public $conn;

    public function __construct() {
        $database_url = getenv('DATABASE_URL');
        
        if ($database_url) {
            $url = parse_url($database_url);
            $this->host = $url['host'] ?? '';
            $this->db_name = isset($url['path']) ? ltrim($url['path'], '/') : '';
            $this->username = $url['user'] ?? '';
            $this->password = $url['pass'] ?? '';
            $this->port = $url['port'] ?? 5432;
        } else {
            $this->host = getenv('PGHOST');
            $this->db_name = getenv('PGDATABASE');
            $this->username = getenv('PGUSER');
            $this->password = getenv('PGPASSWORD');
            $this->port = getenv('PGPORT') ?: 5432;
        }
    }

    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO(
                "pgsql:host=" . $this->host . 
                ";port=" . $this->port . 
                ";dbname=" . $this->db_name,
                $this->username,
                $this->password
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $exception) {
            echo "Connection error: " . $exception->getMessage();
        }
        return $this->conn;
    }
}
?>
