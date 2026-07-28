<?php
/**
 * User Model
 */
class User {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    /**
     * Find user by email
     */
    public function findUserByEmail($email) {
        $this->db->query('SELECT * FROM users WHERE email = :email');
        $this->db->bind(':email', $email);

        $row = $this->db->single();

        // Check row
        if ($this->db->rowCount() > 0) {
            return $row;
        } else {
            return false;
        }
    }

    /**
     * Register customer
     */
    public function register($data) {
        $this->db->query('INSERT INTO users (name, email, password, role, phone, address) VALUES (:name, :email, :password, "customer", :phone, :address)');
        
        // Bind values
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':email', $data['email']);
        $this->db->bind(':password', $data['password']); // Hashed password
        $this->db->bind(':phone', $data['phone']);
        $this->db->bind(':address', $data['address']);

        // Execute
        if ($this->db->execute()) {
            return true;
        } else {
            return false;
        }
    }

    /**
     * Authenticate user credentials
     */
    public function login($email, $password) {
        $row = $this->findUserByEmail($email);

        if ($row === false) {
            return false;
        }

        $hashed_password = $row['password'];
        if (password_verify($password, $hashed_password)) {
            return $row;
        } else {
            return false;
        }
    }

    /**
     * Get user details by ID
     */
    public function getUserById($id) {
        $this->db->query('SELECT * FROM users WHERE id = :id');
        $this->db->bind(':id', $id);

        return $this->db->single();
    }

    /**
     * Get all users registered as customers
     */
    public function getCustomers() {
        $this->db->query('SELECT id, name, email, phone, address, created_at FROM users WHERE role = "customer" ORDER BY created_at DESC');
        return $this->db->resultSet();
    }

    /**
     * Get total customer count
     */
    public function getCustomerCount() {
        $this->db->query('SELECT COUNT(*) as count FROM users WHERE role = "customer"');
        $row = $this->db->single();
        return $row['count'];
    }
}
