<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "usuario";
$conextion = new  mysqli($host, $user, $pass, $db);
if ($conextion->connect_error) {
    echo "Conexion fallida" . $conextion->connect_error;
} else {
    echo "Conexion exitosa";
}
