<?php

class UserModel {
    private $table = 'users';
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function register($data) {
        $query = "INSERT INTO {$this->table} (username, email, password) VALUES (:username, :email, :password)";
        $this->db->query($query);
        $this->db->bind(':username', $data['username']);
        $this->db->bind(':email', $data['email']);
        $this->db->bind(':password', password_hash($data['password'], PASSWORD_DEFAULT));
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function login($username, $password) {
        $this->db->query("SELECT * FROM {$this->table} WHERE username = :username OR email = :username");
        $this->db->bind(':username', $username);
        $user = $this->db->single();
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return false;
    }

    public function getUserById($id) {
        $this->db->query("SELECT id, username, email FROM {$this->table} WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function checkUsernameExists($username) {
        $this->db->query("SELECT id FROM {$this->table} WHERE username = :username");
        $this->db->bind(':username', $username);
        return $this->db->single();
    }

    public function checkEmailExists($email) {
        $this->db->query("SELECT id FROM {$this->table} WHERE email = :email");
        $this->db->bind(':email', $email);
        return $this->db->single();
    }
}
