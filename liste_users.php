<?php
session_start();
include_once("exemple152.php"); 
if(!isset($_SESSION['id'])){
    header("Location:index.php");
    exit();
}
// Connexion à la base de données
$host = "localhost";
$dbname = "essaiebdd";
$user = "root";
$pass = "";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

// Récupérer tous les utilisateurs SANS le password
$stmt = $pdo->query("SELECT id, nom, prenom, contact, login FROM users");
$utilisateurs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste Utilisateurs</title>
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
        .btn:hover{ background-color: saddlebrown;transform: translateY(-2px); /*Légère montée*/;box-shadow: 0 6px 10px rgba(0, 0, 0, 0.2); /*Ombre plus foncée*/ }

        .container {
            max-width: 900px;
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

        tbody tr:hover {
            background-color: #f0f4f8;
        }

        tbody td {
            padding: 12px 15px;
            color: #333;
        }

        .aucun {
            text-align: center;
            color: #999;
            padding: 20px;
        }

        .badge {
            background-color: burlywood;
            color: saddlebrown;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 13px;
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
    <h2>👤 Utilisateurs <span class="badge"><?= count($utilisateurs) ?></span></h2>

    <?php if (count($utilisateurs) > 0): ?>
    <table>
        <thead>
            <tr>
                <th>#ID</th>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Contact</th>
                <th>Login</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($utilisateurs as $u): ?>
            <tr>
                <td><?= htmlspecialchars($u['id']) ?></td>
                <td><?= htmlspecialchars($u['nom']) ?></td>
                <td><?= htmlspecialchars($u['prenom']) ?></td>
                <td><?= htmlspecialchars($u['contact']) ?></td>
                <td><?= htmlspecialchars($u['login']) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php else: ?>
        <p class="aucun">Aucun utilisateur trouvé.</p>
    <?php endif; ?>

    <a href="accueil.php"> <input type="button" name="retour" value="Retour" class="btn"></a>
</div>

</body>
</html>