<?php
// ETAPA 7: tira a "pulseira" e volta para o login.
session_start();
session_destroy();
header('Location: login.php');
exit;
