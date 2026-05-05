<?php
session_start();
$host='localhost'; $user='root'; $pass=''; $dbname='cine_series';
$conn = new mysqli($host,$user,$pass,$dbname);
$message=''; $type='ok';
if($conn->connect_error){ $message="Erreur : impossible de se connecter à MySQL. Vérifiez XAMPP et importez database.sql."; $type='err'; }
else { $conn->set_charset('utf8mb4'); }


// Traitement AJAX du panier : enregistre la commande en base de données.
if(isset($_GET['action']) && $_GET['action'] === 'commande'){
    header('Content-Type: application/json; charset=utf-8');

    if($conn->connect_error){
        echo json_encode(['status'=>'error','message'=>'Connexion à la base de données impossible.']);
        exit;
    }

    if(!isset($_SESSION['user_id'])){
        echo json_encode(['status'=>'not_connected','message'=>'Utilisateur non connecté.']);
        exit;
    }

    $data = json_decode(file_get_contents('php://input'), true);
    $panier = $data['panier'] ?? [];

    if(empty($panier) || !is_array($panier)){
        echo json_encode(['status'=>'error','message'=>'Panier vide.']);
        exit;
    }

    $conn->begin_transaction();

    try{
        $total = 0;
        $lignes = [];

        foreach($panier as $item){
            $id_produit = intval($item['id'] ?? 0);
            $quantite = intval($item['qty'] ?? 0);

            if($id_produit <= 0 || $quantite <= 0){
                throw new Exception('Produit invalide dans le panier.');
            }

            $stmt = $conn->prepare('SELECT id_produit, prix FROM produit WHERE id_produit = ?');
            $stmt->bind_param('i', $id_produit);
            $stmt->execute();
            $res = $stmt->get_result();
            $produit = $res->fetch_assoc();

            if(!$produit){
                throw new Exception('Un produit du panier n’existe pas dans la base de données.');
            }

            $prix = floatval($produit['prix']);
            $total += $prix * $quantite;
            $lignes[] = ['id_produit'=>$id_produit, 'quantite'=>$quantite, 'prix'=>$prix];
        }

        $id_utilisateur = intval($_SESSION['user_id']);
        $statut = 'Validée';
        $stmt = $conn->prepare('INSERT INTO commande (total, statut, id_utilisateur) VALUES (?, ?, ?)');
        $stmt->bind_param('dsi', $total, $statut, $id_utilisateur);
        $stmt->execute();
        $id_commande = $stmt->insert_id;

        $stmtLigne = $conn->prepare('INSERT INTO ligne_commande (id_commande, id_produit, quantite, prix_unitaire) VALUES (?, ?, ?, ?)');
        foreach($lignes as $ligne){
            $stmtLigne->bind_param('iiid', $id_commande, $ligne['id_produit'], $ligne['quantite'], $ligne['prix']);
            $stmtLigne->execute();
        }

        $conn->commit();
        echo json_encode(['status'=>'ok','id_commande'=>$id_commande,'total'=>number_format($total,2,'.','')]);
        exit;
    }
    catch(Exception $e){
        $conn->rollback();
        echo json_encode(['status'=>'error','message'=>$e->getMessage()]);
        exit;
    }
}

if(isset($_GET['logout'])){ session_destroy(); header('Location: compte.php'); exit; }

if($_SERVER['REQUEST_METHOD']==='POST' && !$conn->connect_error){
    $action=$_POST['action'] ?? '';
    if($action==='register'){
        $nom=trim($_POST['nom'] ?? ''); $prenom=trim($_POST['prenom'] ?? ''); $email=trim($_POST['email'] ?? ''); $mdp=$_POST['mot_de_passe'] ?? '';
        if($nom==='' || $prenom==='' || $email==='' || $mdp===''){ $message='Tous les champs sont obligatoires.'; $type='err'; }
        elseif(!filter_var($email,FILTER_VALIDATE_EMAIL)){ $message='Adresse email invalide.'; $type='err'; }
        else{
            $hash=password_hash($mdp,PASSWORD_DEFAULT);
            $stmt=$conn->prepare('INSERT INTO utilisateur (nom,prenom,email,mot_de_passe) VALUES (?,?,?,?)');
            $stmt->bind_param('ssss',$nom,$prenom,$email,$hash);
            if($stmt->execute()){ $_SESSION['user_id']=$stmt->insert_id; $_SESSION['prenom']=$prenom; $_SESSION['email']=$email; $message='Compte créé avec succès. Vous êtes connecté.'; }
            else { $message=($conn->errno==1062)?'Cet email est déjà utilisé.':'Erreur inscription : '.$conn->error; $type='err'; }
        }
    }
    if($action==='login'){
        $email=trim($_POST['email'] ?? ''); $mdp=$_POST['mot_de_passe'] ?? '';
        $stmt=$conn->prepare('SELECT id_utilisateur,prenom,email,mot_de_passe FROM utilisateur WHERE email=?');
        $stmt->bind_param('s',$email); $stmt->execute(); $res=$stmt->get_result(); $u=$res->fetch_assoc();
        if($u && password_verify($mdp,$u['mot_de_passe'])){ $_SESSION['user_id']=$u['id_utilisateur']; $_SESSION['prenom']=$u['prenom']; $_SESSION['email']=$u['email']; $message='Connexion réussie.'; }
        else { $message='Email ou mot de passe incorrect.'; $type='err'; }
    }
}
?>
<!DOCTYPE html><html lang="fr"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Compte - CinéSéries</title><link rel="stylesheet" href="style.css"></head><body>
<header class="topbar"><div class="container nav"><a class="logo" href="index.html">Ciné<span>Séries</span></a><nav class="menu"><a href="index.html">Accueil</a><a href="films.html">Films</a><a href="series.html">Séries</a><a href="genres.html">Genres</a><a href="acteurs.html">Acteurs</a><a href="realisateurs.html">Réalisateurs</a><a href="boutique.php">Boutique</a><a href="panier.html" class="cart-pill">Panier (<span id="cart-count">0</span>)</a><a class="active" href="compte.php">Compte</a><a href="contact.php">Contact</a></nav></div></header>
<section class="section"><div class="container"><h1 class="section-title">Espace utilisateur</h1><p class="section-subtitle">Créez un compte ou connectez-vous. Les mots de passe sont sécurisés avec password_hash.</p>
<?php if($message): ?><div class="alert <?= $type ?>"><?= htmlspecialchars($message) ?></div><?php endif; ?>
<?php if(isset($_SESSION['user_id'])): ?>
<div class="card"><div class="card-content"><h2>Bonjour <?= htmlspecialchars($_SESSION['prenom']) ?> 👋</h2><p class="muted">Vous êtes connecté avec l'adresse <?= htmlspecialchars($_SESSION['email']) ?>.</p><div class="pill-row"><a class="btn" href="panier.html">Voir mon panier</a><a class="btn danger" href="compte.php?logout=1">Se déconnecter</a></div></div></div>
<?php else: ?>
<div class="tabs"><form class="form" method="post"><h2>Créer un compte</h2><input type="hidden" name="action" value="register"><label>Nom</label><input type="text" name="nom" required><label>Prénom</label><input type="text" name="prenom" required><label>Email</label><input type="email" name="email" required><label>Mot de passe</label><input type="password" name="mot_de_passe" required><br><br><button class="btn" type="submit">Créer mon compte</button></form>
<form class="form" method="post"><h2>Connexion</h2><input type="hidden" name="action" value="login"><label>Email</label><input type="email" name="email" required><label>Mot de passe</label><input type="password" name="mot_de_passe" required><br><br><button class="btn" type="submit">Se connecter</button></form></div>
<?php endif; ?>
</div></section><footer class="footer"><div class="container"><p>© 2026 CinéSéries - Compte PHP + MySQL</p></div></footer><script src="script.js"></script></body></html>
