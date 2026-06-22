<?php

use App\Helpers\HTTP;
use App\Models\UserTable;

$data = [
  "name" => $_POST["username"] ?? "Unknown",
  "email" => $_POST["email"] ?? "Unknown",
  "phone" => $_POST["phone"] ?? "Unknown",
  "address" => $_POST["address"] ?? "Unknown",
  "password" => md5($_POST["password"]),
  "role_id" => 1,
];

$userTable = new UserTable();

if ($userTable) {
  $userTable->insertUser($data);
  HTTP::redirect("/login", "registered=true");
} else {
  HTTP::redirect("/register", "error=true");
}
