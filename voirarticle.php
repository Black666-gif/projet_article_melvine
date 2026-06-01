<?php
session_start();
include_once("exemple152.php"); 
if(!isset($_SESSION['id'])){
    header("Location:index.php");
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

// Récupérer tous les articles
$stmt = $pdo->query("SELECT id_article, design, prix, categorie FROM Article");
$articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste Articles</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Times New Roman', Times, serif;
            background-image: url(bcff95f7008c256791c9f8ae2fa67bf9.jpg);
        }

       h1{
            font-size: 60px;
        }
       .img{
          width: 150px;
           border-radius: 50%;
            height: 150px;
           object-fit: cover;
       }

        .btn{
            background-color: chocolate;
            color: maroon;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            transition: background 0.3s;
        }
        .btn:hover { background-color: saddlebrown; transform: translateY(-2px); /*Légère montée*/;box-shadow: 0 6px 10px rgba(0, 0, 0, 0.2); /*Ombre plus foncée*/}

        .container {
            max-width: 900px;
            margin: 50px auto;
            background: burlywood;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .container h2 {
            margin-bottom: 25px;
            color: saddlebrown;
            text-align: center;
        }

        .badge {
            background-color:saddlebrown;
            color: white;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 13px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background-color: burlywood;
            color: saddlebrown;
        }

        thead th {
            padding: 12px 15px;
            text-align: left;
        }

        tbody tr {
            border-bottom: 1px solid #ddd;
            transition: background 0.2s;
        }

        tbody tr:hover {
            background-color: burlywood;
        }

        tbody td {
            padding: 12px 15px;
            
        }

        .prix {
            font-weight: bold;
            color: #27ae60;
        }

        .categorie {
            background-color: burlywood;
            color: saddlebrown;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 13px;
        }

        .aucun {
            text-align: center;
            color: #999;
            padding: 20px;
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<div style="display:flex;justify-content:center;align-items:center;gap:200px; background-color: burlywood;">
        <img src="images.jpeg" alt="" class="img"/> 
        <h1 ><em>Bienvenue dans ma plateforme</em></h1>
        <img src="ecole-nationale-deconomie-appliquee-et-de-management-eneam-362289.jpg" alt="" class="img"/>
    </div>

<!-- TABLEAU -->
<div class="container">
    <h2>📦 Articles <span class="badge"><?= count($articles) ?></span></h2>

    <?php if (count($articles) > 0): ?>
    <table>
        <thead>
            <tr>
                <th>#ID Article</th>
                <th>Désignation</th>
                <th>Prix</th>
                <th>Catégorie</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($articles as $a): ?>
            <tr>
                <td><?= htmlspecialchars($a['id_article']) ?></td>
                <td><?= htmlspecialchars($a['design']) ?></td>
                <td class="prix"><?= number_format($a['prix'], 2, ',', ' ') ?> FCFA</td>
                <td><span class="categorie"><?= htmlspecialchars($a['categorie']) ?></span></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php else: ?>
        <p class="aucun">Aucun article trouvé.</p>
    <?php endif; ?>

    <div style="display:flex;justify-content:center;align-items:center;gap:100px;">
              
             <a href="accueil.php"> <input type="button" name="retour" value="Retour" class="btn"></a>
             <a href="article.php"> <input type="button" name="acheter" value="+Ajouter" class="btn"></a>       
          </div>
</div>

</body>
</html>