<?php
// ETAPA 7: abra esta página UMA vez para gerar o hash da senha.
// Cole o texto que aparecer (começa com $2y$) no dados.php.
echo password_hash('senha123', PASSWORD_DEFAULT);
