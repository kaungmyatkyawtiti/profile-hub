<?php

namespace App\Models;

use Libs\Database\MySQLFactory;

use PDO;
use PDOException;

class BaseDao
{
  protected ?PDO $db = null;

  public function __construct()
  {
    try {
      $config = require __DIR__ . "/../../config/database.php";

      $factory = new MySQLFactory();
      $connection = $factory->createConnection();

      $this->db = $connection->connect($config);
      echo "Mysql connection success\n";
    } catch (PDOException $pe) {
      die("Database connection error " . $pe->getMessage());
    }
  }
}
