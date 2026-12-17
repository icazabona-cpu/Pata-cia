<?php
// ETAPA 7: só entra quem tem a "pulseira" da sessão.
session_start();

require_once 'dados.php';
require_once 'funcoes.php';

if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}

$agendamentos = lerJson('dados/agendamentos.json');
$mensagens = lerJson('dados/mensagens.json');

// ETAPA 9: ordem por data e hora. strcmp diz qual texto vem antes.
usort($agendamentos, function ($a, $b) {
    $chaveA = ($a['data'] ?? '') . ($a['horario'] ?? '');
    $chaveB = ($b['data'] ?? '') . ($b['horario'] ?? '');
    return strcmp($chaveA, $chaveB);
});

$hoje = date('Y-m-d');
$paraHoje = 0;
foreach ($agendamentos as $a) {
    if (($a['data'] ?? '') === $hoje) {
        $paraHoje++;
    }
}

$titulo = 'Painel';
require 'cabecalho.php';
?>

<main class="container secao">
    <div class="painel-topo">
      <h1>Olá, <?= e($_SESSION['usuario']) ?></h1>
      <a class="btn secundario" href="sair.php">Sair</a>
    </div>

    <div class="numeros">
      <div><strong><?= count($agendamentos) ?></strong><span>agendamentos</span></div>
      <div><strong><?= $paraHoje ?></strong><span>para hoje</span></div>
      <div><strong><?= count($mensagens) ?></strong><span>mensagens</span></div>
    </div>

    <h2>Agendamentos</h2>
    <table class="tabela agendamentos">
      <thead><tr><th>Data</th><th>Hora</th><th>Pet</th><th>Serviço</th><th>Tutor</th><th>Telefone</th></tr></thead>
      <tbody>
        <?php foreach ($agendamentos as $a): ?>
          <tr>
            <td><?= e(dataBR($a['data'] ?? '')) ?></td>
            <td><?= e($a['horario'] ?? '') ?></td>
            <td><?= e($a['pet'] ?? '') ?></td>
            <td><?= e($a['servico'] ?? '') ?></td>
            <td><?= e($a['tutor'] ?? '') ?></td>
            <td><?= e($a['telefone'] ?? '') ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

    <h2>Mensagens</h2>
    <table class="tabela mensagens">
      <thead><tr><th>Data</th><th>Nome</th><th>E-mail</th><th>Assunto</th><th>Mensagem</th></tr></thead>
      <tbody>
        <?php foreach ($mensagens as $m): ?>
          <tr>
            <td><?= e($m['data'] ?? '') ?></td>
            <td><?= e($m['nome'] ?? '') ?></td>
            <td><?= e($m['email'] ?? '') ?></td>
            <td><?= e($m['assunto'] ?? '') ?></td>
            <td><?= e($m['mensagem'] ?? '') ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
</main>

<?php require 'rodape.php'; ?>
