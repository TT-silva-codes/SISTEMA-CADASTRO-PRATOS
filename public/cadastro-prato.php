<?php

include "../infra/conexao.php";

$prato = $_POST["nome"];
$preco = $_POST["preco"];

$sql = "INSERT INTO usuarios (nome,preco) VALUES ('$nome','$preco')";

mysqli_query($conexao, $sql);

header("Location: ../index.php");
?>