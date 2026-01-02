<?php
$connexion = new PDO("mysql:host=localhost;dbname=gestion_projets","root","");
$connexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
if(isset($_GET['supprimer'])){
    $id = $_GET['supprimer'];
    $connexion->prepare("DELETE FROM technologies WHERE id=?")->execute([$id]);
    header("Location: list.php");
    exit;
}

$technologies = $connexion->query("SELECT * FROM technologies")->fetchAll();
?>

<h2>Technologies</h2>
<a href="ajout.php">Ajouter</a>
<table border="1" cellpadding="5">
<tr>
<th>Nom</th>
<th>Description</th>
<th>Actions</th>
</tr>

<?php
foreach($technologies as $t){
    echo "<tr>";
    echo "<td>".$t['nom']."</td>";
    echo "<td>".$t['description']."</td>";
    echo "<td>
        <a href='detail.php?id=".$t['id']."'>Détails</a> | 
        <a href='modifier.php?id=".$t['id']."'>Modifier</a> | 
        <a href='list.php?supprimer=".$t['id']."' onclick=\"return confirm('Supprimer ?')\">Supprimer</a>
    </td>";
    echo "</tr>";
}
?>
</table>
