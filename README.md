
# Billeterie

Site de billeterie Symfony
## Variables d'environement

Avant de lancer le projet sur un serveur vous aurez besoin de mettre les variables suivantes dans un fichier .env.local à la racine du projet


```env
DATABASE_URL="mysql://root:!MOTDEPASSE!@127.0.0.1:3306/BILLETERIE?serverVersion=!VERSION!&charset=utf8mb4"

###> symfony/framework-bundle ###
APP_SECRET=!CLE_CHIFFRAGE!
###< symfony/framework-bundle ###
```

**à changer :** 
- `!MOTDEPASSE!` par votre mot de passe MySQL
- `!VERSION!` par votre version MySQL
- `!CLE_CHIFFRAGE!` par une clé de chiffrage aléatoire
## Lancer en local

Cloner le projet

```bash
  git clone https://github.com/octerry/billeterie
```

Rentrer dans le fichier du projet

```bash
  cd billeterie
```

Installer les dépendances

```bash
  composer install
```

Créer et initialiser la base de donnée

```bash
  php bin/console d:d:c
  php bin/console d:m:m
```

Lancer le serveur

```bash
  symfony serve
```

