<?php
// ETAPA 3: o topo da página vem do cabecalho.php,
// que também carrega dados.php e funcoes.php.
$titulo = 'Início';
require 'cabecalho.php';

// ETAPA 1: ano atual menos o ano de fundação.
$anos = date('Y') - $anoFundacao;

// ETAPA 2: hora (0 a 23) e dia da semana (0 = domingo).
$hora = (int) date('G');
$diaSemana = (int) date('w');

if ($hora >= 5 && $hora < 12) {
    $saudacao = 'Bom dia';
} elseif ($hora >= 12 && $hora < 18) {
    $saudacao = 'Boa tarde';
} else {
    $saudacao = 'Boa noite';
}

// Aberto = não é domingo E já são 8h E ainda não são 18h.
$aberto = $diaSemana != 0 && $hora >= 8 && $hora < 18;

// ETAPA 3: os 3 primeiros serviços da lista.
$destaques = array_slice($servicos, 0, 3);

// ETAPA 8: temperatura atual em São Paulo (Open-Meteo).
$clima = buscarJson('https://api.open-meteo.com/v1/forecast?latitude=-23.55&longitude=-46.63&current=temperature_2m');
$temperatura = null;
if (is_array($clima) && isset($clima['current']['temperature_2m'])) {
    $temperatura = $clima['current']['temperature_2m'];
}
?>

<main>
    <section class="hero">
      <div class="container">
        <?php if ($aberto): ?>
          <span class="selo aberto">Aberto agora</span>
        <?php else: ?>
          <span class="selo fechado">Fechado agora</span>
        <?php endif; ?>
        <h1><?= e($saudacao) ?>! Seu pet merece cuidado de verdade.</h1>
        <p>Banho, tosa, consultas e hospedagem com muito carinho, em São Paulo.</p>
        <a class="btn" href="agendar.php">Agendar horário</a>
        <?php if ($temperatura !== null): ?>
          <p class="clima">Agora em São Paulo: <?= round($temperatura) ?>°C</p>
        <?php else: ?>
          <p class="clima">Clima indisponível no momento.</p>
        <?php endif; ?>
      </div>
    </section>

    <section class="container secao">
      <p class="destaque-anos">Fundada em <?= $anoFundacao ?> — há <strong><?= $anos ?> anos</strong> cuidando de pets.</p>
    </section>

    <section class="container secao">
      <h2>Serviços em destaque</h2>
      <div class="grade">
        <?php foreach ($destaques as $s): ?>
          <article class="servico">
            <span class="categoria"><?= e($s['categoria']) ?></span>
            <h3><?= e($s['nome']) ?></h3>
            <p><?= e($s['descricao']) ?></p>
            <p class="preco"><?= formatarPreco($s['preco']) ?></p>
          </article>
        <?php endforeach; ?>
      </div>
      <p><a href="servicos.php">Ver todos os serviços &rarr;</a></p>
    </section>
</main>

<?php require 'rodape.php'; ?>
