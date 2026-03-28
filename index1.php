<?php
// Charger le contrôleur
require_once __DIR__ . '/controller/TransactionController.php';

// Créer une instance du contrôleur
$controller = new TransactionController();

// Vérifier si une action est passée dans l’URL
if (isset($_GET['action'])) {
    $action = $_GET['action'];

    // Vérifier si la méthode existe dans le contrôleur
    if (method_exists($controller, $action)) {
        $controller->$action();
    } else {
        // Si l’action n’existe pas, afficher la page par défaut
        $controller->index();
    }
} else {
    // Si aucune action n’est précisée, afficher la page par défaut
    $controller->index();
}
?>
