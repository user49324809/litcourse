<?php
function openDbConnection(){
    $servername = "db";
    $username = "root";
    $password = "root";
    $dbname = "course_platform";
    $port = "3306";

    $conn = new mysqli($servername, $username, $password, $dbname, $port);
    if ($conn->connect_error) {
        die("Ошибка подключения: " . $conn->connect_error);
    }

    $conn->set_charset("utf8mb4");
    return $conn;
}