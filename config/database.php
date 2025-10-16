<?php
class Database {
    private $host = "localhost";
    private $db_name = "ecom";
    private $username = "root";
    private $password = "";
    public $conn;

    // Get MySQLi connection
    public function getConnection() {
        $this->conn = new mysqli($this->host, $this->username, $this->password, $this->db_name);

        // Check connection
        if ($this->conn->connect_error) {
            die("Connection failed: " . $this->conn->connect_error);
        }

        // Set charset to UTF-8
        $this->conn->set_charset("utf8");

        return $this->conn;
    }
}
?>
