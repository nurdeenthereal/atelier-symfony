# Atelier Solidaire (Symfony 8.2)

Devoir ISMAGI L3 Développement : Framework PHP (Laravel et Symfony), Dr Paul Mbilong.

- **Nom :** <ton nom complet>
- **Groupe :** <ton groupe>
- **Version de PHP :** 8.4.27 (Symfony v8.2.2)

## Lancer le projet sur une autre machine

```bash
composer install
php bin/console doctrine:migrations:migrate -n
php bin/console doctrine:fixtures:load -n
php -S 0.0.0.0:8000 -t public
```

Puis ouvrir http://localhost:8000.

Il faut aussi un fichier `.env.local` avec une valeur pour `APP_SECRET`
(nécessaire à la connexion et aux liens signés) :

```
APP_SECRET=une_longue_chaine_aleatoire
```

## Comptes de connexion

| Compte | Mot de passe | Rôles |
|---|---|---|
| test@example.com (bénévole) | password | ROLE_USER |
| technicien@example.com | password | ROLE_TECHNICIEN (et ROLE_USER) |

## Captures des pages

Les captures sont dans le dossier `docs/captures/`.

## Ce qui ne fonctionne pas

<à compléter honnêtement : par exemple « Tout fonctionne » ou la liste de ce qui manque>