<?php
include "conexao.php";

$page = $_GET['page'] ?? 'login';

$rotas = [
    'login' => 'login.php',
    'dashboard' => 'dashboard.php',
    'admin' => 'admin.php',
    'logout' => 'logout.php',
    'carrinho' => 'carrinho.php',  // Nova rota
    'adicionar_carrinho' => 'adicionar_carrinho.php',  // Nova rota
    'concluir_pedido' => 'concluir_pedido.php'  // Nova rota
];

if (isset($rotas[$page])) {
    include $rotas[$page];
} else {
    echo "Página não encontrada";
}