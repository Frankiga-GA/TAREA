<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Reporte de búsqueda: <?= esc($search) ?></title>
    <style>
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #000; padding: 5px; }
        th { background-color: #eee; }
    </style>
</head>
<body>
    <h1>Reporte de búsqueda: "<?= esc($search) ?>"</h1>

    <?php if (count($rows) > 0): ?>
        <table>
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
    <?php else: ?>
        <p>No se encontraron resultados para "<?= esc($search) ?>"</p>
    <?php endif; ?>
</body>
</html>
