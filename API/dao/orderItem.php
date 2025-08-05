<?php
require_once "../../config/database.php";

class OrderItem extends db {

    // Add a new order item
    public function addOrderItem($order_id, $product_id, $quantity, $unit_price) {
        $subtotal = $quantity * $unit_price;

        $sql = "INSERT INTO order_items (order_id, product_id, quantity, unit_price, subtotal)
                VALUES (:order_id, :product_id, :quantity, :unit_price, :subtotal)";
        $stmt = $this->connect()->prepare($sql);
        return $stmt->execute([
            ':order_id' => $order_id,
            ':product_id' => $product_id,
            ':quantity' => $quantity,
            ':unit_price' => $unit_price,
            ':subtotal' => $subtotal
        ]);
    }

    // Get all items for a specific order
    public function getItemsByOrderId($order_id) {
        $sql = "SELECT * FROM order_items WHERE order_id = :order_id";
        $stmt = $this->connect()->prepare($sql);
        $stmt->execute([':order_id' => $order_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Delete all items for a given order
    public function deleteItemsByOrderId($order_id) {
        $sql = "DELETE FROM order_items WHERE order_id = :order_id";
        $stmt = $this->connect()->prepare($sql);
        return $stmt->execute([':order_id' => $order_id]);
    }

    // Delete a specific item by ID
    public function deleteItemById($id) {
        $sql = "DELETE FROM order_items WHERE id = :id";
        $stmt = $this->connect()->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }

    // Update quantity and subtotal of an item
    public function updateItem($id, $quantity, $unit_price) {
        $subtotal = $quantity * $unit_price;

        $sql = "UPDATE order_items 
                SET quantity = :quantity, unit_price = :unit_price, subtotal = :subtotal 
                WHERE id = :id";
        $stmt = $this->connect()->prepare($sql);
        return $stmt->execute([
            ':quantity' => $quantity,
            ':unit_price' => $unit_price,
            ':subtotal' => $subtotal,
            ':id' => $id
        ]);
    }
}
