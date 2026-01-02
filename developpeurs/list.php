<?php 
try{
    $connexion = new PDO("mysql:host=localhost;dbname=gestion_projets","root","");
    $connexion->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
} catch(Exception $e){
    echo $e->getMessage();
}

if (isset($_GET['supprimer'])){
    $id = $_GET['supprimer'];
    $reqSuppression = $connexion->prepare('DELETE FROM developpeurs WHERE id = ?');
    $reqSuppression->execute([$id]);
    header("Location: list.php");
    exit;
}

$developpeurs = $connexion->query("
    SELECT d.id, d.nom, d.specialite, COUNT(p.id) AS nb_projets
    FROM developpeurs d
    LEFT JOIN projets p ON d.id = p.developpeur_id
    GROUP BY d.id, d.nom, d.specialite
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des développeurs</title>
</head>
<body> 

<h2>Liste des développeurs</h2>
<a href="ajout.php">Ajouter un développeur</a>
<table border="1" cellpadding="5">
<tr>
    <th>Nom</th>
    <th>Spécialité</th>
    <th>Nombre de projet</th>
    <th>Actions</th>
</tr>

<?php foreach ($developpeurs as $dev) { ?>
<tr>
    <td><?php echo $dev['nom']; ?></td>
    <td><?php echo $dev['specialite']; ?></td>
    <td><?php echo $dev['nb_projets']; ?></td>
    <td>
        <a href="details.php?id=<?php echo $dev['id']; ?>">Details</a> | 
        <a href="modifier.php?id=<?php echo $dev['id']; ?>">Modifier</a> | 
        <a href="list.php?supprimer=<?php echo $dev['id']; ?>" onclick="return confirm('Voulez-vous vraiment supprimer ce développeur ?')">Supprimer</a>
    </td>
</tr>
<?php } ?>

</table>
</body>
</html>
