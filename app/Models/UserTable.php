<?php

namespace App\Models;

use BcMath\Number;
use PDOException;

class UserTable extends BaseDao
{
  public function getAllUsers()
  {
    try {
      $query = "
        SELECT users.*, roles.name AS role, roles.value
        FROM users LEFT JOIN roles
        ON users.role_id = roles.id
      ";
      $stmt = $this->db->prepare($query);

      $stmt->execute();
      $users = $stmt->fetchAll();
      return $users;
    } catch (PDOException $pe) {
      error_log("Get all users error " . $pe->getMessage());
      throw $pe;
    }
  }

  public function findByEmailAndPassword(string $email, string $password)
  {
    try {
      $query = "
        SELECT users.*, roles.name AS role, roles.value
        FROM users LEFT JOIN roles
        ON users.role_id = roles.id
        WHERE users.email = :email
        AND users.password = :password
      ";
      $stmt = $this->db->prepare($query);

      $stmt->execute([
        "email" => $email,
        "password" => $password,
      ]);
      $user = $stmt->fetch();
      return $user;
    } catch (PDOException $pe) {
      error_log("Fetch user by email and password error " . $pe->getMessage());
      throw $pe;
    }
  }

  public function insertUser(array $data)
  {
    try {
      $this->db->beginTransaction();
      $query = "
        INSERT INTO users (
          name, email, phone, address, 
          password, role_id, created_at
        ) VALUES (
          :name, :email, :phone, :address, 
          :password, :role_id, NOW() 
        )
      ";
      $stmt = $this->db->prepare($query);
      $stmt->execute($data);

      $this->db->commit();

      $id = $this->db->lastInsertId();
      return $id;
    } catch (PDOException $pe) {
      error_log("Insert user error " . $pe->getMessage());
      $this->db->rollBack();
      throw $pe;
    }
  }

  public function updateUserPhoto(int $id, string $name)
  {
    try {
      $this->db->beginTransaction();
      $query = "UPDATE users SET photo=:name WHERE id = :id";
      $stmt = $this->db->prepare($query);
      $stmt->execute([
        "name" => $name,
        "id" => $id
      ]);

      $this->db->commit();
      return $stmt->rowCount();
    } catch (PDOException $pe) {
      error_log("Upload user photo error " . $pe->getMessage());
      $this->db->rollBack();
      throw $pe;
    }
  }
}
