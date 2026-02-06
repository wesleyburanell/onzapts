<?php
include "conexao.php";
include "auth.php";

$cliente_id = $_SESSION['cliente_id'];
$categoria = $_POST['categoria'] ?? null;
$pontos_necessarios = (int)($_POST['pontos'] ?? 0);

if (!$categoria) {
    header("Location: index.php?page=dashboard");
    exit;
}

// Buscar pontos do cliente
$cliente = $conn->query("SELECT pontos FROM clientes WHERE id=$cliente_id")->fetch_assoc();
$pontos_cliente = (int)$cliente['pontos'];

// Verificar se saldo é suficiente (pelo menos para o item atual)
if ($pontos_cliente <= 0 || $pontos_cliente < $pontos_necessarios) {
    header("Location: index.php?page=dashboard&erro=saldo_insuficiente");
    exit;
}

// Verificar se já resgatou
$check = $conn->query("SELECT * FROM resgates WHERE cliente_id=$cliente_id AND categoria='$categoria'");
if ($check->num_rows > 0) {
    header("Location: index.php?page=dashboard&erro=ja_resgatado");
    exit;
}

// Adicionar à sessão (carrinho)
if (!isset($_SESSION['carrinho'])) {
    $_SESSION['carrinho'] = [];
}
if (!in_array($categoria, $_SESSION['carrinho'])) {
    $_SESSION['carrinho'][] = $categoria;
}

header("Location: index.php?page=dashboard&adicionado=1");
exit;