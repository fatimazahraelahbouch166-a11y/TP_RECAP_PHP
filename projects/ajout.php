   <?php 
    try{
  $connexion=new PDO ("mysql:host=localhost;dbname=gestion_projets","root","");
    $connexion->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
    echo "connexion reussi";
    }
  catch(Exception $e){
    echo $e->getMessage();
  }
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="post">
    Titre : <input type="text" name="titre" required><br><br>
    Description : <input type="text" name="description" required><br><br>
    Type projet: <input type="text" name="type_projet" required><br><br>
    Date debut : <input type="date" name="date_debut" required><br><br>
    Date fin : <input type="date" name="date_fin"><br><br>
    Statut : <select  name="statut" >
        <option value="termine">termine</option>
         <option value="en attente">en attente</option>
          <option value="en cours">en cours</option>
    </select><br><br>
   developpeur_id : <input type="text" name="developpeur_id"><br><br>
    <input type="submit" name="btn" value="Ajouter">
</form>
 
    <?php
    if (isset($_POST["btn"])){
$Titre=$_POST['titre'];
$Description=$_POST['description'];
$Type_projet=$_POST['type_projet'];
$debut=$_POST['date_debut'];
 $fin = $_POST['date_fin'];
 $Statut=$_POST['statut'];
 $id_dev=$_POST['developpeur_id'];
$reqInsertion='insert into projets(titre,description,type_projet,date_debut,date_fin,statut,developpeur_id	
) values (?,?,?,?,?,?,?)';
$execution=$connexion->prepare($reqInsertion);
$execution->execute([
    $Titre,
    $Description,
    $Type_projet,
    $debut,
    $fin,
    $Statut,
$id_dev,
]);
    }

    



    ?>
</body>
</html>