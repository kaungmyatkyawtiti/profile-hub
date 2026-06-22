<?php

use App\Helpers\HTTP;

session_start();
unset($_SESSION["user"]);

HTTP::redirect("/login");
