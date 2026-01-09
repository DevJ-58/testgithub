<?php
  require_once 'connect.php';

  if($_SERVER['REQUEST_METHOD'] === 'GET') {
    if($_GET['id']) {
        $id = intval($_GET['id']);

        // suppression dans la base de données
        $delete = $cdb->prepare("DELETE FROM personne WHERE id = ?");
        if($delete->execute(array($id))){
            header("Location: consult.php");
        }
        else{
            echo "Erreur lors de la suppression de la personne.";
        }
    }
    else{
        echo "ID de la personne non spécifié.";
    }
  }
?>