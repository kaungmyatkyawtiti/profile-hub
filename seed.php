<?php

require_once __DIR__ . "/vendor/autoload.php";

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

use App\Models\UserTable;
use Faker\Factory as Faker;

$faker = Faker::create();
$userTable = new UserTable();

if ($userTable) {
  for ($i = 0; $i < 10; $i++) {
    $data = [
      "name" => $faker->name,
      "email" => $faker->email,
      "phone" => $faker->phoneNumber,
      "address" => $faker->address,
      "password" => md5("password"),
      'role_id' => $i < 5 ? rand(1, 3) : 1
    ];
    $userTable->insertUser($data);
  }
  echo "Done seeding users table\n";
}
