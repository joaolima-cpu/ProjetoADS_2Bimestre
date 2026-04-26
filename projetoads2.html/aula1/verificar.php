<?php
$ano = $_POST['ano'];
$idade = 2026 - $ano;

if ($idade>= 18) {
    echo "Acesso liberado.";
} else {
    echo "Acesso negado.";
}
?>