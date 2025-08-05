<?php

require_once "../../config/database.php";

class Session extends db {

    // Fetch all sessions
    public function getAllSessions() {
        $sql = "SELECT * FROM session_table ORDER BY session_date DESC";
        $stmt = $this->connect()->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Fetch session by ID
    public function getSessionById($id) {
        $sql = "SELECT * FROM session_table WHERE id = ?";
        $stmt = $this->connect()->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Add new session
    public function addSession($user_id, $s_ref) {
        $sql = "INSERT INTO session_table (user_id, s_ref) 
                VALUES (?, ?)";
        $stmt = $this->connect()->prepare($sql);
        return $stmt->execute([$user_id, $s_ref]);
    }

    // Update session
    public function updateSession($id, $start_time, $terminal_time, $status) {
        $sql = "UPDATE session_table SET start_time = ?, terminal_time = ?, status = ? WHERE id = ?";
        $stmt = $this->connect()->prepare($sql);
        return $stmt->execute([$start_time, $terminal_time, $status, $id]);
    }

    // Delete session
    public function deleteSession($id,$terminal_time) {
        $sql = "UPDATE session_table SET status = '0',terminal_time = ? WHERE id = ?";
        $stmt = $this->connect()->prepare($sql);
        return $stmt->execute([$terminal_time,$id]);
    }

    // Optional: Check for active sessions by user
    public function ActiveSession() {
        $sql = "SELECT s_ref FROM session_table WHERE  status = '1'";
        $stmt = $this->connect()->prepare($sql);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }


    public function selectSession($s_ref) {
        $sql = "SELECT * FROM session_table WHERE  s_ref = ?";
        $stmt = $this->connect()->prepare($sql);
        $stmt->execute(array($s_ref));
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }


    public function getSessionCount()
            {
        $sql = "SELECT * FROM session_table";
        $stmt = $this->connect()->prepare($sql);
        $stmt->execute();
        $result = $stmt->rowCount();
        return $result;
        }

    public function countSessionsByStatus($status = '1') 
        {
    try {
        $sql = "SELECT COUNT(*) as total FROM session_table WHERE status = ?";
        $stmt = $this->connect()->prepare($sql);
        $stmt->execute([$status]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'] ?? 0;
    } catch (PDOException $e) {
        error_log("Error counting sessions by status: " . $e->getMessage());
        return 0;
    }
        }

}

?>
