<?php
$conn = new mysqli("localhost", "root", "", "entreprise");
if ($conn->connect_error) {
    die("Erreur : " . $conn->connect_error);
}
?>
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
    <input type="number" name="PU" class="form-control" required>
  </div>
  <div class="mb-3">
    <label class="form-label">PT</label>
    <input type="number" name="PT" class="form-control" required>
  </div>


  <button type="submit" class="btn btn-primary w-100">Enregistrer</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $type = $_POST['type'];
    $produit = $_POST['produit'];
    $quantite = $_POST['quantite'];

    $sql = "INSERT INTO transactions (type, produit, quantite) VALUES ('$type', '$produit', '$quantite')";
    $conn->query($sql);
}
?>
<?php
$result = $conn->query("SELECT * FROM transactions ORDER BY date DESC");
?>

<div class="card p-4 shadow-sm">
  <h4 class="mb-3">Historique des Transactions</h4>
  <table class="table table-striped">
    <thead>
      <tr>
        <th>ID</th>
        <th>Type</th>
        <th>Produit</th>
        <th>Quantité</th>
        <th>Date</th>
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
        </tr>
      <?php } ?>
    </tbody>
  </table>
</div>
