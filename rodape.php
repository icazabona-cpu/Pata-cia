<?php
// rodape.php — a parte de BAIXO, igual em todas as páginas
?>
    <footer class="rodape">
        <div class="container">
            <p><strong><?= e($nomeLoja) ?></strong> · Rua das Flores, 120 · São Paulo/SP · <?= e($telefone) ?></p>
            <p>&copy; <?= date('Y') ?> <?= e($nomeLoja) ?>. Todos os direitos reservados.</p>
        </div>
    </footer>
    <script src="script.js"></script>
</body>
</html>
