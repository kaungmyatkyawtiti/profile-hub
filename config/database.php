<?php

return [
  'dbhost' => $_ENV['DB_HOST'] ?? 'localhost',
  'dbname' => $_ENV['DB_NAME'] ?? 'profile_hub',
  'dbuser' => $_ENV['DB_USER'] ?? 'root',
  'dbpassword' => $_ENV['DB_PASSWORD'] ?? ''
];
