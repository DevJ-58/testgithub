<?php
  require_once 'connect.php';

//   requete de recuperation des donnees
$select = $cdb->prepare("SELECT * FROM personne");
if($select->execute()){
    $personnes = $select->fetchAll(PDO::FETCH_ASSOC);
}
else{
    echo "Erreur lors de la récupération des personnes.";
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>consultation du tableau</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .content {
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background-color: transparent;
            /* box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); */
            margin-top:200px;
        }
        h1 {
            text-align: center;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            
        }
        th, td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #dddddd76;
        }
        th {
            background-color: transparent;
        }
        a {
            text-decoration: none;
            color: #3498db;
        }
        a:hover {
            text-decoration: underline;
        }

    </style>
</head>
<body>
    <div class="content">
        <h1>Liste des personnes</h1>
        <a href="ajout.php">ahouter une personne</a>
        <table border="1" cellpadding="10">
            <tbody>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Action</th>
                </tr>
                <?php foreach($personnes as $personne): ?>
                <tr>
                    <td><?= htmlspecialchars($personne['id']) ?></td>
                    <td><?= htmlspecialchars($personne['nom']) ?></td>
                    <td><?= htmlspecialchars($personne['prenom']) ?></td>
                    <td>
                        <a href="modifier.php?id=<?= $personne['id'] ?>">Modifier</a>
                        <a href="supprimer.php?id=<?= $personne['id'] ?>">Supprimer</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>