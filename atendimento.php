<?php
// ETAPA 10: a conversa fica na sessão — a memória da Mel.
session_start();

require_once 'dados.php';
require_once 'funcoes.php';

if (!isset($_SESSION['chat']) || isset($_GET['limpar'])) {
    $_SESSION['chat'] = [
        ['autor' => 'bot', 'texto' => menuBot()],
    ];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mensagem = trim($_POST['mensagem'] ?? '');
    if ($mensagem !== '') {
        $_SESSION['chat'][] = ['autor' => 'cliente', 'texto' => $mensagem];
        $_SESSION['chat'][] = ['autor' => 'bot', 'texto' => responder($mensagem, $servicos)];
        header('Location: atendimento.php');
        exit;
    }
}

$titulo = 'Atendimento';
require 'cabecalho.php';
?>

<main class="container secao estreito">
    <h1>Atendimento virtual</h1>
    <p class="muted">Converse com a Mel, nossa assistente. Ela responde na hora.</p>

    <div class="chat" id="chat">
      <?php foreach ($_SESSION['chat'] as $m): ?>
        <div class="msg <?= e($m['autor']) ?>"><?= nl2br(e($m['texto'])) ?></div>
      <?php endforeach; ?>
    </div>

    <form class="chat-form" method="post" action="atendimento.php">
      <input type="text" name="mensagem" placeholder="Digite sua mensagem..." autocomplete="off">
      <button class="btn" type="submit">Enviar</button>
    </form>
    <p><a href="atendimento.php?limpar=1">Começar nova conversa</a></p>
</main>

<?php require 'rodape.php'; ?>
