<?php
require_once("../../config/database.php");

class Products extends db {

    public function selectAllProducts() {
        $sql = "SELECT * FROM products WHERE active = '1' ORDER BY id DESC ";
        $stmt = $this->connect()->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getProductById($id) {
        $sql = "SELECT * FROM products WHERE id = ?";
        $stmt = $this->connect()->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function insertProduct($name, $description, $price, $image, $stock = null, $category_id = null) {
        $sql = "INSERT INTO products (name, description, price, image, stock, category_id)
                VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $this->connect()->prepare($sql);
        return $stmt->execute([$name, $description, $price, $image, $stock, $category_id]);
    }

    public function updateProduct($id, $name, $description, $price, $image = null, $stock = null, $category_id = null) {
        if ($image) {
            $sql = "UPDATE products SET name = ?, description = ?, price = ?, image = ?, stock = ?, category_id = ? WHERE id = ?";
            $stmt = $this->connect()->prepare($sql);
            return $stmt->execute([$name, $description, $price, $image, $stock, $category_id, $id]);
        } else {
            $sql = "UPDATE products SET name = ?, description = ?, price = ?, stock = ?, category_id = ? WHERE id = ?";
            $stmt = $this->connect()->prepare($sql);
            return $stmt->execute([$name, $description, $price, $stock, $category_id, $id]);
        }
    }

    public function deleteProduct($id) {
        $sql = "UPDATE  products SET active = '0' WHERE id = ?";
        $stmt = $this->connect()->prepare($sql);
        return $stmt->execute([$id]);
    }
}
?>
