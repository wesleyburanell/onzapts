<?php
include "conexao.php";
include "auth.php";

$cliente_id = $_SESSION['cliente_id'];
$carrinho = $_SESSION['carrinho'] ?? [];

if (empty($carrinho)) {
    header("Location: index.php?page=carrinho");
    exit;
}

$cliente = $conn->query("SELECT pontos FROM clientes WHERE id=$cliente_id")->fetch_assoc();
$pontos_cliente = (int)$cliente['pontos'];

$premios = [
    'Bronze' => 100,
    'Silver' => 150,
    'Gold' => 500,
    'Diamond' => 800
];

$total_pontos = 0;
foreach ($carrinho as $cat) {
    $total_pontos += $premios[$cat];
}

if ($pontos_cliente < $total_pontos) {
    echo "<script>alert('Pontos insuficientes'); window.location='index.php?page=carrinho';</script>";
    exit;
}

// Subtrair pontos
$novo_saldo = $pontos_cliente - $total_pontos;
$conn->query("UPDATE clientes SET pontos=$novo_saldo WHERE id=$cliente_id");

// Registrar resgates
foreach ($carrinho as $cat) {
    $conn->query("INSERT INTO resgates (cliente_id, categoria, data_resgate) VALUES ($cliente_id, '$cat', CURDATE())");
}

// Limpar carrinho
unset($_SESSION['carrinho']);

// Preparar mensagem WhatsApp
$kits = implode(', ', array_map(fn($cat) => $premios[$cat][0] ?? $cat, $carrinho));
$mensagem = urlencode("Pedido realizado: $kits. Total pontos: $total_pontos.");
$whatsapp_url = "https://wa.me/5511999999999?text=$mensagem";  // Substitua o número

header("Location: $whatsapp_url");
exit;