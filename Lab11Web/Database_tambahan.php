<?php
/*
 * BUKAN file yang berdiri sendiri.
 * Salin DUA method di bawah ini ke dalam class Database di class/Database.php
 * milik Praktikum 10, tepat sebelum kurung kurawal penutup class "}".
 * Jangan hapus constructor, properti koneksi, atau method CRUD yang sudah ada.
 */

    public function findUserByEmail($email)
    {
        $stmt = $this->conn->prepare(
            "SELECT id, nama, email, password_hash, role
             FROM users WHERE email = ? LIMIT 1"
        );
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc() ?: null;
    }

    public function registerUser($nama, $email, $passwordHash)
    {
        $role = "user";
        $stmt = $this->conn->prepare(
            "INSERT INTO users (nama, email, password_hash, role)
             VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("ssss", $nama, $email, $passwordHash, $role);
        return $stmt->execute();
    }
