<?php

include "../infra/conexao.php";

$prato = $_POST["prato"];
$preco = $_POST["preco"];

$sql = "INSERT INTO usuarios (prato,preco) VALUES ('$prato','$preco')";

mysqli_query($conexao, $sql);

header("Location: ../index.php");
?>