<?php // balise PHP obligatoire pour utiliser $result ?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Bon d’Entrée</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <h2 class="text-center mb-4">📥 Bon d’Entrée</h2>
  <table class="table table-bordered">
    <thead>
      <tr>
        <th>ID</th>
        <th>Produit</th>
        <th>Quantité</th>
        <th>Date</th>
      </tr>
    </thead>
    <tbody>
      <?php while($row = $result->fetch_assoc()) { ?>
        <tr>
          <td><?= $row['id'] ?></td>
          <td><?= $row['produit'] ?></td>
          <td><?= $row['quantite'] ?></td>
          <td><?= $row['date'] ?></td>
        </tr>
      <?php } ?>
    </tbody>
  </table>
</div>

</body>
</html>