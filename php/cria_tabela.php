<?php

// Conecta banco de dads
require_once 'conexao.php';

// Comando SQL para criar a tabela
$sql = "CREATE TABLE IF NOT EXISTS produtos (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nome TEXT NOT NULL,
    descricao TEXT,
    preco REAL NOT NULL,
    imagem TEXT
)";


$conexao->exec($sql);

echo "Tabela de produtos foi criada com sucesso!";

?>