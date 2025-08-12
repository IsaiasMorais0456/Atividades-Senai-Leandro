<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'];
    $preco = floatval($_POST['preco']);
    $qtd = intval($_POST['quantidade']);
    $_SESSION['produtos'][] = array(
        'nome' => $nome,
        'preco' => $preco,
        'quantidade' => $qtd
    );
}
?>

<form method="POST">
    Nome: <input type="text" name="nome" required><br><br>
    Preço: <input type="number" name="preco" step="0.01" required><br><br>
    Quantidade: <input type="number" name="quantidade" required><br><br>
    <input type="submit" value="Adicionar">
</form>

<?php
if (!empty($_SESSION['produtos'])) {
    echo "<h3>Lista de Produtos</h3>";
    echo "<ul>";
    foreach ($_SESSION['produtos'] as $produto) {
        $preco_formatado = number_format($produto['preco'], 2, ',', '.');
        echo "<li>Nome: {$produto['nome']} | Preço: R$ {$preco_formatado} | Quantidade: {$produto['quantidade']}</li>";
    }
    echo "</ul>";
} else {
    echo "<p>Nenhum produto cadastrado.</p>";
}
?>