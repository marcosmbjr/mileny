<?php

require 'conexao.php';

$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $tipo = $_POST['tipo'];
    $finalidade = $_POST['finalidade'];
    $localizacao = $_POST['localizacao'];
    $area_construida = empty($_POST['area_construida']) ? null : (float)$_POST['area_construida'];
    $area_terreno = empty($_POST['area_terreno']) ? null : (float)$_POST['area_terreno'];
    $quartos = empty($_POST['quartos']) ? null : (int)$_POST['quartos'];
    $banheiros = empty($_POST['banheiros']) ? null : (int)$_POST['banheiros'];
    $garagens = empty($_POST['garagens']) ? null : (int)$_POST['garagens'];
    $descricao = $_POST['descricao'];

    
    $sql = "INSERT INTO imoveis (tipo, finalidade, localizacao, area_construida, area_terreno, quartos, banheiros, garagens, descricao) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

    try {
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $tipo, 
            $finalidade, 
            $localizacao, 
            $area_construida, 
            $area_terreno, 
            $quartos, 
            $banheiros, 
            $garagens, 
            $descricao
        ]);
        
        $mensagem = "<div class='mensagem-sucesso'>Imóvel de $tipo (Finalidade: $finalidade) cadastrado com sucesso!</div>";
    } catch (PDOException $e) {
        $mensagem = "<div class='mensagem-erro'>Erro ao cadastrar imóvel: " . $e->getMessage() . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Imóvel - Imobiliária</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <div class="container">
        <h2>Cadastro de Imóvel</h2>
        
        <?php echo $mensagem; ?>
        
        <form method="POST" action="cadastro_imovel.php">
            
            <label for="tipo">Tipo de imóvel:</label>
            <select id="tipo" name="tipo" required>
                <option value="">Selecione</option>
                <option value="Casa">Casa</option>
                <option value="Apartamento">Apartamento</option>
                <option value="Terreno">Terreno</option>
                <option value="Kitnet">Kitnet</option>
                <option value="Comercial">Comercial</option>
            </select>

            <label for="finalidade">Finalidade:</label>
            <select id="finalidade" name="finalidade" required>
                <option value="">Selecione</option>
                <option value="Venda">Venda</option>
                <option value="Aluguel">Aluguel</option>
            </select>

            <label for="localizacao">Localização (Endereço, bairro, etc.):</label>
            <input type="text" id="localizacao" name="localizacao" required>

            <label for="area_construida">Área Construída (m²):</label>
            <input type="text" id="area_construida" name="area_construida">

            <label for="area_terreno">Área do Terreno (m²):</label>
            <input type="text" id="area_terreno" name="area_terreno">

            <label for="quartos">Quantidade de Quartos:</label>
            <input type="number" id="quartos" name="quartos" min="0">

            <label for="banheiros">Quantidade de Banheiros:</label>
            <input type="number" id="banheiros" name="banheiros" min="0">

            <label for="garagens">Quantidade de Vagas de Garagem:</label>
            <input type="number" id="garagens" name="garagens" min="0">

            <label for="descricao">Descrição:</label>
            <textarea id="descricao" name="descricao" rows="5"></textarea>

            <button type="submit">Cadastrar Imóvel</button>
        </form>
        <p style="text-align: center; margin-top: 20px;"><a href="cadastro_cliente.php">Ir para Cadastro de Cliente</a></p>
    </div>
</body>
</html>