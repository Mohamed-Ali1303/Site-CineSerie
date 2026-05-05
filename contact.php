<?php
$host='localhost'; $user='root'; $pass=''; $dbname='cine_series';
$conn = new mysqli($host,$user,$pass,$dbname);
$message=''; $type='ok';
if($conn->connect_error){ $message="Formulaire indisponible : base de données non connectée."; $type='err'; }
else { $conn->set_charset('utf8mb4'); }
if($_SERVER['REQUEST_METHOD']==='POST' && !$conn->connect_error){
    $nom=trim($_POST['nom'] ?? ''); $email=trim($_POST['email'] ?? ''); $sujet=trim($_POST['sujet'] ?? ''); $msg=trim($_POST['message'] ?? '');
    if($nom==='' || $email==='' || $sujet==='' || $msg===''){ $message='Veuillez remplir tous les champs.'; $type='err'; }
    else{
        $stmt=$conn->prepare('INSERT INTO message_contact (nom,email,sujet,message) VALUES (?,?,?,?)');
        $stmt->bind_param('ssss',$nom,$email,$sujet,$msg);
        if($stmt->execute()){ $message='Message envoyé avec succès.'; } else { $message='Erreur : '.$conn->error; $type='err'; }
    }
}
?>
<!DOCTYPE html><html lang="fr"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Contact - CinéSéries</title><link rel="stylesheet" href="style.css"></head><body>
<header class="topbar"><div class="container nav"><a class="logo" href="index.html">Ciné<span>Séries</span></a><nav class="menu"><a href="index.html">Accueil</a><a href="films.html">Films</a><a href="series.html">Séries</a><a href="genres.html">Genres</a><a href="acteurs.html">Acteurs</a><a href="realisateurs.html">Réalisateurs</a><a href="boutique.php">Boutique</a><a href="panier.html" class="cart-pill">Panier (<span id="cart-count">0</span>)</a><a href="compte.php">Compte</a><a class="active" href="contact.php">Contact</a></nav></div></header>
<section class="section"><div class="container split"><div><h1 class="section-title">Contact</h1><p class="section-subtitle">Formulaire PHP relié à la base MySQL. Les messages sont enregistrés dans la table message_contact.</p><img src="https://images.unsplash.com/photo-1524985069026-dd778a71c7b4?auto=format&fit=crop&w=1000&q=80" alt="Cinéma"></div><form class="form" method="post"><h2>Envoyer un message</h2><?php if($message): ?><div class="alert <?= $type ?>"><?= htmlspecialchars($message) ?></div><?php endif; ?><label>Nom</label><input type="text" name="nom" required><label>Email</label><input type="email" name="email" required><label>Sujet</label><input type="text" name="sujet" required><label>Message</label><textarea name="message" required></textarea><br><br><button class="btn" type="submit">Envoyer</button></form></div></section>
<footer class="footer"><div class="container"><p>© 2026 CinéSéries - Contact PHP</p></div></footer><script src="script.js"></script></body></html>
