<?php
  require_once 'connect.php';

  if($_GET['id']) {
    $id = intval($_GET['id']);

    // récupération des données existantes
    $select = $cdb->prepare("SELECT * FROM personne WHERE id = ?");
    if($select->execute(array($id))){
        $personne = $select->fetch(PDO::FETCH_ASSOC);
        if(!$personne){
            echo "Personne non trouvée.";
            exit;
        }
    }
    else{
        echo "Erreur lors de la récupération de la personne.";
        exit;
    }
  }

//   part2: traitement du formulaire
  if($_SERVER['REQUEST_METHOD'] === 'POST'){
    if(isset($_POST['id']) && isset($_POST['nom']) && isset($_POST['prenom'])){
        $id = intval($_POST['id']);
        $nom = htmlspecialchars($_POST['nom']);
        $prenom = htmlspecialchars($_POST['prenom']);

    // mise à jour dans la base de données

    $update = $cdb->prepare("UPDATE personne SET nom = ?, prenom = ? WHERE id = ?");
    if($update->execute(array($nom, $prenom, $id))){
        header("Location: consult.php");
    }
    else{
        echo "Erreur lors de la modification de la personne.";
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
    <title>modifier</title>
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
            border-radius: 4px;
        }
        button {
            padding: 10px;
            background-color: #3498db;
            color: #fff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover {
            background-color: #2980b9;
        }
    </style>
</head>
<body>
    <div class="content">
        <h1>Modification</h1>
        <form action="modifier.php" method="POST">
            <input type="hidden" name="id" value="<?php echo $personne['id']; ?>">
            <label for="nom">Nom:</label>
            <input type="text" id="nom" name="nom" value="<?php echo htmlspecialchars($personne['nom']); ?>" required>
            <label for="prenom">Prénom:</label>
            <input type="text" id="prenom" name="prenom" value="<?php echo htmlspecialchars($personne['prenom']); ?>" required>
            <button type="submit">Modifier</button>
        </form>
    </div>
</body>
</html>