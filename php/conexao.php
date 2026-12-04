<?php
// NOTA: Utilizei SQLlite, pois acho mais tranquilo.

// caminho do amarzenamento do banco de datos
$caminhoBanco = __DIR__ . '/../banco/ctechon.db';

// cria a conexão com sqlLITE
try {
    $conexao = new PDO('sqlite:' . $caminhoBanco);

    // mostra erros do banco de dados
    $conexao->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $erro) {
    echo "Erro ao tentar conectar com o banco de dados: " . $erro->getMessage();
}
?>