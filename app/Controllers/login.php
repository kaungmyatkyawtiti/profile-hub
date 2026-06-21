<?php
session_start();

$email = $_POST["email"];
$password = $_POST["password"];

if($email === "nottnott@gmail.com" && $password === "password") {
    $_SESSION["user"] = ["username" => "nott nott"];
    header("location: profile");
} else {
    header("location: login?incorrect=1");
}