<?php
$connexion = new PDO("mysql:host=localhost;dbname=gestion_projets","root","");
if (!isset($_GET['id'])) {
    echo "id non trouve";
};
$id = $_GET['id'];
$dev = $connexion->query("SELECT * FROM developpeurs WHERE id = $id")->fetch();
if (isset($_POST['btn'])) {
    $nom = $_POST['nom'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $specialite = $_POST['specialite'];
    $connexion->query("
        UPDATE developpeurs 
        SET nom='$nom', email='$email', mot_de_passe='$password', specialite='$specialite' 
        WHERE id=$id
    ");
    header("Location: list.php");
    exit;
}
?>
<h2>Modifier un developpeur</h2>
<form method="post">
    Nom : <input type="text" name="nom" value="<?php echo $dev['nom'] ?>"><br>
    Email : <input type="email" name="email" value="<?php echo $dev['email'] ?>"><br>
    Mot de passe : <input type="text" name="password" value="<?php echo $dev['mot_de_passe'] ?>"><br>
    Specialité : <input type="text" name="specialite" value="<?php echo $dev['specialite'] ?>"><br><br>
    <input type="submit" name="btn" value="Modifier">
</form>
