<?php
session_start();

// Connexion à la base de données
$host   = "localhost";
$dbname = "essaiebdd";
$user   = "root";
$pass   = "";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion BDD : " . $e->getMessage());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Récupérer et nettoyer les données
    $nom      = trim($_POST['nom']);
    $prenom   = trim($_POST['prenom']);
    $contact  = trim($_POST['contact']);
    $login    = trim($_POST['login']);
    $password = $_POST['password']; // ✅ Pas de trim() sur le mot de passe

    // Vérifier les champs obligatoires
    if (empty($login) || empty($password)) {
        header("Location: inscrire.php?erreur=champs_vides");
        exit();
    }

    // Vérifier si le login existe déjà
    $check = $pdo->prepare("SELECT id FROM users WHERE login = ?");
    $check->execute([$login]);
    if ($check->fetch()) {
        header("Location: inscrire.php?erreur=login_existant");
        exit();
    }

    // Hasher le mot de passe
    $passwordHashe = password_hash($password, PASSWORD_DEFAULT);

    // Insérer l'utilisateur (l'id est AUTO_INCREMENT, on ne le passe pas)
    $stmt = $pdo->prepare("INSERT INTO users (nom, prenom, contact, login, password) 
                           VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$nom, $prenom, $contact, $login, $passwordHashe]);

    // Redirection vers connexion avec message de succès
    header("Location: inscrire.php?succes=1");
    exit();

} else {
    header("Location: inscrire.php");
    exit();
}
?>