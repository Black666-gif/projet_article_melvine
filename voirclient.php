<?php
session_start();
include_once("exemple152.php"); 
if(!isset($_SESSION['id'])){
    header("Location:index.php");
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

// Récupérer les clients qui ont passé au moins une commande
$stmt = $pdo->query("
    SELECT DISTINCT c.id_client, c.nom, c.prenom, c.adresse, c.ville, c.mail
    FROM Client c
    INNER JOIN Commande co ON c.id_client = co.id_client
    ORDER BY c.nom ASC
");
$clients = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste Clients</title>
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
            max-width: 1000px;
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
            background-color: saddlebrown;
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
            background-color: chocolate;
            color: maroon;
        }

        thead th {
            padding: 12px 15px;
            text-align: left;
        }

        tbody tr {
            border-bottom: 1px solid #ddd;
            transition: background 0.2s;
        }

        tbody tr:hover { background-color: burlywood; }

        tbody td {
            padding: 12px 15px;
            
        }

        .aucun {
            text-align: center;
            color: #999;
            padding: 20px;
        }

        .ville-badge {
            background-color:saddlebrown;
            color: white;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 13px;
        }
    </style>
</head>
<body>

<div style="display:flex;justify-content:center;align-items:center;gap:200px; background-color: burlywood;">
        <img src="images.jpeg" alt="" class="img"/> 
        <h1 ><em>Bienvenue dans ma plateforme</em></h1>
        <img src="ecole-nationale-deconomie-appliquee-et-de-management-eneam-362289.jpg" alt="" class="img"/>
    </div>

<div class="container">
    <h2>🧑‍💼 Clients ayant effectué un achat
        <span class="badge"><?= count($clients) ?></span>
    </h2>

    <?php if (count($clients) > 0): ?>
    <table>
        <thead>
            <tr>
                <th>#ID</th>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Adresse</th>
                <th>Ville</th>
                <th>Mail</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($clients as $c): ?>
            <tr>
                <td><?= htmlspecialchars($c['id_client']) ?></td>
                <td><?= htmlspecialchars($c['nom']) ?></td>
                <td><?= htmlspecialchars($c['prenom']) ?></td>
                <td><?= htmlspecialchars($c['adresse']) ?></td>
                <td><span class="ville-badge"><?= htmlspecialchars($c['ville']) ?></span></td>
                <td><?= htmlspecialchars($c['mail']) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php else: ?>
        <p class="aucun">Aucun client n'a encore effectué d'achat.</p>
    <?php endif; ?>
    <a href="accueil.php"> <input type="button" name="retour" value="Retour" class="btn"></a>
</div>

</body>
</html>