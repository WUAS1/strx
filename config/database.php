<?php
class Database {
    // Datos de conexión para InfinityFree
    private $host = "sql103.infinityfree.com";
    private $db_name = "if0_41316787_db_steritex";
    private $username = "if0_41316787";
    private $password = "5t3rytex";
    private $conn;
    
    public function __construct() {
        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8mb4",
                $this->username,
                $this->password
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->createTables();
        } catch(PDOException $e) {
            die("Error de conexión: " . $e->getMessage());
        }
    }
    
    private function createTables() {
        // Tabla de fallas
        $sql1 = "CREATE TABLE IF NOT EXISTS failures (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(255) NOT NULL,
            type ENUM('Scrap', 'Reproceso') NOT NULL,
            quantity INT NOT NULL,
            description TEXT,
            datetime DATETIME NOT NULL,
            filename VARCHAR(255) DEFAULT NULL,
            file_path VARCHAR(500) DEFAULT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        
        // Tabla de alertas por correo
        $sql2 = "CREATE TABLE IF NOT EXISTS email_alerts (
            id INT AUTO_INCREMENT PRIMARY KEY,
            alert_type VARCHAR(50) NOT NULL,
            sent_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
        
        $this->conn->exec($sql1);
        $this->conn->exec($sql2);
    }
    
    public function getConnection() {
        return $this->conn;
    }
    
    public function getAllFailures() {
        $stmt = $this->conn->prepare("SELECT * FROM failures ORDER BY id DESC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getFailure($id) {
        $stmt = $this->conn->prepare("SELECT * FROM failures WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function addFailure($data) {
        $sql = "INSERT INTO failures (title, type, quantity, description, datetime, filename, file_path) 
                VALUES (:title, :type, :quantity, :description, :datetime, :filename, :file_path)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':title' => $data['title'],
            ':type' => $data['type'],
            ':quantity' => $data['quantity'],
            ':description' => $data['description'],
            ':datetime' => $data['datetime'],
            ':filename' => $data['filename'],
            ':file_path' => $data['file_path']
        ]);
    }
    
    public function updateFailure($id, $data) {
        $sql = "UPDATE failures SET title=:title, type=:type, quantity=:quantity, 
                description=:description, datetime=:datetime WHERE id=:id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':id' => $id,
            ':title' => $data['title'],
            ':type' => $data['type'],
            ':quantity' => $data['quantity'],
            ':description' => $data['description'],
            ':datetime' => $data['datetime']
        ]);
    }
    
    public function deleteFailure($id) {
        $stmt = $this->conn->prepare("DELETE FROM failures WHERE id = ?");
        return $stmt->execute([$id]);
    }
    
    public function getStats() {
        $stmt = $this->conn->prepare("SELECT 
            SUM(CASE WHEN type = 'Scrap' THEN quantity ELSE 0 END) as total_scrap,
            SUM(CASE WHEN type = 'Reproceso' THEN quantity ELSE 0 END) as total_reproceso,
            COUNT(*) as total_registros
            FROM failures");
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function getTotalFailuresCount() {
        $stmt = $this->conn->prepare("SELECT COUNT(*) as total FROM failures");
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'];
    }
    
    public function wasAlertSentToday($alertType) {
        $today = date('Y-m-d');
        $stmt = $this->conn->prepare("SELECT COUNT(*) as count FROM email_alerts 
                                      WHERE alert_type = ? AND DATE(sent_at) = ?");
        $stmt->execute([$alertType, $today]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['count'] > 0;
    }
    
    public function registerAlert($alertType) {
        $stmt = $this->conn->prepare("INSERT INTO email_alerts (alert_type) VALUES (?)");
        return $stmt->execute([$alertType]);
    }
}
?>