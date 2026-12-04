
<?php
require_once 'conexao.php';

// recebe  os dados do formulário
$id = $_POST['id'] ?? '';
$nome = trim($_POST['nome'] ?? '');
$descricao = trim($_POST['descricao'] ?? '');
$preco = $_POST['preco'] ?? '';
$imagem = trim($_POST['imagem'] ?? '');

// verifica os campos obrigatórios
if ($id == '' || $nome == '' || $descricao == '' || $preco == '') {
    echo "Preencha todos os campos obrigatórios!";
    exit;
}

// att o produto no banco
$sql = "UPDATE produtos
        SET nome = :nome,
            descricao = :descricao,
            preco = :preco,
            imagem = :imagem
        WHERE id = :id";

$consulta = $conexao->prepare($sql);

$consulta->bindValue(':nome', $nome);
$consulta->bindValue(':descricao', $descricao);
$consulta->bindValue(':preco', $preco);
$consulta->bindValue(':imagem', $imagem);
$consulta->bindValue(':id', $id);

$consulta->execute();

echo "Produto atualizado com sucesso!";
?>
