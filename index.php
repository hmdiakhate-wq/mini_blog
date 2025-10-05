<?php
session_start();
require_once 'bdd.php';

// Récupérer tous les articles
$articles = $pdo->query("
    SELECT posts.id, posts.title, posts.content, posts.created_at, users.username
    FROM posts
    JOIN users ON posts.user_id = users.id
    ORDER BY posts.created_at DESC
")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Mini Blog</title>
<link rel="stylesheet" href="style.css">
<style>
#affiche_art { display: grid; grid-template-columns: repeat(auto-fill, minmax(350px, 1fr)); gap:20px; margin:30px auto; max-width:1200px; padding:10px;}
.bloc { background:#fff; border-radius:12px; box-shadow:0 4px 10px rgba(0,0,0,0.1); padding:20px; transition:0.2s; }
.bloc:hover { transform: translateY(-5px); box-shadow:0 8px 18px rgba(0,0,0,0.15);}
.bloc-header { display:flex; justify-content:space-between; align-items:center; margin-bottom:10px;}
.auteur { font-weight:bold; color:#333; }
.date { color:#888; font-size:14px;}
.titre { font-size:22px; margin:10px 0; color:#222;}
.contenu { font-size:16px; color:#444; line-height:1.6;}
.comment-btn { text-align:right; margin-top:10px; }
.btn-comment { padding:8px 15px; background:#007BFF; color:white; border-radius:8px; text-decoration:none; transition:0.2s;}
.btn-comment:hover { background:#0056b3; }
</style>
</head>
<body>

<div id="lien">
    <a href="index.php">Accueil</a>
    <a href="posts.php">Post</a>
</div>

<div id="affiche_art">
<?php foreach ($articles as $article): ?>
    <div class="bloc">
        <div class="bloc-header">
            <h3 class="auteur"><?= htmlspecialchars($article['username']) ?></h3>
            <span class="date"><?= date("d M Y à H:i", strtotime($article['created_at'])) ?></span>
        </div>
        <h2 class="titre"><?= htmlspecialchars($article['title']) ?></h2>
        <p class="contenu"><?= nl2br(htmlspecialchars($article['content'])) ?></p>

        <!-- Bouton pour aller à la page commentaires -->
        <div class="comment-btn">
            <a href="commentaire.php?post_id=<?= $article['id'] ?>" class="btn-comment">💬 Commenter</a>
        </div>
    </div>
<?php endforeach; ?>
</div>

</body>
</html>
