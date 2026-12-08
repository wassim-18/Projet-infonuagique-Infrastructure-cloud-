# Lab 01 : application PHP et MySQL sur Azure Container Instances

## Objectif

Séparer le serveur web de la base de données et vérifier qu’une application PHP peut lire des données dans un autre conteneur Azure.

```mermaid
flowchart LR
  A["Navigateur"] --> B["Apache et PHP (ACI)"]
  B --> C["MySQL 8 (ACI)"]
  D["phpMyAdmin (ACI)"] --> C
```

phpMyAdmin sert à administrer la base. Il n’est pas un intermédiaire entre PHP et MySQL.

## Déploiement et validation

1. Préparer MySQL 8 et importer le [script SQL](sql/init.sql).
2. Créer un compte réservé à l’application, avec accès en lecture à la table `clients`.
3. Fournir les variables ci-dessous et déployer [la page PHP](app/index.php) avec l’extension `mysqli`.
4. Vérifier que la page affiche les enregistrements attendus. Une table vide affiche « Aucun résultat ».

| Variable | Rôle |
|---|---|
| `DB_HOST` | Nom DNS ou adresse privée de MySQL |
| `DB_NAME` | Nom de la base défini dans le script SQL |
| `DB_USER` | Compte MySQL réservé à l’application |
| `DB_PASSWORD` | Mot de passe fourni par le mécanisme sécurisé du déploiement |

Ne pas inclure de secret dans Git. Ne pas exposer les ports MySQL ni l’interface phpMyAdmin sur Internet pour ce labo.
