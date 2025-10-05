<?php
session_start();
require_once 'bdd.php';
if (!isset($_SESSION['email'])) {
    echo "vous n est pas connecté";
    header("location: inscription.php");
    exit;
}
//recuperer la session

$email = $_SESSION['email'];

// récupérer l'ID de l'utilisateur via son email

try {
    $sql_1 = "SELECT id, username, email FROM users WHERE email = ?";
    $stm = $pdo->prepare($sql_1);
    $stm->execute([$email]);
    $user = $stm->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        die("Utilisateur introuvable !");
    }

    $user_id = $user['id']; // maintenant tu as un entier correct
} catch (PDOException $err) {
    die("Erreur SQL : " . $err->getMessage());
}


$message = "";
$message_fin = "";
if ($_SERVER['REQUEST_METHOD'] === "POST") {
    
    if (empty($_POST['title']) || empty($_POST['content'])) {
        $message = "Remplir les champs !";
    } else {
        $title = htmlspecialchars($_POST['title']);
        $content = htmlspecialchars($_POST['content']);
        try {
           $sql = "INSERT INTO posts (user_id, title, content) VALUES (:user_id, :title, :content)";
           $stm = $pdo->prepare($sql);
           $stm->execute([
             ':user_id' => $user_id,
             ':title' => $title,
             ':content' => $content 
           ]);
           $message_fin = "Contenu publié avec succés !";
        } catch (PDOException $er) {
            die("erreur SQL :" . $er->getMessage());
        }  

    }
}
try {
   //recuperer l'utilisateur
   $sql = "SELECT id, username, email FROM users WHERE id = ?";
   $stm = $pdo->prepare($sql);
   $stm->execute([$user_id]);
   
} catch (PDOException $err) {
    echo 'erreur :' . $err->getMessage();
}


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>mini_blog</title>
    <style>
        #users{
            width: 100%;
            height: 300px;
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: black;
        }
        #users p{
           color: white;
           font-weight: bold;
           font-size: 15px;
        }
    </style>
</head>
<body>
    <div id="lien">
        <a href="index.php">Accueil</a>
        <a href="posts.php">Post</a>
    </div>
    <div id="users">
        <?php
        while ($row = $stm->fetch(PDO::FETCH_ASSOC)) {
            echo "<p>Nom : " . $row['username'] . "</p>";
            echo "<br>";
            echo "<p> E_mail : " . $row['email'] . "</p>";
        }
          ?>
    </div>

    <div id="content">
        <h1>Publier un article</h1>
        <form action="" method="post">
            <?php 
                echo htmlspecialchars($message);
                echo htmlspecialchars($message_fin);
            ?>
            <input type="text" name="title" placeholder="Titre :">
            <textarea name="content" id="" placeholder="Contenu"></textarea>
            <button type="submit">Publier</button>
        </form>
    </div>

</body>
</html>