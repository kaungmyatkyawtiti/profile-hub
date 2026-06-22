<?php
require_once "../vendor/autoload.php";

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->load();

$router = new AltoRouter();
$router->setBasePath("");

$router->map('GET', '/', fn() => require __DIR__ . '/../views/home.php');

$router->map('GET', '/login', fn() => require __DIR__ . '/../views/login.php');

$router->map("POST", "/login", fn() => require __DIR__ . "/../app/Controllers/login.php");

$router->map('GET', '/register', fn() => require __DIR__ . '/../views/register.php');

$router->map("POST", "/register", fn() => require __DIR__ . "/../app/Controllers/create.php");

$router->map("GET", "/profile",  fn() => require __DIR__ . "/../views/profile.php");

$router->map("POST", "/upload",  fn() => require __DIR__ . "/../app/Controllers/upload.php");

$router->map("POST", "/logout", fn() => require __DIR__ . "/../app/Controllers/logout.php");

$match = $router->match();

if ($match && is_callable($match['target'])) {
  call_user_func($match['target'], $match['params']);
} else {
  header($_SERVER["SERVER_PROTOCOL"] . " 404 Not Found");
  echo "404 - Page not found";
}

