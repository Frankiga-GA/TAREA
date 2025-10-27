<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Lista de Superhéroes</title>
  <style>
    body {
      font-family: 'Arial', sans-serif;
      background-color: #f4f4f9;
      margin: 0;
      padding: 0;
      color: #333;
    }

    page {
      display: block;
      background-color: #fff;
      padding: 15mm;
      border-radius: 8px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }

    page_header {
      text-align: center;
      font-size: 12px;
      font-weight: bold;
      color: #34495e;
    }

    page_footer {
      text-align: center;
      font-size: 10px;
      color: #95a5a6;
      padding: 10px 0;
      background-color: #ecf0f1;
    }

    h1 {
      text-align: center;
      color: #2c3e50;
      font-size: 28px;
      margin-bottom: 20px;
    }

    .tabla {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
    }

    th, td {
      padding: 12px;
      text-align: left;
      border: 1px solid #ddd;
      font-size: 14px;
    }

    th {
      background-color: #3498db;
      color: white;
      font-weight: bold;
    }

    td {
      background-color: #fff;
    }

    tr:nth-child(even) td {
      background-color: #f9f9f9;
    }

    tr:hover td {
      background-color: #f1f1f1;
      cursor: pointer;
    }

    .bg-primary {
      background-color: #3498db;
      color: white;
    }
  </style>
</head>
<body>
  <page backtop="7mm" backbottom="7mm">
    <page_header>
      Página [[page_cu]] de [[page_nb]]
    </page_header>

    <page_footer>
      Lista de Superhéroes
    </page_footer>

    <h1>Lista de Superhéroes</h1>
    <table class="tabla">
      <colgroup>
        <col style="width:5%;">
        <col style="width:25%;">
        <col style="width:30%;">
        <col style="width:20%;">
        <col style="width:20%;">
      </colgroup>
      <thead>
        <tr class="bg-primary">
          <th>ID</th>
          <th>Nombre</th>
          <th>Alias</th>
          <th>Casa</th>
          <th>Bando</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($rows as $row): ?>
          <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['superhero_name'] ?></td>
            <td><?= $row['full_name'] ?></td>
            <td><?= $row['publisher_name'] ?></td>
            <td><?= $row['alignment'] ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </page>
</body>
</html>
