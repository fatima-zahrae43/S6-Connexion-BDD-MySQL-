
<?php

$host = '127.0.0.1';
$dbname = 'blog_n1';
$username = 'root';
$password = 'SUGA.1993';

try {
$pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4" , $username ,$password);

$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE,PDO::FETCH_ASSOC);

echo"Connexion réussie avec succès !";
}

catch(PDOException $e){

die("Erreur de connexion à la base de données :" .$e->getMessage());
}
?>



