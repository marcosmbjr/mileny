<?php

require 'conexao.php';

$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $nome = $_POST['nome'];
    $cpf = $_POST['cpf'];
    $endereco = $_POST['endereco'];
    $cidade = $_POST['cidade'];
    $bairro = $_POST['bairro'];

   
    $sql = "INSERT INTO clientes (nome, cpf, endereco, cidade, bairro) VALUES (?, ?, ?, ?, ?)";

    try {        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nome, $cpf, $endereco, $cidade, $bairro]);
        
        $mensagem = "<div class='mensagem-sucesso'>Cliente $nome cadastrado com sucesso!</div>";
    } catch (PDOException $e) {
        if ($e->getCode() == '23000') { 
            $mensagem = "<div class='mensagem-erro'>Erro: O CPF $cpf já está cadastrado.</div>";
        } else {
            $mensagem = "<div class='mensagem-erro'>Erro ao cadastrar: " . $e->getMessage() . "</div>";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Cliente - Imobiliária (PDO)</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <div class="container">
        <h2>Cadastro de Cliente (PDO)</h2>
        
        <?php echo $mensagem; ?>
        
        <form method="POST" action="cadastro_cliente.php">
            <label for="nome">Nome:</label>
            <input type="text" id="nome" name="nome" required>

            <label for="cpf">CPF (ex: 000.000.000-00):</label>
            <input type="text" id="cpf" name="cpf" required>

            <label for="endereco">Endereço:</label>
            <input type="text" id="endereco" name="endereco">

            <label for="cidade">Cidade:</label>
            <input type="text" id="cidade" name="cidade">
            
            <label for="bairro">Bairro:</label>
            <input type="text" id="bairro" name="bairro">

            <button type="submit">Cadastrar Cliente</button>
        </form>
        <p style="text-align: center; margin-top: 20px;"><a href="cadastro_imovel.php">Ir para Cadastro de Imóvel</a></p>
    </div>
</body>
</html>