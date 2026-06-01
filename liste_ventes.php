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

// ✅ Requête SQL corrigée — backticks sur `date` (mot réservé MySQL)
$stmt = $pdo->query("
    SELECT 
        c.id_client,
        c.nom,
        c.prenom,
        a.design            AS article,
        a.categorie,
        a.prix,
        co.qte_comm         AS quantite,
        (a.prix * co.qte_comm) AS total,
        cm.`date`,
        cm.id_comm
    FROM Client c
    INNER JOIN Commande cm  ON c.id_client   = cm.id_client
    INNER JOIN Contenir co  ON cm.id_comm    = co.id_comm
    INNER JOIN Article  a   ON co.id_article = a.id_article
    ORDER BY cm.`date` DESC
");
$ventes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste Ventes</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Times New Roman', Times, serif;
            background-image: url(bcff95f7008c256791c9f8ae2fa67bf9.jpg);
        }

        h1 { font-size: 60px; }

        .img {
            width: 150px;
            border-radius: 50%;
            height: 150px;
            object-fit: cover;
        }

        .btn {
            background-color: chocolate;
            color: maroon;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            transition: background 0.3s;
        }

        /* ✅ CSS corrigé — point-virgule parasite supprimé */
        .btn:hover {
            background-color: saddlebrown;
            transform: translateY(-2px); /* Légère montée */
            box-shadow: 0 6px 10px rgba(0, 0, 0, 0.2); /* Ombre plus foncée */
        }

        .container {
            max-width: 1100px;
            margin: 50px auto;
            background: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .container h2 {
            margin-bottom: 25px;
            color: burlywood;
            text-align: center;
        }

        .badge {
            background-color: saddlebrown;
            color: white;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 13px;
        }

        table { width: 100%; border-collapse: collapse; }

        thead { background-color: chocolate; color: maroon; }

        thead th { padding: 12px 15px; text-align: left; }

        tbody tr {
            border-bottom: 1px solid #ddd;
            transition: background 0.2s;
        }

        tbody tr:hover { background-color: burlywood; }

        tbody td { padding: 12px 15px; }

        .prix  { font-weight: bold; color: #27ae60; }
        .total { font-weight: bold; color: #e74c3c; }

        .article-badge {
            background-color: #eaf4fb;
            color: saddlebrown;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 13px;
        }

        .aucun { text-align: center; color: #999; padding: 20px; }
    </style>
</head>
<body>

<!-- NAVBAR -->
<div style="display:flex;justify-content:center;align-items:center;gap:200px;background-color:burlywood;">
    <img src="images.jpeg" alt="" class="img"/>
    <h1><em>Bienvenue dans ma plateforme</em></h1>
    <img src="ecole-nationale-deconomie-appliquee-et-de-management-eneam-362289.jpg" alt="" class="img"/>
</div>

<!-- TABLEAU -->
<div class="container">
    <h2>🛒 Ventes effectuées
        <span class="badge"><?= count($ventes) ?></span>
    </h2>

    <?php if (count($ventes) > 0): ?>
    <table>
        <thead>
            <tr>
                <th>#ID Client</th>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Article acheté</th>
                <th>Catégorie</th>
                <th>Prix unitaire</th>
                <th>Quantité</th>
                <th>Total</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($ventes as $v): ?>
            <tr>
                <td><?= htmlspecialchars($v['id_client']) ?></td>
                <td><?= htmlspecialchars($v['nom']) ?></td>
                <td><?= htmlspecialchars($v['prenom']) ?></td>
                <td>
                    <span class="article-badge">
                        <?= htmlspecialchars($v['article']) ?>
                    </span>
                </td>
                <td><?= htmlspecialchars($v['categorie']) ?></td>
                <td class="prix">
                    <?= number_format($v['prix'], 2, ',', ' ') ?> FCFA
                </td>
                <td><?= htmlspecialchars($v['quantite']) ?></td>
                <td class="total">
                    <?= number_format($v['total'], 2, ',', ' ') ?> FCFA
                </td>
                <td><?= htmlspecialchars($v['date']) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php else: ?>
        <p class="aucun">Aucune vente enregistrée pour le moment.</p>
    <?php endif; ?>

    <br>
    <!-- ✅ Bouton retour corrigé -->
    <input type="button" name="retour" value="Retour" class="btn"
           onclick="window.location.href='accueil.php'">
</div>

</body>
</html>