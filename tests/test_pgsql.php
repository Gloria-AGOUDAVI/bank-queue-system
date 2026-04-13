<?php
try {
    $pdo = new PDO("pgsql:host=127.0.0.1;port=5433;dbname=bank_queue", "adm_rdv", "1234");
    echo "Connexion PostgreSQL OK !";
} catch (PDOException $e) {
    echo "Erreur : ".$e->getMessage();
}