<?php
$connexion = new PDO("mysql:host=localhost;dbname=gestion_projets","root","");
$connexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$id =$_GET['id'];
$technologie = $connexion->query("SELECT * FROM technologies WHERE id=$id")->fetch();
if(!$technologie) {
    echo("Technologie non trouvee");
}
$projets = $connexion->query("
    SELECT p.titre, p.statut 
    FROM projet_technologie pt 
    JOIN projets p ON pt.projet_id=p.id 
    WHERE pt.technologie_id=$id
")->fetchAll();
?>

<h2>Details : <?php echo $technologie['nom']; ?></h2>
<p><?php echo $technologie['description']; ?></p>

<h3>Projets :</h3>
<table border="1">
<tr><th>Titre</th><th>Statut</th></tr>
<?php
foreach($projets as $p){
    echo "<tr><td>".$p['titre']."</td><td>".$p['statut']."</td></tr>";
}
?>
</table>

<p>
<a href="list.php">Retour</a> | 
<a href="modifier.php?id=<?php echo $technologie['id']; ?>">Modifier</a> |
<a href="list.php?supprimer=<?php echo $technologie['id']; ?>" onclick="return confirm('Supprimer ?')">Supprimer</a>
</p>
