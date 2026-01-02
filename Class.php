<?php
error_reporting(E_ERROR | E_PARSE);
class DatabaseHandler
{
    public $servername = "localhost";
    public $username;
    public $password;
    public $dbname;
    public $verif = true;
    public $connection;
    public $tableList = [];

    // Constructeur
    function __construct($dbname, $username, $password, $servername = "localhost")
    {
        $this->servername = $servername;
        $this->username = $username;
        $this->password = $password;
        $this->dbname = $dbname;

        // Création de la connexion
        $this->connection = new mysqli($this->servername, $this->username, $this->password, $this->dbname);

        // Vérification de la connexion
        if ($this->connection->connect_error) {
            $this->verif = false;
            die("Erreur de connexion à la base de données '$dbname' : " . $this->connection->connect_error);
        } else {
            $this->verif = true;
            $this->connection->set_charset("utf8"); // optionnel
        }
    }

    // Fermer la connexion
    function closeConnection()
    {
        if ($this->connection) {
            $this->connection->close();
        }
    }

    // Récupérer toutes les tables de la base
    function getAllTables()
    {
        if (!$this->verif) return [];

        $this->tableList = [];
        $sql = "SHOW TABLES";
        $result = $this->connection->query($sql);

        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_array()) {
                $this->tableList[] = $row[0];
            }
        }

        return $this->tableList;
    }

    // Générer toutes les variables dynamiques sous forme de tableaux
    function generateVariablesFromTables()
    {
        if (!$this->verif) return;

        $tables = $this->getAllTables();

        foreach ($tables as $table) {
            $resData = $this->connection->query("SELECT * FROM `$table`");
            if ($resData && $resData->num_rows > 0) {
                while ($row = $resData->fetch_assoc()) {
                    foreach ($row as $colName => $value) {
                        // Si la variable n'existe pas, on crée un tableau
                        if (!isset($GLOBALS[$colName])) {
                            $GLOBALS[$colName] = [];
                        }
                        // On ajoute la valeur dans le tableau
                        $GLOBALS[$colName][] = $value;
                    }
                }
            }
        }
    }


    // ---------------------
// Méthode pour insérer un enregistrement
// ---------------------
function insert_sql($table, $data)
{    if (!$this->verif) return false;

    if (empty($table) || empty($data)) {
        return false;
    }

    // Construction de la requête INSERT
    $columns = implode("`, `", array_keys($data));
    $values = implode("', '", array_map([$this->connection, 'real_escape_string'], array_values($data)));
    $sql = "INSERT INTO `$table` (`$columns`) VALUES ('$values')";
    $result = $this->connection->query($sql);
    if ($result) {
        return $this->connection->insert_id; // retourne l'ID inséré
    } else {
        echo "Erreur SQL: " . $this->connection->error;
        return false;
    }
    /*


        $dbname = "test";    // ta base
        $username = "root";  // ton utilisateur
        $password = "";      // ton mot de passe

        

        

        $databaseHandler = new DatabaseHandler($dbname, $username, $password);

        // Données à insérer
        $data = [
            'nom_test' =>  rand(5, 15),
        ];

        // Insérer dans la table nom_test
        $insertedId = $databaseHandler->insert_sql('test2', $data);

        if ($insertedId) {
            echo "Enregistrement inséré avec l'ID : $insertedId";
        } else {
            echo "Échec de l'insertion";
        }

        $databaseHandler->closeConnection();




*/
}


// ---------------------
// Méthode pour mettre à jour un enregistrement
// ---------------------
// ---------------------
// Méthode pour mettre à jour un enregistrement
// ---------------------
function update_sql($table, $data, $where)
{
    if (!$this->verif) return false;

    if (empty($table) || empty($data) || empty($where)) {
        echo "Table, données ou condition WHERE manquante.";
        return false;
    }

    // Construction de la partie SET de la requête
    $setParts = [];
    foreach ($data as $column => $value) {
        $escapedValue = $this->connection->real_escape_string($value);
        $setParts[] = "`$column` = '$escapedValue'";
    }
    $setString = implode(", ", $setParts);

    $sql = "UPDATE `$table` SET $setString WHERE $where";

    $result = $this->connection->query($sql);

    if ($result) {
        return $this->connection->affected_rows; // Nombre de lignes modifiées
    } else {
        echo "Erreur SQL: " . $this->connection->error;
        return false;
    }


    /*


                $databaseHandler = new DatabaseHandler($dbname, $username, $password);

                // Données à mettre à jour
                $data = [
                    'nom_test' =>'exemple_modifie', // Exemple de valeur modifiée
                ];

                // Condition WHERE pour identifier l'enregistrement
                $where = "id_test = 1"; // Modifier le bon id

                // Mise à jour dans la table test2
                $affectedRows = $databaseHandler->update_sql('test2', $data, $where);

                if ($affectedRows !== false) {
                    echo "Nombre de lignes modifiées : $affectedRows";
                } else {
                    echo "Échec de la mise à jour";
                }

                $databaseHandler->closeConnection();




*/
}

/**
 * Récupère toutes les tables de la base de données actuelle
 *
 * @return array|false Tableau des noms de tables ou false si aucune table
 */
function getTables() {
    if (!$this->verif) return false;

    $tables = [];
    $sql = "SHOW TABLES";
    $result = $this->connection->query($sql);

    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_array()) {
            $tables[] = $row[0];
        }
    } else {
        return false;
    }

    return $tables;
}


// ---------------------
// Supprimer un ou plusieurs enregistrements d'une table
// ---------------------
function delete_sql($table, $where)
{
    if (!$this->verif) return false;

    if (empty($table) || empty($where)) {
        echo "Table ou condition WHERE manquante.";
        return false;
    }

    $sql = "DELETE FROM `$table` WHERE $where";
    $result = $this->connection->query($sql);

    if ($result) {
        return $this->connection->affected_rows; // Nombre de lignes supprimées
    } else {
        echo "Erreur SQL: " . $this->connection->error;
        return false;
    }

    /*

    $dbname = "test";    // ta base
$username = "root";  // ton utilisateur
$password = "";      // ton mot de passe

 

 
 

$databaseHandler = new DatabaseHandler($dbname, $username, $password);

// Condition WHERE pour identifier l'enregistrement à supprimer
$where = "id_test =    2"; // Supprime l'enregistrement avec id_test = 1

// Suppression dans la table test2
$deletedRows = $databaseHandler->delete_sql('test2', $where);

if ($deletedRows !== false) {
    echo "Nombre de lignes supprimées : $deletedRows";
} else {
    echo "Échec de la suppression";
}

$databaseHandler->closeConnection();


*/
}

/**
 * Crée une table dans la base de données
 *
 * @param string $table Nom de la table à créer
 * @param array $columns Tableau associatif avec clé = nom de colonne, valeur = type SQL
 *                       Exemple : ['id' => 'INT AUTO_INCREMENT PRIMARY KEY', 'nom' => 'VARCHAR(100)']
 * @return bool True si création réussie, false sinon
 */
function create_table($table, $columns)
{
    if (!$this->verif) return false;

    if (empty($table) || empty($columns)) {
        echo "Nom de table ou colonnes manquants.";
        return false;
    }

    $cols = [];
    foreach ($columns as $name => $type) {
        $cols[] = "`$name` $type";
    }

    $sql = "CREATE TABLE IF NOT EXISTS `$table` (" . implode(", ", $cols) . ") ENGINE=InnoDB DEFAULT CHARSET=utf8";

    $result = $this->connection->query($sql);

    if ($result) {
        return true;
    } else {
        echo "Erreur SQL: " . $this->connection->error;
        return false;
    }

    /*
    $dbname = "test";    // ta base
$username = "root";  // ton utilisateur
$password = "";      // ton mot de passe

 

 
 

$databaseHandler = new DatabaseHandler($dbname, $username, $password);

// Définition des colonnes
$columns = [
    'id_test' => 'INT AUTO_INCREMENT PRIMARY KEY',
    'nom_test' => 'VARCHAR(100)',
    'valeur_test' => 'TEXT',
    'created_at' => 'TIMESTAMP DEFAULT CURRENT_TIMESTAMP'
];

// Création de la table 'test2'
$success = $databaseHandler->create_table('test3', $columns);

if ($success) {
    echo "Table 'test2' créée avec succès !";
} else {
    echo "Échec de la création de la table.";
}

$databaseHandler->closeConnection();
 


*/
}


/**
 * Vérifie si une table existe dans la base de données
 *
 * @param string $tableName Nom de la table à vérifier
 * @return bool true si la table existe, false sinon
 */
function tableExists($tableName)
{
    if (!$this->verif) return false;

    $sql = "SHOW TABLES LIKE '$tableName'";
    $result = $this->connection->query($sql);

    return ($result && $result->num_rows > 0);
}

/**
 * Récupère toutes les données d'une table et crée des variables dynamiques
 * 
 * @param string $tableName Nom de la table à exporter
 * @return array Tableau associatif contenant toutes les données
 */
function exportTable($tableName) {
    if (!$this->verif) {
        return false;
    }

    // Vérifie si la table existe
    $check = $this->connection->query("SHOW TABLES LIKE '$tableName'");
    if ($check->num_rows == 0) {
        die("La table '$tableName' n'existe pas !");
    }

    $result = $this->connection->query("SELECT * FROM `$tableName`");
    $data = [];

    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            // Création de variables dynamiques pour chaque colonne
            foreach ($row as $col => $val) {
                if (!isset($$col)) { // pour ne pas écraser les anciennes variables
                    $$col = [];
                }
                $$col[] = $val;
            }
            $data[] = $row;
        }

        // Pour chaque colonne, crée des variables dynamiques globales
        foreach ($row as $col => $val) {
            $GLOBALS[$col] = $$col;
        }
    }

    return $data;
}


/**
 * Export dynamique d'une table vers un tableau associatif
 * et création de variables globales pour chaque colonne.
 *
 * @param string $tableName Nom de la table à exporter
 * @return array Contenu complet de la table
 */
function exportTable2($tableName) {
    if (!$this->verif) return false;

    // Vérifier si la table existe
    $check = $this->connection->query("SHOW TABLES LIKE '$tableName'");
    if ($check->num_rows == 0) {
        die("La table '$tableName' n'existe pas !");
    }

    $result = $this->connection->query("SELECT * FROM `$tableName`");
    $data = [];

    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            foreach ($row as $col => $val) {
                if (!isset($$col)) $$col = [];
                $$col[] = $val;
            }
            $data[] = $row;
        }

        // Crée les variables globales dynamiques pour chaque colonne
        foreach ($row as $col => $val) {
            $GLOBALS[$col] = $$col;
        }
    }

    return $data;
}



    
} 
?>