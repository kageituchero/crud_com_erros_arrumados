<?php
// Conexão com o banco (contém erro de variável e de conexão)
$host = "localhost";
$user = "root";
$password = "";
$db = "crud_exemplo";

$conn = mysqli_connect($host, $user, $password, $db); // CORREÇÃO: ALTERAR $hot PARA $host.

if (!$conn) {
    echo "Falha na conexão!";
}
?>