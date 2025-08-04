<?php

require_once "../../config/database.php";

class Category extends db {

    // Fetch all categories
    public function getAllCategories() {
        $sql = "SELECT * FROM categories";
        $stmt = $this->connect()->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Fetch a single category by ID
    public function getCategoryById($id) {
        $sql = "SELECT * FROM categories WHERE id = ?";
        $stmt = $this->connect()->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Add a new category
    public function addCategory($name, $description) {
        $sql = "INSERT INTO categories (name, description) VALUES (?, ?)";
        $stmt = $this->connect()->prepare($sql);
        return $stmt->execute(array($name, $description));
    }

    // Update an existing category
    public function updateCategory($id, $name, $description) {
        $sql = "UPDATE categories SET name = ?, description = ? WHERE id = ?";
        $stmt = $this->connect()->prepare($sql);
        return $stmt->execute(array($name, $description, $id));
    }

    // Delete a category
    public function deleteCategory($id) {
        $sql = "DELETE FROM categories WHERE id = ?";
        $stmt = $this->connect()->prepare($sql);
        return $stmt->execute([$id]);
    }

    // Check if a category already exists
    public function doesCategoryExist($name) {
        $sql = "SELECT * FROM categories WHERE name = ?";
        $stmt = $this->connect()->prepare($sql);
        $stmt->execute([$name]);
        return $stmt->rowCount() > 0;
    }
}

?>
