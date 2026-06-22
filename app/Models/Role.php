<?php

namespace App\Models;

use PDOException;

class Role extends BaseDao
{
  public function getAllRoles()
  {
    try {
      $sql = "SELECT * FROM roles";
      $stmt = $this->db->prepare($sql);

      $stmt->execute();
      $roles = $stmt->fetchAll();
      echo "<pre>";
      print_r($roles);
    } catch (PDOException $pe) {
      echo "Get all roles error " . $pe->getMessage();
    }
  }
}
