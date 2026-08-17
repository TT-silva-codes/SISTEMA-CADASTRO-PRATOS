<?php

include "../infra/conexao.php";

$email = $_POST["email"];
$nome = $_POST["nome"];

$sql = "INSERT INTO usuarios (email,nome) VALUES ('$email','$nome')";

mysqli_query($conexao, $sql);

header("Location: ../index.php");
?>