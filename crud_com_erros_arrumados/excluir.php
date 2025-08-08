<?php
// Exclusão com risco de SQL Injection e sem confirmação
include("conexao.php");

$id = $_GET["id"];
$sql = "DELETE FROM usuarios WHERE id = $id";
mysqli_query($conn, $sql);

header("Location: index.php");
?>

// Arquivo: /excluir.php
//
// Erro: Exclusão sem confirmação e sem validação do ID.
// Implicação: Usuários podem excluir registros sem querer, resultando em perda de dados.