<?php
class Patient {

    private $conn;
    private $table = "patients";

    public function __construct($db) {
        $this->conn = $db;
    }

    // GET ALL PATIENTS
    public function getAll() {
        $query = "SELECT * FROM $this->table ORDER BY patient_id DESC";
        $result = $this->conn->query($query);

        if (!$result) {
            return ["success" => false, "error" => $this->conn->error];
        }

        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }

        return ["success" => true, "data" => $data];
    }

    // GET SINGLE PATIENT
    public function getSingle($id) {
        $stmt = $this->conn->prepare("SELECT * FROM $this->table WHERE patient_id=? LIMIT 1");

        if (!$stmt) {
            return ["success" => false, "error" => $this->conn->error];
        }

        $stmt->bind_param("i", $id);
        $stmt->execute();
        $data = $stmt->get_result()->fetch_assoc();

        if (!$data) {
            return ["success" => false, "error" => "Patient not found"];
        }

        return ["success" => true, "data" => $data];
    }

    // CREATE PATIENT
    public function create($name, $age, $phone) {
        $stmt = $this->conn->prepare("INSERT INTO $this->table (name, age, phone) VALUES (?, ?, ?)");

        if (!$stmt) {
            return ["success" => false, "error" => $this->conn->error];
        }

        $stmt->bind_param("sis", $name, $age, $phone);

        if ($stmt->execute()) {
            return [
                "success" => true,
                "patient_id" => $this->conn->insert_id
            ];
        }

        return ["success" => false, "error" => $stmt->error];
    }

    // UPDATE PATIENT
    public function update($id, $name, $age, $phone) {
        $stmt = $this->conn->prepare("UPDATE $this->table SET name=?, age=?, phone=? WHERE patient_id=?");

        if (!$stmt) {
            return ["success" => false, "error" => $this->conn->error];
        }

        $stmt->bind_param("sisi", $name, $age, $phone, $id);

        if ($stmt->execute()) {
            if ($stmt->affected_rows === 0) {
                return [
                    "success" => false,
                    "error" => "No changes made or patient not found"
                ];
            }

            return ["success" => true, "affected_rows" => $stmt->affected_rows];
        }

        return ["success" => false, "error" => $stmt->error];
    }

    // DELETE PATIENT
    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM $this->table WHERE patient_id=?");

        if (!$stmt) {
            return ["success" => false, "error" => $this->conn->error];
        }

        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            if ($stmt->affected_rows === 0) {
                return [
                    "success" => false,
                    "error" => "Patient not found"
                ];
            }

            return ["success" => true, "affected_rows" => $stmt->affected_rows];
        }

        return ["success" => false, "error" => $stmt->error];
    }
}
?>
