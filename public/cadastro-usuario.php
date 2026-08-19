<?php

include "../infra/conexao.php";

$email = $_POST["email"];
$user = $_POST["user"];

$sql = "INSERT INTO usuarios (email,user) VALUES ('$email','$user')";

mysqli_query($conexao, $sql);

header("Location: ../index.php");
?>