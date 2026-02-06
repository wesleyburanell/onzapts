<?php
include "auth.php";
include "conexao.php";

$id = $_SESSION['cliente_id'];
$cliente = $conn->query("SELECT * FROM clientes WHERE id=$id")->fetch_assoc();

$carrinho = $_SESSION['carrinho'] ?? [];
$total_pontos = 0;

$premios = [
    'Bronze' => ['Kit Profissional Bronze', 100],
    'Silver' => ['Kit Profissional Silver', 150],
    'Gold' => ['Kit Profissional Gold', 500],
    'Diamond' => ['Kit Profissional Diamond', 800]
];
?>

<!DOCTYPE html>
<html>
<head>
<title>Carrinho | Onza Cosméticos</title>
<link rel="stylesheet" href="/sistema/css/onza.css">
</head>
<body>

<header>
    <h1>ONZA COSMÉTICOS - Carrinho</h1>
    <a href="index.php?page=dashboard">Voltar ao Dashboard</a>
</header>

<div class="container">

<h2>🛒 Seu Carrinho</h2>

<?php if (empty($carrinho)): ?>
<p>Carrinho vazio.</p>
<?php else: ?>
<ul>
<?php foreach ($carrinho as $cat): ?>
    <li><?= $premios[$cat][0] ?> - Pontos: <?= $premios[$cat][1] ?></li>
    <?php $total_pontos += $premios[$cat][1]; ?>
<?php endforeach; ?>
</ul>
<p><b>Total Pontos Necessários: <?= $total_pontos ?></b></p>
<p>Seus Pontos Atuais: <?= $cliente['pontos'] ?></p>

<form method="POST" action="index.php?page=concluir_pedido">
    <button>Concluir Pedido</button>
</form>
<?php endif; ?>

</div>
</body>
</html>