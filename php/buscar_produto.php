
<?php
require_once 'conexao.php';

// Recebe o ID do produto
$id = $_GET['id'] ?? '';

// pega o produto no banco
$sql = "SELECT * FROM produtos WHERE id = :id";

$consulta = $conexao->prepare($sql);
$consulta->bindValue(':id', $id);
$consulta->execute();

$produto = $consulta->fetch(PDO::FETCH_ASSOC);

// retorna os dados do produto
echo json_encode($produto);
?>
