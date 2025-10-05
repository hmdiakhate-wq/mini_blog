<?php
//connexion a la base de donnee
$host = "localhost";
$dbname = "mini_blog";
$user = "root";
$pass = "";
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;", $user, $pass);
   // echo "connexion reuissit";
} catch (PDOException $err) {
    echo 'erreur :' . $err->getMessage();
}