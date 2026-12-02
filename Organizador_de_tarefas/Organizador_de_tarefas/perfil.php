
<?php
require "proteger.php";
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Meu Perfil</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <h1>Meu Perfil</h1>
    <p>Informações da sua conta.</p>

    <button class="botao-tema" onclick="trocarTema()">
        🌙 / ☀️ Trocar tema
    </button>
</header>

<main>

    <section class="formulario">

        <h2>Dados do usuário</h2>

        <p>
            <strong>Nome:</strong>
            <?php echo htmlspecialchars($_SESSION["usuario_nome"]); ?>
        </p>

        <br>

        <a href="index.php">Voltar para minhas tarefas</a>

        <br><br>

        <a href="logout.php">Sair da conta</a>

    </section>

</main>

<script src="tema.js"></script>

</body>
</html>
