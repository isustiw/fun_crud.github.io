<?php

$password = 1234;
echo $password;
$password_encoded = md5($password);
echo $password_encoded;

$password_encoded = hash("sha512", $password ."12321jkdas;flkdjle;");
echo $password_encoded;

print_r(hash_algos());


?>