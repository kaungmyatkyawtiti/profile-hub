<?php

use App\Helpers\Auth;
use App\Helpers\HTTP;
use App\Models\UserTable;

$auth = Auth::check();

$name = $_FILES["photo"]["name"];
$error = $_FILES["photo"]["error"];
$tmp = $_FILES["photo"]["tmp_name"];
$type = $_FILES["photo"]["type"];

if ($error) {
  HTTP::redirect("/profile", "error=file");
}

$allowType = ["image/jpg", "image/png", "image/jpeg"];
$destination = __DIR__ . "/../../public/images/$name";

$userTable = new UserTable();

if (in_array($type, $allowType)) {
  $userTable->updateUserPhoto($auth->id, $name);
  move_uploaded_file($tmp, $destination);
  $auth->photo = $name;
  HTTP::redirect("/profile");
} else {
  HTTP::redirect("/profile", "error=file");
}

