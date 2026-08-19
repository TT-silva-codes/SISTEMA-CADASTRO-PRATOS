<?php

include "../infra/conexao.php";

$id = $_GET["id"];
$sql = "SELECT * FROM pratos WHERE id = $id";
$resultado = mysqli_query

$prato =mysqli_fetch_assoc($resultado);

?>

<!DOCTYPE html>
<html lang="en">


<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>CRUD - Pratos</title>
<link rel="stylesheet" href="style/styles.css">
</head>

<body>

<header>
    <h1>CRUD - Pratos</h1>
    <header>
        <main> 

    <h2> Editando preço <?php echo $prato ["titulo"]?>!</h2>
    <form action="atualizar.php" method="POST">
            <input type="hidden" name="id" value="<?php echo $prato["id"]?>">

            <label for="titulo">Nome:</label>
            <input type="text" name="titulo" value="<?php echo $prato["titulo"]?>">
            <br>
            <label for="autor">Chefe:</label>
            <input type="text" name="autor" value="<?php echo $prato["autor"]?>">
            <br>
            <label for="ano">Preço:</label>
            <input type="number" name="ano" value="<?php echo $prato["ano"]?>">
            <br>
            <button type="submit">Atualizar</button>
        </form>

    </main>
    <footer>

    </footer>


</body>

</html>

