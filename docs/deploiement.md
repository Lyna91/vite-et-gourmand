# Documentation de déploiement – Vite & Gourmand

## 1. Hébergement choisi

Pour l'hébergeur, j'ai choisi OVH avec un VPS (serveur privé virtuel) avec une offre mensuelle

- 2 vCores, 4 Go RAM, 40 Go SSD NVMe
- Sauvegarde quotidienne
- Trafic illimité
- 500 Mbit/s bande passante publique.

Je suis partie sur un VPS qui prend en charge et fait tourner Docker, MongoDB et MySQL, contrairement aux serveurs mutualisés.

L'abonnement me coûte 5,39€ TTC par mois renouvelable tous les mois et sans engagement.

Le serveur marche sur le système Ubuntu version 24.04 (je l'ai choisi dans les options lors de l'achat)

Le serveur est basé en France à Strasbourg, un avantage pour le RGPD pour les données clients.

## 2. Sécurisation du serveur

Une connexion au serveur via une clé SSH : afin de ne pas avoir de soucis de piratage de mot de passe, la connexion sur le serveur se fait via la clé SSH. Il y a 2 clés (publique avec .pub pour le serveur / et privée sans .pub qui reste sur mon PC).

Je me connecte au serveur via

```bash
ssh -i ~/.ssh/id_ed25519_vps ubuntu@152.228.135.220
```

J'ai par ailleurs désactivé la connexion par mot de passe ainsi qu'en root. J'ai écrit "PasswordAuthentication no et PermitRootLogin no" avec nano dans le fichier `/etc/ssh/sshd_config.d/01-securite.conf.`

J'ai désactivé ces connexions pour contrer les attaques de bot qui essayent de deviner les mots de passe. Pour root, étant le premier à être attaqué il a été désactivé pour cette raison. On passe par ubuntu, puis sudo si c’est nécessaire.

J'ai également activé le pare-feu `ufw` pour plus de sécurité. Tout ce qui entre est refusé sauf SSH (22), HTTP (80) et HTTPS (443).

## 3. Installation de Docker

Pour installer Docker, j'ai utilisé la documentation sur le site : https://docs.docker.com/engine/install/ubuntu#install-using-the-repository

Pour utiliser Docker sans `sudo`, j’ai ajouté l’utilisateur `ubuntu` au groupe docker :

```bash
sudo usermod -aG docker ubuntu
```

Une fois validé, il faut faire une déconnexion et reconnexion pour que cela soit bien pris en compte.

Vérification que Docker fonctionne via `hello-world`.

```bash
docker --version          # Docker version 29.9.1
docker compose version    # Docker Compose version v5.6.0
docker run hello-world    # affiche « Hello from Docker! »
```

## 4. Mise en ligne de l'application

### a. Récupération du code depuis GitHub

```bash
git clone https://github.com/Lyna91/vite-et-gourmand.git
cd vite-et-gourmand
```

Pas besoin d'avoir une clé GitHub puisque le dépôt est public.

### b. Création du fichier .env pour le serveur

```bash
cp .env.example .env
chmod 600 .env
```

On copie avec cp le fichier `.env.example` pour créer le .env qu'on remplit après.

Avec le `chmod 600`, seul l'utilisateur ubuntu peut lire et modifier le fichier. Les autres comptes du serveur ne peuvent pas lire les mots de passe.

Les mots de passe sont générés avec `openssl rand -hex 24` qui produit une suite aléatoire de 48 caractères (chiffres et lettres de a à f).

C'est une sécurité en plus : les mots de passe sont différents du local parce que si l’un des deux fuite, l’autre reste protégé.

Les deux réglages qui changent par rapport au local :

| Variable    | Local       | Serveur    |
| ----------- | ----------- | ---------- |
| `HTTP_PORT` | 8080        | 80         |
| `PHP_ENV`   | development | production |

`80` est le port standard du web. Grâce à lui, on tape l’adresse sans :8080.

`PHP_ENV` : en production, les erreurs PHP sont masquées aux visiteurs, parce qu’elles pourraient révéler des informations sur le code. (en mode development en local)

Le fichier `.env` pour le serveur contient les mots de passe mais n'est jamais envoyé sur GitHub grâce au `.gitignore`.

### c. Lancer les conteneurs

On lance Docker avec les commandes suivantes :

```bash
docker compose up -d --build
docker compose ps
```

`-d` pour lancer les conteneurs en arrière plan, `--build` qui construit l'image PHP à partir du Dockerfile

`docker compose ps` affiche le nombre de conteneurs et l'état de fonctionnement, 5 conteneurs (php, nginx, mysql, mongo, mailpit) à l’état Up.

Seul nginx publie des ports ouverts sur Internet (80 et 443). MySQL et MongoDB ne sont pas joignables depuis Internet, et Mailpit n'écoute que sur `127.0.0.1` (le serveur lui-même).

Le dossier `vendor/` (les bibliothèques installées par Composer : PHPMailer, bibliothèque MongoDB) n'est pas dans Git : Composer le recrée à partir de `composer.json` et `composer.lock`. Il faut donc installer les dépendances dans le conteneur PHP :

```bash
docker compose exec php composer install --no-dev --optimize-autoloader
```

`--no-dev` n'installe pas les outils de développement, `--optimize-autoloader` accélère le chargement des classes en production.

### d. Importer la base de données

On va chercher le fichier `creation.sql` pour l'envoyer dans le conteneur MySQL.

Au premier lancement, MySQL met environ 30 secondes à démarrer. On attend le message `ready for connections` :

```bash
docker compose logs mysql | tail -3
```

Import du fichier dans le conteneur MySQL :

```bash
docker compose exec -T mysql sh -c 'mysql -uroot -p"$MYSQL_ROOT_PASSWORD" --default-character-set=utf8mb4 "$MYSQL_DATABASE"' < sql/creation.sql
```

Vérification :

```bash
docker compose exec mysql sh -c 'mysql -uroot -p"$MYSQL_ROOT_PASSWORD" "$MYSQL_DATABASE" -e "SHOW TABLES;"'
```

Le mot de passe n'est jamais tapé dans la commande parce que `$MYSQL_ROOT_PASSWORD` est lu dans le conteneur, qui le reçoit du fichier `.env`

Avec `utf8mb4`, les accents s'afficheront correctement. On attend un résultat de 15 tables.

### e. Vérifier

On vérifie dans le navigateur que tout fonctionne avec l'adresse du site : https://vite-et-gourmand.lynamaker.fr (voir la partie 6 pour le nom de domaine et le HTTPS).

J'ai vérifié que le site fonctionne via les pages accueil, menus, détail d’un menu, page 404.

Avec la commande :

```bash
docker compose exec php php -i | grep display_errors   # attendu : display_errors => Off => Off
```

On vérifie que les erreurs PHP sont masquées.

## 5. Mettre le site à jour

### a. Le déploiement automatique (GitHub Actions)

Depuis le 23 décembre 2026, la mise à jour du site est automatique. Je fusionne toujours mon travail avec des pull requests (feature → `dev` → `main`), et à chaque fusion dans `main`, GitHub Actions se connecte au serveur et lance lui-même les commandes de mise à jour.

Le déploiement est décrit dans le fichier `.github/workflows/deploy.yml` :

- il se lance à chaque `push` sur `main`, ou à la main avec le bouton « Run workflow » de l'onglet Actions (`workflow_dispatch`) ;
- `concurrency` empêche deux déploiements de modifier le serveur en même temps.

**Étape 1 : préparer la connexion SSH.** La clé de déploiement est écrite dans un fichier à partir des secrets GitHub, avec `chmod 600` (SSH refuse une clé privée lisible par d'autres). Puis `ssh-keyscan` récupère la clé publique du serveur, et le workflow compare son empreinte avec celle que j'ai vérifiée moi-même (`SHA256:VBgli0kkgVrTnnHmUkRJ3m6XLmcq8h+6zdqHldoWz+Q`). Si elles sont différentes, le déploiement s'arrête : GitHub ne se connecte qu'à mon vrai serveur, jamais à un autre.

**Étape 2 : mettre le site à jour.** GitHub se connecte au serveur et lance :

```bash
set -e
cd /home/ubuntu/vite-et-gourmand
git pull origin main
docker compose up -d --build
docker compose exec -T php composer install --no-dev --optimize-autoloader
docker compose restart nginx
```

`set -e` arrête le script à la première erreur : le déploiement apparaît alors en échec au lieu de continuer comme si de rien n'était. `-T` est nécessaire pour `docker compose exec` quand personne n'est devant un terminal.

### b. La clé de déploiement

GitHub utilise une clé SSH réservée au déploiement, différente de ma clé personnelle. Je l'ai créée sur mon PC, sans phrase secrète (GitHub ne pourrait pas la taper), puis autorisée sur le serveur :

```bash
ssh-keygen -t ed25519 -f ~/.ssh/deploy_vite_gourmand -N "" -C "github-actions-deploy"
ssh-copy-id -i ~/.ssh/deploy_vite_gourmand.pub ubuntu@vite-et-gourmand.lynamaker.fr
```

Si cette clé fuyait un jour, il suffirait de la retirer du fichier `~/.ssh/authorized_keys` du serveur, sans toucher à mon propre accès.

### c. Les secrets GitHub

Les informations sensibles sont rangées dans les secrets du dépôt (Settings → Secrets and variables → Actions) :

| Secret            | Contenu                      |
| ----------------- | ---------------------------- |
| `SSH_HOST`        | l'adresse du serveur         |
| `SSH_USER`        | l'utilisateur du serveur     |
| `SSH_PRIVATE_KEY` | la clé privée de déploiement |

Un secret est chiffré : GitHub ne l'affiche plus jamais après l'enregistrement, et le remplace par `***` dans les journaux du déploiement.

### d. Suivre un déploiement

Dans l'onglet **Actions** du dépôt : une coche verte signifie que le serveur est à jour, une croix rouge qu'une étape a échoué (le détail est dans le journal de l'étape). GitHub envoie aussi un mail en cas d'échec.

### e. Mise à jour manuelle (en secours)

Si GitHub Actions était indisponible, je peux toujours mettre le site à jour à la main sur le serveur :

```bash
cd ~/vite-et-gourmand
git pull
docker compose up -d --build
docker compose exec php composer install --no-dev --optimize-autoloader
docker compose restart nginx
```

Le redémarrage de Nginx évite l'**erreur 502** : après la recréation du conteneur PHP, Nginx essaie parfois encore de joindre l'ancien.

**Attention** : ne jamais lancer `docker compose down -v` : le `-v` supprime les volumes, donc toutes les données de la base (commandes, comptes clients…).

`git pull` ne touche pas au `.env` du serveur, puisqu'il n'est pas dans Git.

### f. Modifier la structure de la base

`creation.sql` n'est lu qu'à la première installation. Quand j'ajoute une table plus tard, la base du serveur ne la crée pas toute seule, et je ne peux pas relancer le script sans effacer les vraies données. Je lance donc seulement la nouvelle commande `CREATE TABLE` dans la console MySQL du serveur, **avant** de fusionner le code dans `main`. Sinon, le code en ligne chercherait une table qui n'existe pas encore.

Exemple le 23 décembre 2026, avec la table `tentative_connexion` (limitation des tentatives de connexion), créée sur le serveur avant le déploiement. J'ajoute aussi la table à `creation.sql`, pour que l'installation complète reste à jour.

## 6. Nom de domaine et HTTPS

### a. Le nom de domaine

J'ai acheté le nom de domaine `lynamaker.fr` chez OVH, pour tout centraliser chez le même hébergeur. J'ai créé le sous-domaine `vite-et-gourmand.lynamaker.fr` avec un enregistrement DNS de type **A**, qui pointe vers l'adresse IP du VPS.

### b. Le certificat HTTPS (Let's Encrypt)

Le HTTPS chiffre les échanges entre le navigateur et le serveur : les mots de passe ne circulent plus en clair. Le certificat est gratuit et fourni par Let's Encrypt, avec l'outil `certbot`, installé sur le serveur.

J'ai utilisé le mode `--standalone` : certbot lance son propre petit serveur web sur le port 80 pour prouver que le domaine est bien à moi. Comme Nginx occupe déjà ce port, les options `--pre-hook` et `--post-hook` arrêtent Nginx avant et le relancent après :

```bash
sudo certbot certonly --standalone -d vite-et-gourmand.lynamaker.fr \
  --pre-hook "docker compose --project-directory /home/ubuntu/vite-et-gourmand stop nginx" \
  --post-hook "docker compose --project-directory /home/ubuntu/vite-et-gourmand start nginx"
```

`--project-directory` indique le dossier du projet : une première version avec `cd` dans le hook était refusée par certbot.

Le certificat est valable 90 jours. Le renouvellement est automatique, et je l'ai testé avec :

```bash
sudo certbot renew --dry-run
```

### c. La configuration de production

La configuration de production s'ajoute par-dessus celle du local, dans le fichier `docker-compose.prod.yml` :

- Nginx publie aussi le port **443** (HTTPS) ;
- il utilise la configuration `docker/nginx/prod.conf`, qui redirige tout le HTTP (et l'adresse IP) vers `https://vite-et-gourmand.lynamaker.fr` et active le certificat ;
- les certificats du serveur (`/etc/letsencrypt`) sont partagés avec le conteneur Nginx, en lecture seule.

Pour que Docker utilise automatiquement les deux fichiers, j'ai ajouté cette ligne dans le `.env` du serveur (et seulement du serveur) :

```bash
COMPOSE_FILE=docker-compose.yml:docker-compose.prod.yml
```

Ainsi, un simple `docker compose up -d` suffit sur le serveur, sans avoir à préciser les fichiers à chaque commande.

## 7. Consulter les mails (Mailpit)

En production aussi, les mails sont capturés par Mailpit (aucun vrai mail n'est envoyé). Mailpit n'écoute que sur `127.0.0.1`, il n'est donc pas accessible depuis Internet. Pour le consulter, j'ouvre depuis mon PC, dans un terminal à part, un **tunnel SSH**, qui fait passer la connexion de façon chiffrée par mon accès au serveur :

```bash
ssh -i ~/.ssh/id_ed25519_vps -L 8026:127.0.0.1:8025 ubuntu@152.228.135.220
```

Tant que ce terminal reste ouvert, Mailpit est consultable sur http://localhost:8026.

## 8. Problèmes rencontrés pendant la mise en place du déploiement automatique

- **« No jobs were run » sur toutes les branches** : le fichier `deploy.yml` avait été commité vide. Quand GitHub ne peut pas lire un workflow, il signale une erreur à chaque push, même sur les branches qu'il ne surveille pas.
- **« Invalid workflow file … line 11 »** : une erreur d'indentation. J'ai remplacé tout le contenu et vérifié que VS Code utilisait bien des espaces et pas des tabulations.
- **« Host key verification failed » (code 255)** : GitHub ne reconnaissait pas le serveur. Le code 255 est celui de SSH quand la connexion échoue. J'ai remplacé le copier-coller de la clé du serveur par `ssh-keyscan` avec une comparaison de l'empreinte, plus fiable et tout aussi sûr.
- **La clé privée incomplète** : j'avais oublié les lignes `-----BEGIN…` et `-----END…` en la copiant dans le secret. SSH ne reconnaît pas une clé sans elles.

## 9. Améliorations prévues

- **Un vrai serveur d'envoi de mails (SMTP)** : remplacer Mailpit par un service d'envoi réel ; le code est prêt, il suffit de changer les variables `SMTP_` du `.env`.
- **Des sauvegardes de la base de données** : la sauvegarde OVH copie tout le serveur, mais un export régulier de la base avec `mysqldump` permet de restaurer seulement les données.
- **Les mises à jour du système** : le serveur signale des mises à jour de sécurité et un redémarrage nécessaire. Il faut les appliquer régulièrement (`sudo apt update && sudo apt upgrade`, puis `sudo reboot`), en vérifiant ensuite que les conteneurs redémarrent.
- **Restreindre la clé de déploiement** : dans `authorized_keys`, on peut limiter ce que la clé a le droit de faire, pour qu'elle ne serve qu'au déploiement.