<?php
$host='localhost'; $user='root'; $pass=''; $dbname='cine_series';
$conn = new mysqli($host,$user,$pass,$dbname);
$produits=[]; $erreur='';
if($conn->connect_error){
    $erreur="Connexion impossible à la base de données. Importez database.sql dans phpMyAdmin.";
} else {
    $conn->set_charset('utf8mb4');
    $sql="SELECT id_produit,titre,type,genre,prix,image,description FROM produit ORDER BY id_produit";
    $res=$conn->query($sql);
    if($res){ while($row=$res->fetch_assoc()){ $produits[]=$row; } }
}
?>
<!DOCTYPE html><html lang="fr"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Boutique - CinéSéries</title><link rel="stylesheet" href="style.css"></head><body>
<header class="topbar"><div class="container nav"><a class="logo" href="index.html">Ciné<span>Séries</span></a><nav class="menu"><a href="index.html">Accueil</a><a href="films.html">Films</a><a href="series.html">Séries</a><a href="genres.html">Genres</a><a href="acteurs.html">Acteurs</a><a href="realisateurs.html">Réalisateurs</a><a class="active" href="boutique.php">Boutique</a><a href="panier.html" class="cart-pill">Panier (<span id="cart-count">0</span>)</a><a href="compte.php">Compte</a><a href="contact.php">Contact</a></nav></div></header>
<section class="section"><div class="container"><h1 class="section-title">Boutique</h1><p class="section-subtitle">Ajoutez des films et séries au panier. Les articles sont chargés depuis MySQL quand la base est installée.</p>
<?php if($erreur): ?><div class="alert err"><?= htmlspecialchars($erreur) ?></div><?php endif; ?>
<div class="grid">
<?php foreach($produits as $p): ?>
<article class="card"><img src="<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['titre']) ?>"><div class="card-content"><span class="tag"><?= htmlspecialchars($p['type']) ?> - <?= htmlspecialchars($p['genre']) ?></span><h3><?= htmlspecialchars($p['titre']) ?></h3><p><?= htmlspecialchars($p['description']) ?></p><div class="price"><?= number_format((float)$p['prix'],2,',',' ') ?> €</div><button class="btn" onclick="addToCart(<?= (int)$p['id_produit'] ?>,'<?= htmlspecialchars($p['titre'], ENT_QUOTES) ?>',<?= (float)$p['prix'] ?>)">Ajouter au panier</button></div></article>
<?php endforeach; ?>
</div></div></section>
<footer class="footer"><div class="container"><p>© 2026 CinéSéries - Boutique PHP + MySQL</p></div></footer><script src="script.js"></script></body></html>
