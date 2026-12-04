<?php

header('Content-Type: application/json');

require_once 'conexao.php';

// Buscando todos os produtos do banco
$sql = "SELECT * FROM produtos";

$consulta = $conexao->prepare($sql);
$consulta->execute();

// Guardando os produtos encontrados
$produtos = $consulta->fetchAll(PDO::FETCH_ASSOC);

// Transformando os produtos em JSON
echo json_encode($produtos);
?>