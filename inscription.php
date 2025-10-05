<?php
session_start();
require_once 'bdd.php';
//recuperer les valeurs
$remplir = "";
$error = "";
if ($_SERVER['REQUEST_METHOD'] === "POST") {
    if (empty($_POST['username']) || empty($_POST['email']) || empty($_POST['password'])) {
       $remplir = "remplir tous les champs";
    } else {
        $username = htmlspecialchars($_POST['username']);
        $email = htmlspecialchars($_POST['email']);
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        try {
        //verifier si email existe déja
           $sql = "SELECT id FROM users WHERE email = ?";
           $stm = $pdo->prepare($sql);
           $stm->execute([$email]);
           if ($stm->rowCount() > 0) {
             $error = "Cet email existe déja";
            } else {
                //inserer dans la base de donnee
                $sql = "INSERT INTO users (username, email, password) VALUES (:username, :email, :password)";
                $stm = $pdo->prepare($sql);
                $stm->execute([
                  ':username' => $username,
                  ':email' => $email,
                  ':password' => $password
                  ]);
                  
                  $_SESSION['user_id'] = $pdo->lastInsertId();
                  $_SESSION['email'] = $email;
                  //rediriger vers index
                  header("location: index.php");
           }

        } catch (PDOException $err) {
            echo 'erreur :' . $err->getMessage();
        }

    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>mini_blog</title>
</head>
<body>
    <div id="inscrire">
        <h1>S'Inscrire</h1>
        
        <form action="" method="post">
            <?php echo htmlspecialchars($remplir);
                  echo htmlspecialchars($error);
            ?>
                  
            <input type="text" name="username" placeholder="Votre nom :">
            <input type="email" name="email" placeholder="Votre E_mail :">
            <input type="password" name="password" placeholder="Votre mot de passe :">
            <button type="submit">S'Inscrire</button>
        </form>
    </div>
    
</body>
</html>