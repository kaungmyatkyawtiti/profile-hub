<?php

namespace Libs\Database;

abstract class ConnectionFactory
{
  abstract public function createConnection(): Connection;
}
