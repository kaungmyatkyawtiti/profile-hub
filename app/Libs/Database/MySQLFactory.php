<?php

namespace Libs\Database;

use Override;

class MySQLFactory extends ConnectionFactory
{
  #[Override]
  public function createConnection(): Connection
  {
    return new MySQLConnection();
  }
}
