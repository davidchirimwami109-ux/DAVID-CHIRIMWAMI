<?php
require_once __DIR__ . '/../config/database.php';

class Transaction {
    private $db;

    public function __construct() {
        $this->db = (new Database())->conn;
    }

    public function getAll() {
        return $this->db->query("SELECT * FROM transactions ORDER BY date DESC");
    }

    public function getEntrees() {
        return $this->db->query("SELECT * FROM transactions WHERE type='entrée' ORDER BY date DESC");
    }

    public function getSorties() {
        return $this->db->query("SELECT * FROM transactions WHERE type='sortie' ORDER BY date DESC");
    }

    public function add($type, $produit, $quantite) {
        return $this->db->query("INSERT INTO transactions (type, produit, quantite) VALUES ('$type', '$produit', '$quantite')");
    }
}
?>