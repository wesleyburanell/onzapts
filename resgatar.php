<?php
include "conexao.php";
include "auth.php";

$cliente_id = $_SESSION['cliente_id'];
$categoria = $_POST['categoria'] ?? null;

if (!$categoria) {
    echo "<script>alert('Categoria não informada'); window.location='index.php?page=dashboard';</script>";
    exit;
}

/* Pontuação mínima por categoria */
$requisitos = [
    'Bronze'  => 100,
    'Silver'  => 150,
    'Gold'    => 500,
    'Diamond' => 800
];

if (!isset($requisitos[$categoria])) {
    echo "<script>alert('Categoria inválida'); window.location='index.php?page=dashboard';</script>";
    exit;
}

/* Busca dados do cliente */
$cliente = $conn->query("
    SELECT pontos 
    FROM clientes 
    WHERE id = $cliente_id
")->fetch_assoc();

$pontos_cliente = (int)$cliente['pontos'];
$pontos_resgate = $requisitos[$categoria];

/* Verifica pontuação */
if ($pontos_cliente < $pontos_resgate) {
    echo "<script>alert('Pontuação insuficiente para este resgate'); window.location='index.php?page=dashboard';</script>";
    exit;
}

/* Verifica se já resgatou */


if ($check->num_rows > 0) {
    echo "<script>alert('Você já resgatou esta categoria'); window.location='index.php?page=dashboard';</script>";
    exit;
}

/* SUBTRAI OS PONTOS */
$novo_saldo = $pontos_cliente - $pontos_resgate;

$conn->query("
    UPDATE clientes 
    SET pontos = $novo_saldo 
    WHERE id = $cliente_id
");

/* REGISTRA O RESGATE */
$conn->query("
    INSERT INTO resgates (cliente_id, categoria, data_resgate)
    VALUES ($cliente_id, '$categoria', CURDATE())
");

/* ALERT + REDIRECT */
echo "<script>
    alert('Resgate realizado com sucesso! Pontos subtraídos.');
    window.location = 'index.php?page=dashboard';
</script>";
exit;
