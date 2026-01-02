<?php
require_once 'Class.php';

$dbname = "test";
$username = "root";
$password = "";

$db = new DatabaseHandler($dbname, $username, $password);

// Récupérer toutes les tables
$tables = $db->getTables();

echo "<pre>Tables disponibles:\n";
var_dump($tables);
echo "</pre>";

// Boucle sur toutes les tables et exporte leur contenu
foreach ($tables as $table) {
    $data = $db->exportTable2($table);
    echo "<pre>Table: $table\n";
    var_dump($data);
    echo "</pre>";
}

// Exemple : accès direct aux colonnes globales
// Si la table 'users' a une colonne 'id', tu peux faire:
if (isset($id)) {
    echo "<pre>Valeurs de id dans toutes les tables:\n";
    var_dump($id);
    echo "</pre>";
}

$db->closeConnection();

