<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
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
    <div>
    <h1>Gestion des projets</h1>
    <h3>Developpeurs</h3>
    <ul>
        <li><a href="developpeurs/list.php">Liste des developppeurs</a></li>
         <li><a href="developpeurs/ajout.php">Ajouter un developpeur</a></li>
    </ul>
      <h3>Projets</h3>
    <ul>
        <li><a href="projects/list.php">Liste des Projets</a></li>
         <li><a href="projects/ajout.php">Ajouter un Projet</a></li>
    </ul>
      <h3>Technologies</h3>
    <ul>
        <li><a href="technologies/list.php">Liste des Technologies</a></li>
         <li><a href="technologies/ajout.php">Ajouter une Technologie</a></li>
    </ul>
      <h3>Affectations</h3>
    <ul>
        <li><a href="affectations/list.php">Liste des Affectations</a></li>
         <li><a href="affectations/ajout.php">Ajouter une Affectation</a></li>
    </ul>
    </div>
</body>
</html>