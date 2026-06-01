<?php
session_start();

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

    $login    = trim($_POST['Login']);
    $password = $_POST['Password']; // ✅ Pas de trim() sur le mot de passe

    if (empty($login) || empty($password)) {
        header("Location: index.php?erreur=champs_vides");
        exit();
    }

    $stmt = $pdo->prepare("SELECT * FROM users WHERE login = ?");
    $stmt->execute([$login]);
    $utilisateur = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($utilisateur && password_verify($password, $utilisateur['password'])) {

        $_SESSION['id']     = $utilisateur['id'];
        $_SESSION['nom']    = $utilisateur['nom'];
        $_SESSION['prenom'] = $utilisateur['prenom'];
        $_SESSION['login']  = $utilisateur['login'];

        header("Location: accueil.php");
        exit();

    } else {
        header("Location: index.php?erreur=identifiants_incorrects");
        exit();
    }

} else {
    header("Location: index.php");
    exit();
}
?>