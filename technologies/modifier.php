<?php
$connexion = new PDO("mysql:host=localhost;dbname=gestion_projets","root","");
$connexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$id = $_GET['id'];
$tech = $connexion->query("SELECT * FROM technologies WHERE id=$id")->fetch();
if(!$tech){ 
    echo("Technologie non trouvee");
};

if(isset($_POST['btn'])){
    $nom = $_POST['nom'];
    $desc = $_POST['description'];
    $connexion->prepare("UPDATE technologies SET nom=?, description=? WHERE id=?")->execute([$nom,$desc,$id]);
    header("Location: list.php");
    exit;
}
?>

<h2>Modifier Technologie</h2>
<form method="post">
Nom : <input type="text" name="nom" value="<?php echo $tech['nom']; ?>"><br>
Description : <input type="text" name="description" value="<?php echo $tech['description']; ?>"><br>
<input type="submit" name="btn" value="Modifier">
</form>
