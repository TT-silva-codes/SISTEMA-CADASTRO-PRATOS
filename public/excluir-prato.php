<?php

include "../infra/conexao.php";

$id = $_GET["id"];
$sql = "SELECT * FROM pratos WHERE id = $id";
$resultado = mysqli_query($conexao, $sql );

$prato =mysqli_fetch_assoc($resultado);

include "../infra/conexao.php";
$id = $_GET["id"];
$sql = "DELETE FROM pratos WHERE id=$id";
mysqli_query($conexao,$sql);
header("Location: ../index.php");
?>