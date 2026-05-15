<?php
$conn = new mysqli("localhost","root","","stage");
if($conn->connect_error){
    di("erreu de connexion à la BDD :". $conn->connect_error);
}else{
    echo "connexion reussie à la BDD";
}

