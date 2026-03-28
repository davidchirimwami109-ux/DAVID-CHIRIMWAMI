<?php
require_once __DIR__ . '/../model/Transaction.php';

class TransactionController {
    private $transaction;

    public function __construct() {
        $this->transaction = new Transaction();
    }

    public function index() {
        $result = $this->transaction->getAll();
        include __DIR__ . '/../view/transactions.php';
    }

    public function store() {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $type = $_POST['type'];
            $produit = $_POST['produit'];
            $quantite = $_POST['quantite'];
            $this->transaction->add($type, $produit, $quantite);
        }
        $this->index();
    }

    public function bonEntree() {
        $result = $this->transaction->getEntrees();
        include __DIR__ . '/../view/bon_entree.php';
    }

    public function bonSortie() {
        $result = $this->transaction->getSorties();
        include __DIR__ . '/../view/bon_sortie.php';
    }

    public function etatSorties() {
        $result = $this->transaction->getSorties();
        include __DIR__ . '/../view/etat_sorties.php';
    }

    public function bonCommande() {
        $result = $this->transaction->getAll();
        include __DIR__ . '/../view/bon_commande.php';
    }
}
?>