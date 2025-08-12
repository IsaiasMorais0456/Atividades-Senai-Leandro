<?php

session_start();
if (!isset($_SESSION['carrinho'])) {
    $_SESSION['carrinho'] = array();
}
$id = $_POST['id'] ?? '';
$_SESSION['carrinho'][$id] = array(
    'nome' => $_POST['nome'] ?? '',
    'preco' => $_POST['preco'] ?? '',
    'qtd' => ($_SESSION['carrinho'][$id]['qtd'] ?? 0) + 1
);

?>
<form method="post" action="atividade5.php">
    <input type="number" name="id" value="1">
    <input type="text" name="nome" value="Produto A">
    <input type="number" name="preco" value="29.90">
    <input type="submit" value="Adicionar ao Carrinho">
</form>
<?php

$total = 0;
foreach ($_SESSION['carrinho'] as $item) {
    $subtotal = $item['preco'] * $item['qtd'];
    $total += $subtotal;
    echo "{$item['nome']} - {$item['qtd']} x R$ {$item['preco']} = R$ {$subtotal}<br>";
}
echo "Total: R$ {$total}";

?>