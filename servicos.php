<?php
// ETAPA 3: o <head>, a faixa e o menu vêm do cabecalho.php
$titulo = 'Serviços';
require 'cabecalho.php';

// ETAPA 4: busca por GET. ?? '' = se o campo não veio, use texto vazio.
$busca = trim($_GET['busca'] ?? '');
$categoria = $_GET['categoria'] ?? '';

$encontrados = [];
foreach ($servicos as $s) {
    // stripos procura sem ligar para maiúsculas; false = não achou.
    if ($busca !== '' && stripos($s['nome'], $busca) === false) {
        continue;
    }
    if ($categoria !== '' && $s['categoria'] !== $categoria) {
        continue;
    }
    $encontrados[] = $s;
}
?>

<main class="container secao">
    <h1>Nossos serviços</h1>

    <form class="busca" method="get" action="servicos.php">
      <input type="search" name="busca" placeholder="Buscar serviço (ex.: banho)" value="<?= e($busca) ?>">
      <select name="categoria">
        <option value="">Todas as categorias</option>
        <?php foreach (['Higiene', 'Saúde', 'Hospedagem'] as $c): ?>
          <option value="<?= e($c) ?>" <?= $c === $categoria ? 'selected' : '' ?>><?= e($c) ?></option>
        <?php endforeach; ?>
      </select>
      <button class="btn" type="submit">Buscar</button>
    </form>

    <p class="resultado"><?= count($encontrados) ?> serviço(s) encontrado(s)</p>

    <?php if (count($encontrados) === 0): ?>
      <p class="vazio">Nenhum serviço encontrado. Tente outra palavra.</p>
    <?php else: ?>
      <div class="grade">
        <?php foreach ($encontrados as $s): ?>
          <article class="servico">
            <span class="categoria"><?= e($s['categoria']) ?></span>
            <h3><?= e($s['nome']) ?></h3>
            <p><?= e($s['descricao']) ?></p>
            <p class="preco"><?= formatarPreco($s['preco']) ?></p>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
</main>

<?php require 'rodape.php'; ?>
