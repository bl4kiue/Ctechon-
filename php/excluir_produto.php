<?php
require_once 'conexao.php';

// recebe o ID do produto
$id = $_POST['id'] ?? '';

// verifica se o ID foi informado
if ($id == '') {
    echo "Produto não encontrado!";
    exit;
}

// exclui o produto do banco
$sql = "DELETE FROM produtos WHERE id = :id";

$consulta = $conexao->prepare($sql);
$consulta->bindValue(':id', $id);
$consulta->execute();

echo "Produto excluído com sucesso!";
?>
