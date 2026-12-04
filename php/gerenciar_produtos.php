<?php
header('Content-Type: application/json');

require_once 'conexao.php';

// Busca os produtos do banco de dados
$sql = "SELECT * FROM produtos";

$consulta = $conexao->prepare($sql);
$consulta->execute();

$produtos = $consulta->fetchAll(PDO::FETCH_ASSOC);

// Envia os produtos em JSON
echo json_encode($produtos);
?>
