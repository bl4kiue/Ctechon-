
<?php
require_once 'conexao.php';

// Recebe os dados do formulario
$nome = trim($_POST['nome'] ?? '');
$descricao = trim($_POST['descricao'] ?? '');
$preco = $_POST['preco'] ?? '';
$imagem = trim($_POST['imagem'] ?? '');

// Verifica se os campos obrigatorios estao preenchidos
if ($nome == '' || $descricao == '' || $preco == '') {
    echo "Preencha todos os campos obrigatórios!";
    exit;
}

// Verifica se o preço é válido
if (!is_numeric($preco) || $preco <= 0) {
    echo "Digite um preço válido!";
    exit;
}

// cadastro do produto no banco de dados
$sql = "INSERT INTO produtos (nome, descricao, preco, imagem)
        VALUES (:nome, :descricao, :preco, :imagem)";

$consulta = $conexao->prepare($sql);

// Liga os dados  SQL
$consulta->bindValue(':nome', $nome);
$consulta->bindValue(':descricao', $descricao);
$consulta->bindValue(':preco', $preco);
$consulta->bindValue(':imagem', $imagem);

$consulta->execute();

echo "Produto cadastrado com sucesso!";
?>
