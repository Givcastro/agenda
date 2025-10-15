<?php
$host = 'localhost';
$user = 'root';         // padrão no Laragon
$pass = '';             // senha em branco no Laragon
$dbname = 'agenda';

$mysqli = new mysqli($host, $user, $pass, $dbname);

if ($mysqli->connect_errno) {
    die("Erro ao conectar ao banco de dados: " . $mysqli->connect_error);
}

$mysqli->set_charset("utf8mb4");
?>
