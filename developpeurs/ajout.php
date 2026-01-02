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
    Nom : <input type="text" name="nom" required><br><br>
    Email : <input type="email" name="email" required><br><br>
    Mot de passe : <input type="password" name="password" required><br><br>
    Specialite : <input type="text" name="specialite" required><br><br>
    Image : <input type="text" name="img"><br><br>
    <input type="submit" name="btn" value="Ajouter">
</form>
 
    <?php
    if (isset($_POST["btn"])){
$nom=$_POST['nom'];
$mail=$_POST['email'];
$pass=$_POST['password'];
$specialite=$_POST['specialite'];
 $imageName = $_POST['img'];
$reqInsertion='insert into developpeurs(nom,email,mot_de_passe,specialite,image) values (?,?,?,?,?)';
$execution=$connexion->prepare($reqInsertion);
$execution->execute([
    $nom,
    $mail,
    $pass,
    $specialite,
    $imageName
]);
header("location:list.php");
exit();
    }

    



    ?>
</body>
</html>