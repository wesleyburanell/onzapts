<?php
include "conexao.php";

if ($_POST) {
    $email = $_POST['email'];
    $senha = md5($_POST['senha']);

    $sql = $conn->query("
        SELECT * FROM clientes 
        WHERE email='$email' AND senha='$senha'
    ");

    if ($sql->num_rows > 0) {
        $c = $sql->fetch_assoc();
        $_SESSION['cliente_id'] = $c['id'];
        $_SESSION['nome'] = $c['nome'];
        header("Location: index.php?page=dashboard");
        exit;
    } else {
        $erro = "Login inválido";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/onza.css">
    <title>Login | Onza Cosméticos</title>
</head>
<body class="login">
    <div class="login-container">
        <img src="logo-opcional.png" alt="Logo do Sistema" style="display: block; margin: 0 auto;">
        <h2>Login</h2>
        <div class="error"><?php if(isset($erro)) echo $erro; ?></div>
        <form method="POST">
            <label for="email">E-mail</label>
            <input type="email" id="email" name="email" placeholder="Digite seu e-mail" required>

            <label for="senha">Senha</label>
            <input type="password" id="senha" name="senha" placeholder="Digite sua senha" required>

            <button type="submit">Entrar</button>
        </form>
    </div>
</body>
</html>