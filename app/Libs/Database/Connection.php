<?php

namespace Libs\Database;

use PDO;

interface Connection
{
  public function connect(array $config): PDO;
}
