<?php

use App\Models\UserTable;

session_start();

$email = $_POST["email"];
$password = md5($_POST["password"]);

$userTable = new UserTable();
$user = $userTable->findByEmailAndPassword($email, $password);

if ($user) {
  $_SESSION["user"] = $user;
  header("location: /profile");
} else {
  header("location: /login?incorrect=true");
}
