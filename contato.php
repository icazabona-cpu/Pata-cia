<?php
// ================================================================
// contato.php — lógica primeiro, HTML depois
// ================================================================
require_once 'dados.php';
require_once 'funcoes.php';

$erros = [];
$nome = $email = $mensagem = '';
$assunto = 'Dúvida';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $assunto = $_POST['assunto'] ?? 'Dúvida';
    $mensagem = trim($_POST['mensagem'] ?? '');

    if ($nome === '') {
        $erros[] = 'Informe seu nome.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erros[] = 'Informe um e-mail válido.';
    }
    if (mb_strlen($mensagem) < 10) {
        $erros[] = 'Escreva uma mensagem com pelo menos 10 caracteres.';
    }

    if (count($erros) === 0) {
        $mensagens = lerJson('dados/mensagens.json');
        $mensagens[] = [
            'nome' => $nome,
            'email' => $email,
            'assunto' => $assunto,
            'mensagem' => $mensagem,
            'data' => date('d/m/Y H:i'),
        ];
        salvarJson('dados/mensagens.json', $mensagens);
        header('Location: contato.php?enviado=' . urlencode($nome));
        exit;
    }
}

// ETAPA 8: o CEP vira endereço pela ViaCEP.
$cep = preg_replace('/\D/', '', $_GET['cep'] ?? '');
$endereco = null;
$erroCep = '';
if ($cep !== '') {
    if (strlen($cep) !== 8) {
        $erroCep = 'CEP não encontrado: ele precisa ter 8 números.';
    } else {
        $endereco = buscarJson('https://viacep.com.br/ws/' . $cep . '/json/');
        if ($endereco === null || isset($endereco['erro'])) {
            $endereco = null;
            $erroCep = 'CEP não encontrado.';
        }
    }
}

$titulo = 'Contato';
require 'cabecalho.php';

$rua = $endereco['logradouro'] ?? '';
$bairro = $endereco['bairro'] ?? '';
$cidade = '';
if (isset($endereco['localidade'])) {
    $cidade = $endereco['localidade'] . '/' . ($endereco['uf'] ?? '');
}
?>

<main class="container secao">
    <h1>Fale conosco</h1>

    <?php if (isset($_GET['enviado'])): ?>
      <div class="alerta sucesso">Obrigado, <?= e($_GET['enviado']) ?>! Respondemos em até 1 dia útil.</div>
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

    <div class="colunas">
      <form class="cartao" method="post" action="contato.php">
        <h2>Envie uma mensagem</h2>
        <label>Nome <input type="text" name="nome" value="<?= e($nome) ?>"></label>
        <label>E-mail <input type="text" name="email" value="<?= e($email) ?>"></label>
        <label>Assunto
          <select name="assunto">
            <?php foreach (['Dúvida', 'Orçamento', 'Elogio', 'Reclamação'] as $opcao): ?>
              <option <?= $opcao === $assunto ? 'selected' : '' ?>><?= e($opcao) ?></option>
            <?php endforeach; ?>
          </select>
        </label>
        <label>Mensagem <textarea name="mensagem" rows="5"><?= e($mensagem) ?></textarea></label>
        <button class="btn" type="submit">Enviar mensagem</button>
      </form>

      <form class="cartao" method="get" action="contato.php">
        <h2>Leva e traz</h2>
        <p class="muted">Buscamos seu pet em casa. Digite o CEP para conferir o endereço.</p>
        <div class="linha-dia">
          <label>CEP <input type="text" name="cep" value="<?= e($cep) ?>" placeholder="00000-000"></label>
          <button class="btn secundario" type="submit">Buscar endereço</button>
        </div>
        <?php if ($erroCep !== ''): ?>
          <p class="alerta erro"><?= e($erroCep) ?></p>
        <?php endif; ?>
        <label>Rua <input type="text" name="rua" value="<?= e($rua) ?>" readonly></label>
        <label>Bairro <input type="text" name="bairro" value="<?= e($bairro) ?>" readonly></label>
        <label>Cidade <input type="text" name="cidade" value="<?= e($cidade) ?>" readonly></label>
      </form>
    </div>
</main>

<?php require 'rodape.php'; ?>
