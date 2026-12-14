<?php
if(!defined('DB_SERVER')){
    require_once(__DIR__."/../initialize.php");
}
class DBConnection{
    private $host = DB_SERVER;
    private $port = DB_PORT;
    private $username = DB_USERNAME;
    private $password = DB_PASSWORD;
    private $database = DB_NAME;
    public $conn;

    public function __construct(){
        if (!isset($this->conn)) {
            mysqli_report(MYSQLI_REPORT_OFF);
            $this->conn = @new mysqli($this->host, $this->username, $this->password, $this->database, (int)$this->port);
            if ($this->conn->connect_error) {
                http_response_code(500);
                die('Database connection failed: ' . htmlspecialchars($this->conn->connect_error, ENT_QUOTES, 'UTF-8'));
            }
            $this->conn->set_charset('utf8mb4');
        }
    }

    public function __destruct(){
        if (isset($this->conn) && $this->conn instanceof mysqli) {
            @$this->conn->close();
        }
    }
}
?>
