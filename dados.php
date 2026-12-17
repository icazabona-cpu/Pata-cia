<?php
// =============================================================
// dados.php — as informações da loja ficam AQUI, uma vez só.
// Todas as páginas usam este arquivo (pelo cabecalho.php).
// =============================================================

// ETAPA 1: variáveis da loja
$nomeLoja = 'Patas & Cia';
$telefone = '(11) 4002-8922';
$anoFundacao = 2015;

// ETAPA 3: lista de serviços. O preço é NÚMERO (sem "R$").
$servicos = [
    ['nome' => 'Banho', 'categoria' => 'Higiene', 'preco' => 45, 'descricao' => 'Shampoo neutro, secagem e perfume suave.'],
    ['nome' => 'Tosa higiênica', 'categoria' => 'Higiene', 'preco' => 35, 'descricao' => 'Aparo de patas, barriga e região íntima.'],
    ['nome' => 'Banho e tosa completa', 'categoria' => 'Higiene', 'preco' => 90, 'descricao' => 'Banho completo com tosa na tesoura ou máquina.'],
    ['nome' => 'Consulta veterinária', 'categoria' => 'Saúde', 'preco' => 150, 'descricao' => 'Avaliação completa com médica veterinária.'],
    ['nome' => 'Vacinação', 'categoria' => 'Saúde', 'preco' => 80, 'descricao' => 'Vacinas importadas com carteirinha digital.'],
    ['nome' => 'Hotelzinho (diária)', 'categoria' => 'Hospedagem', 'preco' => 70, 'descricao' => 'Espaço climatizado, passeios e câmeras ao vivo.'],
];

// ETAPA 7: usuários da área restrita.
// Guardamos o HASH da senha (feito pelo gerar-hash.php), nunca a senha.
// Senha deste usuário: senha123
$usuarios = [
    'admin@patasecia.com' => [
        'nome' => 'Administrador',
        'hash' => '$2y$12$my0GL.OIxTi0ba30tqPcO.UW0SrWNmjtwmYQotZ4rw0tWfIjqwDJy',
    ],
];

// ETAPA 10: WhatsApp da loja, só números: 55 (Brasil) + DDD + número
$whatsapp = '5511940028922';
