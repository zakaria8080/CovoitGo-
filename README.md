COVOITGO - Installation locale

1. Copier le dossier CovoitGo dans le dossier racine de votre serveur web.
   Exemple XAMPP : htdocs/CovoitGo
   Exemple Linux Apache : /var/www/html/CovoitGo

2. Démarrer Apache et MySQL.

3. Ouvrir phpMyAdmin, importer le fichier database.sql.
   La base créée s'appelle covoitgo et contient exactement 4 tables.

4. Modifier config/database.php selon votre configuration MySQL :
   host, dbname, username, password.

5. Ouvrir dans le navigateur :
   http://localhost/CovoitGo/

IMPORTANT
- Ce projet est un starter pédagogique. Pour un déploiement réel, ajouter des jetons CSRF à tous les formulaires POST, des règles de limitation des tentatives de connexion, une configuration HTTPS et une gestion de rôles/permissions plus complète.
- Le formulaire de réservation de la liste permet de réserver une place. Pour plusieurs places, adapter le formulaire avec un champ number.
- Pour tester les avis, une réservation doit avoir le statut completed. Dans cette version, ce statut peut être appliqué depuis phpMyAdmin pour les tests pédagogiques.
<<<<<<< HEAD
- Le préfixe /CovoitGo est utilisé dans les liens. Si le dossier porte un autre nom, modifier ce préfixe dans les fichiers.
=======
- Le préfixe /CovoitGo est utilisé dans les liens. Si le dossier porte un autre nom, modifier ce préfixe dans les fichiers.
>>>>>>> 2e2fd475e313c2ff24c5c408752799ac1b76b184
