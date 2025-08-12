<?php

if (isset($_POST['nome']) && (isset($_POST['nome']))){
    $nome = $_POST['nome'];
    $idade = $_POST['idade'];
    echo "Olá, {$nome}, você tem {$idade} anos";
}
?>