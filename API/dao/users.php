<?php

require_once "../../config/database.php";


class users extends db {

    public function selectAllAdmins() {
        $sql = "SELECT * FROM admin_users WHERE active = '1'";
        $statement = $this->connect()->prepare($sql);
		$statement->execute();

		while($result = $statement->fetchAll(PDO::FETCH_ASSOC)){
			return $result;
		}
    }

    public function insertAdmin($firstname, $lastname, $email, $password, $role, $picture) {
        $sql = "INSERT INTO admin_users (firstname,lastname, email, password, role, picture) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $this->connect()->prepare($sql);
        $stmt->execute([$firstname,$lastname, $email, $password, $role, $picture]);
    }

    public function login($email, $password) {
        $sql = "SELECT * FROM admin_users WHERE email = ? AND password = ? AND active = '1'";
        $stmt = $this->connect()->prepare($sql);
        $stmt->execute([$email, $password]);
        return $stmt->fetch();
    }

    public function deleteAdmin($id) {
        $sql = "UPDATE admin_users SET active = '0' WHERE id = ?";
        $stmt = $this->connect()->prepare($sql);
        $stmt->execute([$id]);
    }

    public function updateAdmin($id, $email, $password, $role,$picture) {
        $sql = "UPDATE admin_users SET email = ?, password = ?, role = ?, picture = ? WHERE id = ?";
        $stmt = $this->connect()->prepare($sql);
        $stmt->execute(array($email, $password, $role, $picture, $id));
    }

    public function updateSettings($id, $email, $password,$picture) {
        $sql = "UPDATE admin_users SET email = ?, password = ?, picture = ? WHERE id = ?";
        $stmt = $this->connect()->prepare($sql);
        $stmt->execute(array($email, $password, $picture, $id));
    }

    public function checkIfUSerExist($email){
        $sql = "SELECT * FROM admin_users WHERE admin_users.email = ? ";
        $stmt = $this->connect()->prepare($sql);
        $stmt->execute(array($email));
        $result = $stmt->rowCount();
        return $result;
    }

    public function getOneUserById($id)
    {
       $sql = "SELECT * FROM admin_users WHERE id = ? ";
        $stmt = $this->connect()->prepare($sql);
        $stmt->execute(array($id));
        return $stmt->fetch(); 
    }

}



?>