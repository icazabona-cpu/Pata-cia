<?php
// ===========================================================
// funcoes.php — ferramentas que qualquer página pode usar.
// Uma função recebe valores, faz um trabalho e devolve
// o resultado com return.
// ===========================================================

// Se o PHP da máquina não tiver a extensão mbstring, estas
// funções garantem que "PREÇO" e a contagem de letras funcionem.
if (!function_exists('mb_strtolower')) {
    function mb_strtolower($texto, $encoding = 'UTF-8') {
        $acentos = ['Á' => 'á', 'À' => 'à', 'Â' => 'â', 'Ã' => 'ã', 'É' => 'é', 'Ê' => 'ê', 'Í' => 'í', 'Ó' => 'ó', 'Ô' => 'ô', 'Õ' => 'õ', 'Ú' => 'ú', 'Ç' => 'ç'];
        return strtr(strtolower($texto), $acentos);
    }
}
if (!function_exists('mb_strlen')) {
    function mb_strlen($texto, $encoding = 'UTF-8') {
        return preg_match_all('/./u', $texto);
    }
}

// ETAPA 3: transforma 45 em "R$ 45,00".
function formatarPreco($valor) {
    return 'R$ ' . number_format($valor, 2, ',', '.');
}

// ETAPA 3: horários de atendimento, das 08:00 às 17:00.
function horariosDoDia() {
    $lista = [];
    for ($hora = 8; $hora <= 17; $hora++) {
        $lista[] = str_pad($hora, 2, '0', STR_PAD_LEFT) . ':00';
    }
    return $lista;
}

// ETAPA 5: "e" de escapar. Troca < > " & por códigos seguros,
// assim o HTML que alguém digitar aparece como TEXTO (proteção XSS).
function e($texto) {
    return htmlspecialchars($texto ?? '', ENT_QUOTES, 'UTF-8');
}

// ETAPA 6: lê uma lista guardada num arquivo JSON.
// Se o arquivo ainda não existe, devolve uma lista vazia [].
function lerJson($arquivo) {
    $caminho = __DIR__ . '/' . $arquivo;
    if (!file_exists($caminho)) {
        return [];
    }
    $lista = json_decode(file_get_contents($caminho), true);
    return is_array($lista) ? $lista : [];
}

// ETAPA 6: grava a lista inteira no arquivo (cria a pasta se precisar).
function salvarJson($arquivo, $lista) {
    $pasta = __DIR__ . '/dados';
    if (!is_dir($pasta)) {
        mkdir($pasta);
    }
    file_put_contents(
        __DIR__ . '/' . $arquivo,
        json_encode($lista, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
    );
}

// ETAPA 8: busca um endereço na internet e devolve um array (ou null se falhar).
// O @ esconde o aviso do PHP quando a internet falha; nós tratamos o false.
function buscarJson($url) {
    $resposta = @file_get_contents($url);
    if ($resposta === false) {
        return null;
    }
    $dados = json_decode($resposta, true);
    return is_array($dados) ? $dados : null;
}

// ETAPA 9: "2026-11-20" vira "20/11/2026".
function dataBR($data) {
    $momento = strtotime($data);
    if ($momento === false) {
        return $data;
    }
    return date('d/m/Y', $momento);
}

// ETAPA 10: texto do menu da Mel (\n = quebra de linha).
function menuBot() {
    return "Olá! Eu sou a Mel, assistente virtual da Patas & Cia. Digite:\n1 - Horários\n2 - Preços\n3 - Endereço\n4 - Agendar";
}

// ETAPA 10: o "cérebro" da Mel. Recebe a mensagem e devolve a resposta.
function responder($mensagem, $servicos) {
    $texto = mb_strtolower(trim($mensagem));

    if ($texto === '1' || str_contains($texto, 'horário') || str_contains($texto, 'horario')) {
        return 'Funcionamos de segunda a sábado, das 8h às 18h.';
    }

    if ($texto === '2' || str_contains($texto, 'preço') || str_contains($texto, 'preco') || str_contains($texto, 'valor')) {
        $linhas = [];
        foreach ($servicos as $s) {
            $linhas[] = $s['nome'] . ': ' . formatarPreco($s['preco']);
        }
        return "Nossos preços:\n" . implode("\n", $linhas);
    }

    if ($texto === '3' || str_contains($texto, 'endereço') || str_contains($texto, 'endereco') || str_contains($texto, 'onde')) {
        return 'Estamos na Rua das Flores, 120, São Paulo/SP.';
    }

    if ($texto === '4' || str_contains($texto, 'agendar') || str_contains($texto, 'marcar')) {
        return 'Para agendar, acesse a página Agendar no menu. É rapidinho!';
    }

    return "Desculpe, não entendi.\n" . menuBot();
}
