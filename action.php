<?php
session_start();

include_once("exemple152.php"); 
if(!isset($_SESSION['id'])){
    header("Location: index.php");
    exit();
}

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
    $design    = trim($_POST['design']);
    $prix      = trim($_POST['prix']);
    $categorie = trim($_POST['categorie']);

    // Vérifier que les champs ne sont pas vides
    if (empty($design) || empty($prix) || empty($categorie)) {
        header("Location: article.php?erreur=champs_vides");
        exit();
    }

    // Vérifier que le prix est un nombre positif
    if (!is_numeric($prix) || $prix <= 0) {
        header("Location: article.php?erreur=prix_invalide");
        exit();
    }

    // ✅ id_article AUTO_INCREMENT — on ne le passe pas
    $stmt = $pdo->prepare("INSERT INTO Article (design, prix, categorie) 
                           VALUES (?, ?, ?)");
    $stmt->execute([$design, $prix, $categorie]);

    header("Location: voirarticle.php?succes=article_enregistre");
    exit();

} else {
    header("Location: voirarticle.php");
    exit();
}
?>