<?php
// Connexion à la base
$conn = new mysqli("localhost", "root", "", "entreprise");
if ($conn->connect_error) {
    die("Erreur de connexion : " . $conn->connect_error);
}

// Insertion si formulaire soumis
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $type = $_POST['type'];
    $produit = $_POST['produit'];
    $quantite = $_POST['quantite'];
    $pu = $_POST['pu'];
    $pt = $_POST['pt'];


    $sql = "INSERT INTO transaction (type, produit, quantite, pu,pt) VALUES ('$type', '$produit', '$quantite', '$pu', '$pt')";
    if (!$conn->query($sql)) {
        die("Erreur SQL (insertion) : " . $conn->error);
    }
}

// Récupération des données
$sql = "SELECT * FROM transaction ORDER BY date DESC";
$result = $conn->query($sql);
if (!$result) {
    die("Erreur SQL (sélection) : " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Gestion Entrées/Sorties</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <h2 class="text-center mb-4">GESTION DES ENTREES ET DES SORTIES</h2>

  <!-- Formulaire -->
  <form method="POST" class="card p-4 shadow-sm mb-4">
    <div class="mb-3">
      <label class="form-label">Type</label>
      <select name="type" class="form-select" required>
        <option value="entrée">Entrée</option>
        <option value="sortie">Sortie</option>
      </select>
    </div>
    <div class="mb-3">
      <label class="form-label">Produit</label>
      <input type="text" name="produit" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Quantité</label>
      <input type="number" name="quantite" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Prix unitaire</label>
      <input type="number" name="pu" class="form-control" required>
    </div>
      <label class="form-label">Prix Total</label>
      <input type="number" name="pt" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-primary w-100">Enregistrer</button>
  </form>

  <!-- Tableau -->
  <div class="card p-4 shadow-sm">
    <h4 class="mb-3">Historique des Transactions</h4>
    <table class="table table-striped">
      <thead>
        <tr>
          <th>ID</th>
          <th>Type</th>
          <th>Produit</th>
          <th>Quantité</th>
          <th>Date du movement</th>
          <th> PU</th>
          <th> Pt</th>

        
        </tr>
      </thead>
      <tbody>
        <?php while($row = $result->fetch_assoc()) { ?>
          <tr>
            <td><?= $row['id'] ?></td>
            <td><?= ucfirst($row['type']) ?></td>
            <td><?= $row['produit'] ?></td>
            <td><?= $row['quantite'] ?></td>
            <td><?= $row['date'] ?></td>
            <td><?= $row['pu'] ?></td>
            <td><?= $row['pt'] ?></td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>
</div>

<script>


</script>

</body>
</html>