<?php
// ETAPA 7: session_start() vem ANTES de qualquer HTML.
session_start();

require_once 'dados.php';
require_once 'funcoes.php';

if (isset($_SESSION['usuario'])) {
    header('Location: admin.php');
    exit;
}

$erro = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';

    if (isset($usuarios[$email]) && password_verify($senha, $usuarios[$email]['hash'])) {
        $_SESSION['usuario'] = $usuarios[$email]['nome'];
        header('Location: admin.php');
        exit;
    }

    $erro = 'E-mail ou senha incorretos.';
}

$titulo = 'Área restrita';
require 'cabecalho.php';
?>

<main class="container secao estreito">
    <h1>Área restrita</h1>
    <p class="muted">Acesso exclusivo da equipe da Patas &amp; Cia.</p>

    <?php if ($erro !== ''): ?>
      <div class="alerta erro"><?= e($erro) ?></div>
    <?php endif; ?>

    <form class="cartao" method="post" action="login.php">
      <label>E-mail <input type="text" name="email" value="<?= e($email) ?>"></label>
      <label>Senha <input type="password" name="senha"></label>
      <button class="btn" type="submit">Entrar</button>
    </form>
</main>

<?php require 'rodape.php'; ?>
