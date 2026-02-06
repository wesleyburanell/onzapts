<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$conn = new mysqli("localhost","root","","onza_pontos");
if ($conn->connect_error) {
    die("Erro ao conectar ao banco");
}
