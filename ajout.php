<?php
  require_once 'connect.php';

  if($_SERVER['REQUEST_METHOD'] === 'POST'){
    if(isset($_POST['nom']) && isset($_POST['prenom'])){
        $nom = htmlspecialchars($_POST['nom']);
        $prenom = htmlspecialchars($_POST['prenom']);

    // enregistrement dans la base de données

    $add = $cdb->prepare("INSERT INTO personne (nom, prenom) VALUES (?, ?)");
    if($add->execute(array($nom, $prenom))){
        header("Location: consult.php");
    }
    else{
        echo "Erreur lors de l'ajout de la personne.";
    }
    }
    else{
        echo "Veuillez remplir tous les champs.";
    }
  }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ajout</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .content {
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background-color: transparent;
            /* box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); */
            margin-top:200px;

        }
        h1 {
            text-align: center;
        }
        form {
            display: flex;
            flex-direction: column;
        }
        label {
            margin-bottom: 5px;
        }
        input[type="text"] {
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 8px;
        }
        button {
            padding: 10px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover {
            background-color: #218838;
        }
    </style>
</head>
<body>
    <div class="content">
        <h1>ajouter une personne</h1>
        <form action="" method="POST">
            <label for="nom">Nom :</label>
            <input type="text" id="nom" name="nom" required><br><br>
            <label for="prenom">Prénom :</label>
            <input type="text" id="prenom" name="prenom" required><br><br>
            <button type="submit">ajouter</button>
    </div>
</body>
</html>