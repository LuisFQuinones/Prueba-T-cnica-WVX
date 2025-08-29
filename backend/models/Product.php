<?php

class Product {
    private $conn;
    private $table_name = "products";

    public function __construct($db) {
        $this->conn = $db;
    }

    // Get all products
    public function getAll() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Get single product by ID
    public function getById($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    }

    // Create new product
    public function create($nombre, $precio, $created_by) {
        // Validate inputs
        if (empty(trim($nombre))) {
            throw new InvalidArgumentException("Product name cannot be empty");
        }
        
        if (!is_numeric($precio) || $precio < 0) {
            throw new InvalidArgumentException("Price must be a positive number");
        }

        $query = "INSERT INTO " . $this->table_name . " 
                  (nombre, precio, created_by) 
                  VALUES (:nombre, :precio, :created_by)";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':precio', $precio);
        $stmt->bindParam(':created_by', $created_by);
        
        if ($stmt->execute()) {
            return $this->conn->lastInsertId();
        }
        return false;
    }

    // Update product
    public function update($id, $nombre, $precio, $updated_by) {
        // Validate inputs
        if (empty(trim($nombre))) {
            throw new InvalidArgumentException("Product name cannot be empty");
        }
        
        if (!is_numeric($precio) || $precio < 0) {
            throw new InvalidArgumentException("Price must be a positive number");
        }

        $query = "UPDATE " . $this->table_name . " 
                  SET nombre = :nombre, precio = :precio, updated_by = :updated_by, updated_at = CURRENT_TIMESTAMP
                  WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':precio', $precio);
        $stmt->bindParam(':updated_by', $updated_by);
        
        return $stmt->execute() && $stmt->rowCount() > 0;
    }

    // Delete product
    public function delete($id) {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        
        return $stmt->execute() && $stmt->rowCount() > 0;
    }
}
