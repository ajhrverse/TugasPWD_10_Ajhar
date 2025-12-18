<?php
require_once 'Database.php';

class Auth extends Database {
    
    public function login($username, $password) {
        
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE username = ? AND password = ?");
        $stmt->bind_param("ss", $username, $password);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();

            session_start();
            $_SESSION['username'] = $user['username'];
            $_SESSION['urutan'] = $user['urutan'];

            if ($user['urutan'] == 0) {
                header("Location: halaman_a.php"); // Admin
            } else {
                header("Location: halaman_b.php"); // User
            }
            exit();
        } else {
            return "Username atau Password salah!";
        }
    }
}
?>