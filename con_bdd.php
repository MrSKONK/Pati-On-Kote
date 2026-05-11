<?php
// Switch de configuration de l'environnement entre development et production
if (!defined('ENVIRONMENT')) {
    if ($_SERVER['SERVER_NAME'] === 'localhost') {
        define('ENVIRONMENT', 'development');
    } else {
        define('ENVIRONMENT', 'production');
    }
}

// Configuration du fuseau horaire
if (ENVIRONMENT === 'production') {
    // Fuseau horaire Guadeloupe (GMT-4)
    date_default_timezone_set('America/Guadeloupe');
} else {
    // Fuseau horaire local pour le développement
    date_default_timezone_set('America/Guadeloupe'); // Changez selon votre préférence locale
}

// Configuration de la base de données selon l'environnement
if (!defined('DB_HOST')) {
    if (ENVIRONMENT === 'development') {
        // Configuration locale (WAMP)
        define('DB_HOST', 'localhost');
        define('DB_NAME', 'voyage');
        define('DB_USER', 'root');
        define('DB_PASS', '');
    } else {
        // Configuration production (Alwaysdata)
        define('DB_HOST', 'mysql-mrchampagne-myportfolio.alwaysdata.net');
        define('DB_NAME', 'mrchampagne-myportfolio_projetvoyage');
        define('DB_USER', '385440');
        define('DB_PASS', 'MyWebSite971*');
    }
}

// Création de la connexion
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Vérification de la connexion
if (!$conn) {
    die("Erreur de connexion à la base de données " . mysqli_connect_error());
}

// Connexion à la base de données (seulement si pas déjà connecté)
if (!isset($pdo)) {
    $charset = 'utf8mb4';
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=$charset";

    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];

    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    } catch (\PDOException $e) {
        error_log("Erreur de connexion à la base de données : " . $e->getMessage());
        throw new \PDOException($e->getMessage(), (int) $e->getCode());
    }
}

?>