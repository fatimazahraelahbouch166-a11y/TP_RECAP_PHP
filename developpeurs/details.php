<?php
$connexion = new PDO("mysql:host=localhost;dbname=gestion_projets","root","");
$connexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

if (!isset($_GET['id'])) {
    echo("ID non trouve");
}
$id = $_GET['id'];

$dev = $connexion->query("SELECT * FROM developpeurs WHERE id = $id")->fetch();
if (!$dev){
     die("Developpeur non trouve");
}

$projets = $connexion->query("
    SELECT p.titre, p.statut, a.role, a.date_affectation
    FROM affections a
    JOIN projets p ON a.projet_id = p.id
    WHERE a.developpeur_id = $id
");
?>

<h2>Details du developpeur</h2>
<p><strong>Nom :</strong> <?php echo $dev['nom']; ?></p>
<p><strong>Email :</strong> <?php echo $dev['email']; ?></p>
<p><strong>Spécialité :</strong> <?php echo $dev['specialite']; ?></p>
<p><strong>Image :</strong> <br><img src="uploads/<?php echo $dev['image']; ?>" width="150"></p>

<h3>Projets affectes :</h3>
<table border="1" cellpadding="5">
<tr>
    <th>Titre</th>
    <th>Statut</th>
    <th>Rôle</th>
    <th>Date d'affectation</th>
</tr>

<?php 
foreach($projets as $proj) {
    echo "<tr>";
    echo "<td>".$proj['titre']."</td>";
    echo "<td>".$proj['statut']."</td>";
    echo "<td>".$proj['role']."</td>";
    echo "<td>".$proj['date_affectation']."</td>";
    echo "</tr>";
}
?>

</table>

<p>
    <a href="list.php">Retour</a> |
    <a href="modifier.php?id=<?php echo $dev['id']; ?>">Modifier</a> |
    <a href="list.php?supprimer=<?php echo $dev['id']; ?>" onclick="return confirm('Voulez-vous vraiment supprimer ce développeur ?')">Supprimer</a>
</p>
