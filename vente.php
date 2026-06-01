<?php
session_start();

include_once("exemple152.php"); 
if(!isset($_SESSION['id'])){
    header("Location: index.php");
    exit();
}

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

    // Données client (sans id_client)
    $nom     = trim($_POST['nom']);
    $prenom  = trim($_POST['prenom']);
    $adresse = trim($_POST['adresse']);
    $ville   = trim($_POST['ville']);
    $mail    = trim($_POST['mail']);

    // Données article (sans id_article, avec design)
    $design    = trim($_POST['design']);
    $categorie = trim($_POST['categorie']);
    $qte_comm  = trim($_POST['qte_comm']);

    // Bon de commande (sans id_comm)
    $date    = trim($_POST['date']);
    $montant = trim($_POST['montant']);

    // Vérification champs vides
    if (
        empty($nom)     || empty($prenom)    || empty($adresse) ||
        empty($ville)   || empty($mail)      || empty($design)  ||
        empty($categorie) || empty($qte_comm)||
        empty($date)    || empty($montant)
    ) {
        header("Location: effectuer_vente.php?erreur=champs_vides");
        exit();
    }

    if (!is_numeric($qte_comm) || $qte_comm <= 0) {
        header("Location: effectuer_vente.php?erreur=qte_invalide");
        exit();
    }

    if (!is_numeric($montant) || $montant <= 0) {
        header("Location: effectuer_vente.php?erreur=montant_invalide");
        exit();
    }

    // Retrouver l'article par son design
    $checkArticle = $pdo->prepare("SELECT id_article FROM Article WHERE design = ?");
    $checkArticle->execute([$design]);
    $article = $checkArticle->fetch(PDO::FETCH_ASSOC);
    if (!$article) {
        header("Location: effectuer_vente.php?erreur=article_inexistant");
        exit();
    }
    $id_article = $article['id_article'];

    try {
        $pdo->beginTransaction();

        // 1. Insérer ou retrouver le client par mail
        $checkClient = $pdo->prepare("SELECT id_client FROM Client WHERE mail = ?");
        $checkClient->execute([$mail]);
        $client = $checkClient->fetch(PDO::FETCH_ASSOC);

        if ($client) {
            // Client déjà existant → on récupère son id
            $id_client = $client['id_client'];
        } else {
            // Nouveau client → on l'insère (id AUTO_INCREMENT)
            $stmtClient = $pdo->prepare(
                "INSERT INTO Client (nom, prenom, adresse, ville, mail)
                 VALUES (?, ?, ?, ?, ?)"
            );
            $stmtClient->execute([$nom, $prenom, $adresse, $ville, $mail]);
            $id_client = $pdo->lastInsertId();
        }

        // 2. Insérer la commande (id_comm AUTO_INCREMENT)
        $stmtCommande = $pdo->prepare(
            "INSERT INTO Commande (`date`, id_client, montant)
             VALUES (?, ?, ?)"
        );
        $stmtCommande->execute([$date, $id_client, $montant]);
        $id_comm = $pdo->lastInsertId(); // ✅ Récupérer l'id généré automatiquement

        // 3. Insérer dans Contenir
        $stmtContenir = $pdo->prepare(
            "INSERT INTO Contenir (id_comm, id_article, qte_comm)
             VALUES (?, ?, ?)"
        );
        $stmtContenir->execute([$id_comm, $id_article, $qte_comm]);

        $pdo->commit();
        header("Location: liste_ventes.php?succes=vente_enregistree");
        exit();

    } catch (Exception $e) {
        $pdo->rollBack();
        header("Location: effectuer_vente.php?erreur=erreur_insertion");
        exit();
    }

} else {
    header("Location: effectuer_vente.php");
    exit();
}
?>