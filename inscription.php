<?php
$conn = new mysqli("localhost","root","","stage");
if($conn->connect_error){
    di("erreu de connexion à la BDD :". $conn->connect_error);
}else{
    echo "connexion reussie à la BDD";
}
if($_SERVER["REQUEST_METHOD"] === "POST"){
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $numero = $_POST['numero'];
    $insertion = $conn->prepare("INSERT INTO users(nom,prenom,numero)VALUE (?,?,?)");
    $insertion->bind_param("sss",$nom,$prenom,$numero);
    if($insertion->execute()){
        echo "vous avez creer votre compte";
    }else{
        echo "la creation de votre compte a echoué";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
  <form action="" method="POST">
    <label for="">nom</label>
    <input type="text" name="nom">
    <label for="">prenom</label>
    <input type="text"name="prenom">
    <label for="">numero</label>
    <input type="text" name="numero">
    <button type= "submit">S inscrire</button>
  </form> 
</body>
</html>à