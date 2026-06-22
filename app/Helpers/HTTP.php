<?php

namespace App\Helpers;

class HTTP
{
  static function redirect(string $path, string $query = "")
  {
    $url = $path . ($query ? "?$query" : "");
    header("Location: $url");
    exit();
  }
}
