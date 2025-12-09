<?php
class Database {

    private $host = "localhost";
    private $db_name = "crud_api";
    private $username = "root";
    private $password = "";
    private $conn;

    public function connect() {
        // Connect to DB
        $this->conn = new mysqli(
            $this->host,
            $this->username,
            $this->password,
            $this->db_name
        );

        // Handle connection error
        if ($this->conn->connect_error) {
            return [
                "success" => false,
                "error" => "Database connection failed",
                "details" => $this->conn->connect_error
            ];
        }

        // Set UTF-8 for consistent encoding
        $this->conn->set_charset("utf8mb4");

        return $this->conn;
    }
}
?>
