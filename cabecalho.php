<?php
// ===========================================================================
// cabecalho.php — a parte de CIMA, igual em todas as páginas.
// Cada página define $titulo e depois faz: require 'cabecalho.php';
// ===========================================================================
require_once 'dados.php';
require_once 'funcoes.php';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titulo ?? 'Início') ?> — <?= e($nomeLoja) ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="faixa">Hoje é <?= date('d/m/Y') ?> · Seg a Sáb, 8h às 18h · <?= e($telefone) ?></div>

    <header class="topo">
        <div class="container topo-linha">
            <a class="logo" href="index.php"><span class="logo-marca">P</span><?= e($nomeLoja) ?></a>
            <button class="menu-btn" type="button" aria-label="Abrir menu" aria-expanded="false">Menu</button>
            <nav class="menu">
                <a href="index.php">Início</a>
                <a href="servicos.php">Serviços</a>
                <a href="agendar.php">Agendar</a>
                <a href="contato.php">Contato</a>
                <a href="atendimento.php">Atendimento</a>
                <a href="login.php" class="menu-admin">Área restrita</a>
            </nav>
        </div>
    </header>
