<?php

$error = $_FILES["photo"]["error"];
$tmp = $_FILES["photo"]["tmp_name"];
$type = $_FILES["photo"]["type"];

if($error) {
    header("location: /profile?error=file");
}

$allowType = ["image/jpg", "image/png", "image/jpeg"];
$destination = __DIR__ . '/../../public/images/profile.jpg';

if(in_array($type, $allowType)) {
    move_uploaded_file($tmp, $destination);
    header("location: /profile");
} else {
    header("location: /profile?error=file");
}