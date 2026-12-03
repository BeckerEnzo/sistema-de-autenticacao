<?php
require 'conecta.php';

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email_usuario = $_POST['email'];
    $senha_usuario = $_POST['senha'];

    $sql  = "SELECT * FROM usuarios WHERE email = :email_usuario AND senha = :senha_usuario";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':email_usuario', $email_usuario);
    $stmt->execute();

    $usuario = $stmt->fetch();

    if ($usuario && password_verify($senha_usuario, $usuario['senha'])) {
        $_SESSION['email_usuario'] = $usuario['email'];
        header('Location: inicio.php');
        exit;
    } else {
        $erro = "E-mail ou senha incorretos.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Olá Mundo em PHP</title>
</head>
<body>
    <h1><?php echo "Olá Mundo"; ?></h1>
</body>
</html>

