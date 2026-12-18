<?php

function getConnection() : PDO {
    $host = "localhost";
    $port = "3306";
    $user = "root";
    $password = "";
    $database = "api_kampus";

    return new PDO("mysql:host=$host;port=$port;dbname=$database", $user, $password);
}
