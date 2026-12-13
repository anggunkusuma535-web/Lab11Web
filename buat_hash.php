<?php

$password = "belajar123";

$hash = password_hash($password, PASSWORD_DEFAULT);

echo $hash;

?>