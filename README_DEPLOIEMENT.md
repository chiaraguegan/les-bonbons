# Déploiement du site Les Bon-Bons sur Railway

1. Créer un dépôt GitHub **privé**, et envoyer le contenu du dossier du projet (Dockerfile à la racine).
2. Dans Railway, créer un projet, puis un service **MySQL**.
3. Dans le service MySQL, activer temporairement Settings > Networking > Public Access (TCP Proxy) pour importer `bonbon.sql` depuis le PC.
4. Importer le SQL via un client MySQL en utilisant les paramètres publics du service Railway. Le SQL est conservé dans l'archive mais **exclu de l'image Docker**.
5. Ajouter un service Railway depuis le dépôt GitHub. Le Dockerfile sera utilisé.
6. Dans l'onglet Variables du service WEB, configurer :

DB_HOST=${{MySQL.MYSQLHOST}}
DB_PORT=${{MySQL.MYSQLPORT}}
DB_USER=${{MySQL.MYSQLUSER}}
DB_PASSWORD=${{MySQL.MYSQLPASSWORD}}
DB_NAME=${{MySQL.MYSQLDATABASE}}

Si le service MySQL porte un autre nom, remplacer `MySQL` dans ces références.
7. Dans Web > Settings > Networking > Public Networking, générer un domaine avec le port cible **80** (HTTP interne du conteneur ; HTTPS public géré par Railway).
8. Tester les pages et l'accès base. Désactiver l'accès public TCP à MySQL après l'import.

## Sécurité importante
Le site fourni utilise une connexion basée sur nom/prénom/email/rôle **sans mot de passe**, et certaines opérations de stock ne disposent pas de contrôles d'autorisation fiables. Il s'agit d'une démo scolaire : ne pas le publier comme site de production accessible à tous, sans corriger ces vulnérabilités. Les données SQL sont des données de démonstration à vérifier avant publication.
