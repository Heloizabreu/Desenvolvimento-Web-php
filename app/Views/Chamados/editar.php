
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Editar Chamado</title>
</head>
<body>

    <h1>Editar Chamado</h1>

    <?php if (!empty($erros)): ?>
        <?php foreach ($erros as $erro): ?>
            <p style="color: red;">
                <?= htmlspecialchars($erro) ?>
            </p>
        <?php endforeach; ?>
    <?php endif; ?>

    <form action="?url=chamado/atualizar" method="POST">

        <input type="hidden" name="id" value="<?= $chamado['id'] ?>">

        <label>Título:</label><br>
        <input type="text" name="titulo"
            value="<?= htmlspecialchars($dadosAntigos['titulo'] ?? $chamado['titulo']) ?>">
        <br><br>

        <label>Descrição:</label><br>
        <textarea name="descricao"><?= htmlspecialchars($dadosAntigos['descricao'] ?? $chamado['descricao']) ?></textarea>
        <br><br>

        <label>Prioridade:</label><br>
        <select name="prioridade">
            <?php foreach (['Baixa', 'Media', 'Alta'] as $p): ?>
                <option value="<?= $p ?>"
                    <?= ($dadosAntigos['prioridade'] ?? $chamado['prioridade']) === $p ? 'selected' : '' ?>>
                    <?= $p ?>
                </option>
            <?php endforeach; ?>
        </select>
        <br><br>

        <label>Status:</label><br>
        <select name="status">
            <?php foreach (['Aberto', 'Em Andamento', 'Concluido'] as $s): ?>
                <option value="<?= $s ?>"
                    <?= ($dadosAntigos['status'] ?? $chamado['status']) === $s ? 'selected' : '' ?>>
                    <?= $s ?>
                </option>
            <?php endforeach; ?>
        </select>
        <br><br>

        <button type="submit">Atualizar Chamado</button>

    </form>

</body>
</html>
