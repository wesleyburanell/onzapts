<?php
include "auth.php";
include "conexao.php";

$id = $_SESSION['cliente_id'];

// Buscar dados do cliente com verificação de erro
$query = "SELECT * FROM clientes WHERE id=$id";
$result = $conn->query($query);
if (!$result || $result->num_rows == 0) {
    echo "<div class='alert error'>Erro: Dados do cliente não encontrados. Verifique a conexão com o banco ou se você está logado.</div>";
    exit;
}
$cliente = $result->fetch_assoc();

// Verificar e exibir alerts para erros
if (isset($_GET['erro'])) {
    if ($_GET['erro'] == 'saldo_insuficiente') {
        echo "<script>alert('Saldo insuficiente para adicionar itens ao carrinho.');</script>";
    } elseif ($_GET['erro'] == 'ja_resgatado') {
        echo "<script>alert('Você já resgatou esta categoria.');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard | Onza Cosméticos</title>
<link rel="stylesheet" href="/sistema/css/onza.css">
<link href="https://fonts.googleapis.com/css?family=Lato:100&display=swap" rel="stylesheet">

</head>
<body>

<header>
    <h1>ONZA COSMÉTICOS</h1>
    <a href="index.php?page=logout">Sair</a>
    <a href="index.php?page=carrinho">Ver Carrinho</a>
</header>

<div class="container">

<?php if (isset($_GET['adicionado'])): ?>
<div class="alert success">✅ Item adicionado ao carrinho!</div>
<?php endif; ?>

<div class="cards">
    <div class="card">
        <h3>Cliente</h3>
        <p><?= htmlspecialchars($cliente['nome']) ?></p>
    </div>

    <div class="card">
        <h3>Pontos</h3>
        <p><b><?= htmlspecialchars($cliente['pontos']) ?></b></p>
    </div>

    <div class="card">
        <h3>Categoria</h3>
        <p><?= htmlspecialchars($cliente['categoria']) ?></p>
    </div>
</div>

<h2>🎁 Prêmios Disponíveis</h2>

<div class="produtos" style="display: flex; justify-content: center; flex-wrap: wrap; gap: 20px;">  <!-- Estilos inline para centralizar, alinhar lado a lado e adicionar espaço -->

<?php
$premios = [
  ['Bronze','Kit Profissional Bronze',100],
  ['Silver','Kit Profissional Silver',150],
  ['Gold','Kit Profissional Gold',500],
  ['Diamond','Kit Profissional Diamond',800]
];

foreach ($premios as $p):
?>
<div class="produto" style="flex: 0 1 250px;">  <!-- Largura flexível para kits lado a lado -->
    <img src="images/logo.png" alt="Logo" class="logo-kit">  <!-- Logo em cima do texto -->
    <h4><?= htmlspecialchars($p[1]) ?></h4>
    <p>Categoria: <?= htmlspecialchars($p[0]) ?></p>
    <p>Pontos necessários: <?= htmlspecialchars($p[2]) ?></p>

    <form method="POST" action="index.php?page=adicionar_carrinho">
        <input type="hidden" name="categoria" value="<?= htmlspecialchars($p[0]) ?>">
        <input type="hidden" name="pontos" value="<?= htmlspecialchars($p[2]) ?>">
        <button class="btn-modern">Adicionar ao Carrinho</button>
    </form>
</div>
<?php endforeach; ?>

</div>

</div>
</body>
</html>