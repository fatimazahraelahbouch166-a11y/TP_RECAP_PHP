<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="post">
        Email:<input type="text" name="email" id="">
        Password:<input type="text" name="password" id="">
        <input type="submit" value="Se connecter" name="BtnConnexion">
    </form>
</body>
<?php 
if (isset($_POST["BtnConnexion"])){
  $email=$_POST['email']  ;
  $password=$_POST['password'];
$requetteConnexion="select ";
}

?>
</html>