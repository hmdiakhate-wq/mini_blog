<?php
session_start();
require_once 'bdd.php';

if (!isset($_GET['post_id'])) die("Article introuvable");
$post_id = (int)$_GET['post_id'];

// Récupérer l'article
$stmt = $pdo->prepare("SELECT posts.*, users.username FROM posts JOIN users ON posts.user_id = users.id WHERE posts.id = ?");
$stmt->execute([$post_id]);
$article = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$article) die("Article introuvable");

// Ajouter un commentaire
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['comment'])) {
    if (!isset($_SESSION['user_id'])) die("Non connecté");
    $user_id = $_SESSION['user_id'];
    $comment = trim($_POST['comment']);
    if ($comment !== "") {
        $sql = $pdo->prepare("INSERT INTO comments (user_id, post_id, content, created_at) VALUES (?, ?, ?, NOW())");
        $sql->execute([$user_id, $post_id, $comment]);
        header("Location: commentaire.php?post_id=".$post_id);
        exit;
    }
}

// Récupérer les commentaires existants
$stmt = $pdo->prepare("
    SELECT comments.*, users.username
    FROM comments
    JOIN users ON comments.user_id = users.id
    WHERE comments.post_id = ?
    ORDER BY comments.created_at ASC
");
$stmt->execute([$post_id]);
$comments = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Commentaires</title>
<link rel="stylesheet" href="style.css">
<style>
body { font-family:sans-serif; max-width:800px; margin:auto; padding:20px;}
.bloc { background:#fff; border-radius:12px; padding:20px; box-shadow:0 4px 10px rgba(0,0,0,0.1); margin-bottom:20px;}
.commentaires { margin-top:20px;}
.commentaires p { border-bottom:1px solid #eee; padding:5px 0;}
.comment-form { margin-top:15px; display:flex; gap:10px;}
.comment-form input { flex:1; padding:8px; border:1px solid #ccc; border-radius:6px;}
.comment-form button { padding:8px 12px; border:none; background:#28a745; color:white; border-radius:6px; cursor:pointer;}
.comment-form button:hover { background:#218838;}
</style>
</head>
<body>
<!--
<div class="bloc">
    <h2><?= htmlspecialchars($article['title']) ?></h2>
    <p><?= nl2br(htmlspecialchars($article['content'])) ?></p>
    <p><em>Publié par <?= htmlspecialchars($article['username']) ?> le <?= date("d M Y H:i", strtotime($article['created_at'])) ?></em></p>
</div>-->

<div class="commentaires">
    <h3>Commentaires :</h3>
    <?php if ($comments): ?>
        <?php foreach ($comments as $c): ?>
            <p><strong><?= htmlspecialchars($c['username']) ?> :</strong> <?= nl2br(htmlspecialchars($c['content'])) ?> <span style="color:#888;font-size:12px;">(<?= date("d M Y H:i", strtotime($c['created_at'])) ?>)</span></p>
        <?php endforeach; ?>
    <?php else: ?>
        <p>Aucun commentaire pour le moment.</p>
    <?php endif; ?>
</div>

<?php if (isset($_SESSION['user_id'])): ?>
<form class="comment-form" method="post">
    <input type="text" name="comment" placeholder="Écrire un commentaire..." required>
    <button type="submit">Envoyer</button>
</form>
<?php else: ?>
<p><em>Connectez-vous pour commenter.</em></p>
<?php endif; ?>

</body>
</html>
