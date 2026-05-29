<?php

$host = "localhost";
$user = "root";
$password = "";
$database = "rezerwacje";

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Błąd połączenia: " . mysqli_connect_error());
}

?>