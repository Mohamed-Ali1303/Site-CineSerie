PROJET CINE SERIES - BTS SIO 1ERE ANNEE

Contenu :
- 7 pages HTML : index, films, series, genres, acteurs, realisateurs, panier
- 3 pages PHP : boutique, compte, contact
- 1 CSS commun : style.css
- 1 JS commun : script.js
- 1 base de donnees : database.sql

Installation avec XAMPP :
1. Copier le dossier cine_series_complet dans htdocs.
2. Lancer Apache et MySQL.
3. Aller dans phpMyAdmin.
4. Importer le fichier database.sql.
5. Ouvrir : http://localhost/cine_series_complet/index.html

Connexion MySQL utilisee dans les pages PHP :
- serveur : localhost
- utilisateur : root
- mot de passe : vide
- base : cine_series

Le panier utilise localStorage. L'inscription et la connexion utilisent la table utilisateur.


MISE A JOUR COMMANDE :
- Le bouton du panier est maintenant 'Passer à l’achat'.
- Si l’utilisateur n’est pas connecté, il est redirigé vers compte.php.
- Si l’utilisateur est connecté, la commande est enregistrée dans les tables commande et ligne_commande.
- Le total est recalculé côté PHP avec les prix de la table produit.
