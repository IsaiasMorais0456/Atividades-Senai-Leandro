<?php
session_start();

// Verifica se o usuário está autenticado
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $_POST['usuario'] ?? '';
    $senha = $_POST['senha'] ?? '';
    
    // Verifica se as credenciais estão corretas
    if ($usuario == 'admin' && $senha == '123456') {
        $_SESSION['usuario'] = $usuario;
        echo 'Bem-Vindo';
        
    } else {
        echo 'Erro caraio';
        $erro = "Credenciais incorretas!";
    }
}
?>