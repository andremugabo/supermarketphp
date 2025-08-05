<?php

require_once "../../config/database.php";

class Orders extends db
{
    public function getAllOrders()
    {
        $sql = "SELECT o.*,  
                a.firstname AS user_name 
                FROM orders o
                JOIN admin_users a ON o.user_id = a.id
                ORDER BY o.created_at DESC";

        $stmt = $this->connect()->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get order by ID
    public function getOrderById($id)
    {
        $sql = "SELECT * FROM orders WHERE id = ?";
        $stmt = $this->connect()->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Add a new order
    public function addOrder($order_ref, $customer_name, $phone, $session_id, $user_id)
    {
        $sql = "INSERT INTO orders (order_ref, customer_name, phone, session_id, user_id)
                VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->connect()->prepare($sql);
        return $stmt->execute(array($order_ref, $customer_name, $phone,$session_id, $user_id));
    }

    // Update order details
    public function updateOrder($id, $customer_name, $phone, $product_id, $quantity)
    {
        $sql = "UPDATE orders 
                SET customer_name = ?, phone = ?, product_id = ?, quantity = ? 
                WHERE id = ?";
        $stmt = $this->connect()->prepare($sql);
        return $stmt->execute([
            $customer_name, $phone, $product_id, $quantity, $id
        ]);
    }

    // Delete an order
    public function deleteOrder($id)
    {
        $sql = "DELETE FROM orders WHERE id = ?";
        $stmt = $this->connect()->prepare($sql);
        return $stmt->execute([$id]);
    }

    // Count all orders
    public function getOrderCount()
    {
            $sql = "SELECT *  FROM orders";
            $stmt = $this->connect()->prepare($sql);
            $stmt->execute();
            $result = $stmt->rowCount();
            return $result;
        
    }

    // Count orders for a specific product
    public function countOrdersByProduct($product_id)
    {
        try {
            $sql = "SELECT COUNT(*) as total FROM orders WHERE product_id = ?";
            $stmt = $this->connect()->prepare($sql);
            $stmt->execute([$product_id]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result['total'] ?? 0;
        } catch (PDOException $e) {
            error_log("Error counting orders by product: " . $e->getMessage());
            return 0;
        }
    }

    // Get recent orders
    public function getRecentOrders($limit = 10)
    {
        $sql = "SELECT * FROM orders ORDER BY created_at DESC LIMIT ?";
        $stmt = $this->connect()->prepare($sql);
        $stmt->bindValue(1, (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get orders in a date range
    public function getOrdersByDateRange($from, $to)
    {
        $sql = "SELECT * FROM orders WHERE DATE(created_at) BETWEEN ? AND ?";
        $stmt = $this->connect()->prepare($sql);
        $stmt->execute([$from, $to]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

?>
