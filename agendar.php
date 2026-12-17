<?php
// =======================================================
// agendar.php — a LÓGICA vem antes do HTML.
// =======================================================
require_once 'dados.php';
require_once 'funcoes.php';

$horarios = horariosDoDia();
$arquivo = 'dados/agendamentos.json';
$agendamentos = lerJson($arquivo);

// ETAPA 9: data no formato ano-mês-dia. Sem data, usa hoje.
$hoje = date('Y-m-d');
$data = $_POST['data'] ?? $_GET['data'] ?? $hoje;
if ($data === '') {
    $data = $hoje;
}

// Horários já reservados NESTE dia.
$ocupados = [];
foreach ($agendamentos as $a) {
    if (($a['data'] ?? '') === $data) {
        $ocupados[] = $a['horario'];
    }
}
$domingo = date('w', strtotime($data)) == 0;

$erros = [];
$tutor = $telefoneTutor = $pet = $servico = $horario = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tutor = trim($_POST['tutor'] ?? '');
    $telefoneTutor = preg_replace('/\D/', '', $_POST['telefone'] ?? '');
    $pet = trim($_POST['pet'] ?? '');
    $servico = $_POST['servico'] ?? '';
    $horario = $_POST['horario'] ?? '';

    if (mb_strlen($tutor) < 3) {
        $erros[] = 'Informe seu nome (mínimo 3 letras).';
    }
    if (strlen($telefoneTutor) < 10 || strlen($telefoneTutor) > 11) {
        $erros[] = 'Informe um telefone com DDD (10 ou 11 números).';
    }
    if ($pet === '') {
        $erros[] = 'Informe o nome do pet.';
    }
    if (!in_array($servico, array_column($servicos, 'nome'), true)) {
        $erros[] = 'Escolha um serviço da lista.';
    }
    if (!in_array($horario, $horarios, true)) {
        $erros[] = 'Escolha um horário.';
    }

    // ETAPA 9: datas ano-mês-dia podem ser comparadas como texto.
    if ($data < $hoje) {
        $erros[] = 'Escolha uma data a partir de hoje.';
    } elseif ($domingo) {
        $erros[] = 'Não abrimos aos domingos. Escolha outro dia.';
    } elseif (in_array($horario, $ocupados, true)) {
        $erros[] = 'Esse horário já está reservado. Escolha outro.';
    }

    if (count($erros) === 0) {
        $agendamentos[] = [
            'tutor' => $tutor,
            'telefone' => $telefoneTutor,
            'pet' => $pet,
            'servico' => $servico,
            'data' => $data,
            'horario' => $horario,
        ];
        salvarJson($arquivo, $agendamentos);
        // Post/Redirect/Get: F5 não grava o mesmo agendamento duas vezes.
        header('Location: agendar.php?ok=' . urlencode($pet) . '&data=' . urlencode($data) . '&hora=' . urlencode($horario));
        exit;
    }
} else {
    // Avisa logo ao escolher o dia, antes de preencher o resto.
    if (isset($_GET['data']) && $data < $hoje) {
        $erros[] = 'Escolha uma data a partir de hoje.';
    } elseif (isset($_GET['data']) && $domingo) {
        $erros[] = 'Não abrimos aos domingos. Escolha outro dia.';
    }
}

$titulo = 'Agendar';
require 'cabecalho.php';
?>

<main class="container secao">
    <h1>Agendar horário</h1>

    <?php if (isset($_GET['ok'])): ?>
      <?php
        $msgWhats = 'Olá! Quero confirmar o agendamento de ' . $_GET['ok']
            . ' para ' . dataBR($data) . ' às ' . ($_GET['hora'] ?? '') . '.';
        $linkWhats = 'https://wa.me/' . $whatsapp . '?text=' . rawurlencode($msgWhats);
      ?>
      <div class="alerta sucesso">
        Agendamento de <strong><?= e($_GET['ok']) ?></strong> confirmado para <?= e(dataBR($data)) ?> às <?= e($_GET['hora'] ?? '') ?>.
        <a class="btn btn-whats" href="<?= e($linkWhats) ?>" target="_blank" rel="noopener">Confirmar pelo WhatsApp</a>
      </div>
    <?php endif; ?>

    <?php if (count($erros) > 0): ?>
      <div class="alerta erro">
        <ul>
          <?php foreach ($erros as $erro): ?>
            <li><?= e($erro) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form class="cartao" method="get" action="agendar.php">
      <h2>1. Escolha o dia</h2>
      <div class="linha-dia">
        <label>Data <input type="date" name="data" min="<?= e($hoje) ?>" value="<?= e($data) ?>"></label>
        <button class="btn secundario" type="submit">Ver horários</button>
      </div>
    </form>

    <form class="cartao" method="post" action="agendar.php">
      <input type="hidden" name="data" value="<?= e($data) ?>">

      <h2>2. Escolha o horário — <?= e(dataBR($data)) ?></h2>
      <div class="horarios">
        <?php foreach ($horarios as $h): ?>
          <?php $ocupado = in_array($h, $ocupados, true); ?>
          <label class="horario<?= $ocupado ? ' ocupado' : '' ?>">
            <input type="radio" name="horario" value="<?= e($h) ?>" <?= $h === $horario ? 'checked' : '' ?> <?= $ocupado ? 'disabled' : '' ?>>
            <?= e($h) ?>
          </label>
        <?php endforeach; ?>
      </div>

      <h2>3. Seus dados</h2>
      <div class="campos">
        <label>Seu nome <input type="text" name="tutor" value="<?= e($tutor) ?>"></label>
        <label>Telefone (WhatsApp) <input type="tel" name="telefone" value="<?= e($telefoneTutor) ?>" placeholder="(11) 99999-9999"></label>
        <label>Nome do pet <input type="text" name="pet" value="<?= e($pet) ?>"></label>
        <label>Serviço
          <select name="servico">
            <option value="">Selecione...</option>
            <?php foreach ($servicos as $s): ?>
              <option value="<?= e($s['nome']) ?>" <?= $servico === $s['nome'] ? 'selected' : '' ?>><?= e($s['nome']) ?></option>
            <?php endforeach; ?>
          </select>
        </label>
      </div>
      <button class="btn" type="submit">Confirmar agendamento</button>
    </form>
</main>

<?php require 'rodape.php'; ?>
