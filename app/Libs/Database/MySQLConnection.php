<?php

namespace Libs\Database;

use PDO;
use Override;

class MySQLConnection implements Connection
{
  #[Override]
  public function connect(array $config): PDO
  {
    $dsn = "mysql:host={$config['dbhost']};dbname={$config['dbname']}";
    return new PDO($dsn, $config['dbuser'], $config['dbpassword'], [
      PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
      PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,
    ]);
  }
}
