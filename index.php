<?php
include "infra/conexao.php";

$usuarios = mysqli_query($conexao, "SELECT * FROM `user` ORDER BY nome");

if (isset($_GET["usuario"]) && $_GET["usuario"] !== "") {
    $usuario_id = (int) $_GET["usuario"];

    $stmt = mysqli_prepare(
        $conexao,
        "SELECT pratos.id, pratos.nome, pratos.decricao, pratos.preco, `user`.nome AS usuario_nome
         FROM pratos
         INNER JOIN `user` ON pratos.id_user = `user`.id
         WHERE pratos.id_user = ?
         ORDER BY pratos.id DESC"
    );

    mysqli_stmt_bind_param($stmt, "i", $usuario_id);
    mysqli_stmt_execute($stmt);
    $pratos = mysqli_stmt_get_result($stmt);
} else {
    $pratos = mysqli_query(
        $conexao,
        "SELECT pratos.id, pratos.nome, pratos.decricao, pratos.preco, `user`.nome AS usuario_nome
         FROM pratos
         INNER JOIN `user` ON pratos.id_user = `user`.id
         ORDER BY pratos.id DESC"
    );
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD - Restaurante</title>
    <link rel="stylesheet" href="style/styles.css">
</head>
<body>
    <header>
        <h1>CRUD - Restaurante</h1>
    </header>
    <main>
        <h2>Adicione um novo usuário!</h2>
        <form action="public/cadastrar_usuario.php" method="POST">
            <label for="nome">Nome:</label>
            <input type="text" name="nome" id="nome" required>
            <br>
            <label for="email">E-mail:</label>
            <input type="email" name="email" id="email" required>
            <br>
            <button type="submit">Cadastrar Usuário</button>
        </form>

        <div>
            <h2>Adicione um novo prato!</h2>
            <form action="public/cadastrar_prato.php" method="POST">
                <label for="nome_prato">Nome:</label>
                <input type="text" name="nome" id="nome_prato" required>
                <br>
                <label for="decricao">Descrição:</label>
                <input type="text" name="decricao" id="decricao" required>
                <br>
                <label for="preco">Preço:</label>
                <input type="number" name="preco" id="preco" step="0.01" min="0" required>
                <br>
                <label for="id_user">Usuário responsável:</label>
                <select name="id_user" id="id_user" required>
                    <option value="">Selecione um usuário</option>
                    <?php while ($usuario = mysqli_fetch_assoc($usuarios)) { ?>
                        <option value="<?php echo $usuario["id"]; ?>">
                            <?php echo htmlspecialchars($usuario["nome"]); ?>
                        </option>
                    <?php } ?>
                </select>
                <br>
                <button type="submit">Cadastrar Prato</button>
            </form>
        </div>

        <div>
            <h2>Filtrar Pratos por Usuário</h2>
            <form action="index.php" method="GET">
                <label for="usuario">Usuário:</label>
                <select name="usuario" id="usuario">
                    <option value="">Todos os usuários</option>
                    <?php
                    $usuarios_filtro = mysqli_query($conexao, "SELECT * FROM `user` ORDER BY nome");
                    while ($usuario_filtro = mysqli_fetch_assoc($usuarios_filtro)) {
                    ?>
                        <option value="<?php echo $usuario_filtro["id"]; ?>" <?php if (isset($_GET["usuario"]) && $_GET["usuario"] == $usuario_filtro["id"]) echo "selected"; ?>>
                            <?php echo htmlspecialchars($usuario_filtro["nome"]); ?>
                        </option>
                    <?php } ?>
                </select>
                <button type="submit">Filtrar</button>
            </form>
        </div>

        <div>
            <h2>Pratos Cadastrados</h2>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Descrição</th>
                    <th>Preço</th>
                    <th>Usuário</th>
                    <th>Ações</th>
                </tr>
                <?php while ($prato = mysqli_fetch_assoc($pratos)) { ?>
                    <tr>
                        <td><?php echo $prato["id"]; ?></td>
                        <td><?php echo htmlspecialchars($prato["nome"]); ?></td>
                        <td><?php echo htmlspecialchars($prato["decricao"]); ?></td>
                        <td>R$ <?php echo number_format($prato["preco"], 2, ",", "."); ?></td>
                        <td><?php echo htmlspecialchars($prato["usuario_nome"]); ?></td>
                        <td>
                            <a href="public/editar.php?id=<?php echo $prato["id"]; ?>">Editar</a>
                            <a href="public/excluir.php?id=<?php echo $prato["id"]; ?>" onclick="return confirm('Deseja realmente excluir este prato?');">Excluir</a>
                        </td>
                    </tr>
                <?php } ?>
            </table>
        </div>
    </main>
    <footer>
    </footer>
</body>
</html>