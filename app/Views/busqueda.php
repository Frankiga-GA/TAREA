<!DOCTYPE html>
<html>
<head>
    <title>Búsqueda de Superhéroes</title>
</head>
<body>
    <h1>Buscar Superhéroe</h1>

    <form method="get" action="<?= base_url('/busqueda') ?>">
        <input type="text" name="q" placeholder="Escribe el nombre" value="<?= esc($search) ?>" required>
        <button type="submit">Buscar</button>
    </form>

    <?php if ($search): ?>
        <h2>Resultados para "<?= esc($search) ?>"</h2>

        <?php if (count($rows) > 0): ?>
            <table border="1" cellpadding="5" cellspacing="0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Nombre Completo</th>
                        <th>Publisher</th>
                        <th>Alineación</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rows as $row): ?>
                        <tr>
                            <td><?= esc($row['id']) ?></td>
                            <td><?= esc($row['superhero_name']) ?></td>
                            <td><?= esc($row['full_name']) ?></td>
                            <td><?= esc($row['publisher_name'] ?? '') ?></td>
                            <td><?= esc($row['alignment'] ?? '') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <form method="post" action="<?= base_url('/busqueda/pdf') ?>">
                <input type="hidden" name="q" value="<?= esc($search) ?>">
                <button type="submit">Descargar PDF</button>
            </form>

        <?php else: ?>
            <p>No se encontraron resultados.</p>
        <?php endif; ?>
    <?php endif; ?>
</body>
</html>
