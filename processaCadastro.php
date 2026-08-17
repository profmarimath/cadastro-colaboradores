<?php

$nome = htmlspecialchars($_POST["nome12"] ?? "");
$idade = htmlspecialchars($_POST["idade34"] ?? "");
$profissao = htmlspecialchars($_POST["profissao56"] ?? "");
$salario = htmlspecialchars($_POST["salario78"] ?? "");
$experiencia = htmlspecialchars($_POST["experiencia90"] ?? "");

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Confirmação do cadastro</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>

    <main class="container">
        <h1>Cadastro recebido!</h1>

        <p><strong>Nome completo:</strong> <?php echo $nome; ?></p>
        <p><strong>Idade:</strong> <?php echo $idade; ?> anos</p>
        <p><strong>Profissão:</strong> <?php echo $profissao; ?></p>
        <p><strong>Salário pretendido:</strong> R$ <?php echo $salario; ?></p>
        <p>
            <strong>Experiência anterior:</strong><br>
            <?php echo nl2br($experiencia); ?>
        </p>

        <p>
            Olá, <?php echo $nome; ?>! Recebemos seu cadastro para a profissão
            de <?php echo $profissao; ?>. Sua experiência foi registrada com sucesso.
        </p>

        <a href="cadastro.html">Voltar ao formulário</a>
    </main>

</body>
</html>