
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Chamados - LogiTech</title>
</head>
<body>

    <h1>Lista de Chamados</h1>

    <?php if ($mensagem): ?>
        <p><?= htmlspecialchars($mensagem) ?></p>
    <?php endif; ?>

    <a href="?url=chamado/criar">+ Novo Chamado</a>

    <ul>
        <?php foreach ($chamados as $c): ?>
            <li>
                <strong>#<?= $c['id'] ?> - <?= htmlspecialchars($c['titulo']) ?></strong>

                [<?= $c['prioridade'] ?> | <?= $c['status'] ?>]

                <a href="?url=chamado/editar/<?= $c['id'] ?>">Editar</a>

                <form action="?url=chamado/excluir" method="POST" style="display:inline;">
                    <input type="hidden" name="id" value="<?= $c['id'] ?>">
                    <button type="submit">Excluir</button>
                </form>
            </li>
        <?php endforeach; ?>
    </ul>

</body>
</html>
