zzzz<?php
// connexion à la base
$conn = new mysqli("localhost", "root", "", "entreprise");

if ($conn->connect_error) {
    die("Erreur de connexion : " . $conn->connect_error);
}

// ajout d'une transaction
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $type = $_POST['type'];
    $produit = $_POST['produit'];
    $quantite = intval ($_POST['quantite']);
    $PU = floatval( $_POST['PU']);
    $PT = floatval ($_POST['PT']);

    $sql = "INSERT INTO transactions (type, produit, quantite,PU,PT) VALUES ('$type', '$produit', '$quantite', '$PU', '$PT')";
    $conn->query($sql);
}

// récupération des données
$result = $conn->query("SELECT * FROM transactions ORDER BY date DESC");
?>