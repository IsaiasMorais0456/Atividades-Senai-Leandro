<?php
session_start();

if(!isset($_SESSION['produtos'])) {
    $_SESSION['produtos'] = array();
}


?>

<form method='POST' action='lista.php'>    
    Nome do produto: <input type="text" name="nome" placeholder='coco'>
    Preço: <input type="number" name="preco" placeholder='1231645 reais'>
    Quantidade: <input type="number" name="quantidade" placeholder='1'>
    <input type="submit" value="Cadastrar">
</form>

