# Lab 02 : télémétrie IoT Azure et visualisation Flask

## Architecture réalisée

```mermaid
flowchart LR
  A["Capteur simulé en Python"] --> B["Azure IoT Hub"]
  B -->|Routage de télémétrie| C["Azure Cosmos DB (NoSQL)"]
  C -->|Lecture des relevés| D["Application Flask locale"]
  D --> E["Tableau dans le navigateur"]
```

Le simulateur envoie des relevés de température et d’humidité horodatés. IoT Hub les achemine vers Cosmos DB. À chaque chargement de la page, Flask affiche les 20 documents les plus récents selon l’horodatage système de Cosmos DB.

![Capture de l’application Flask locale : mesures simulées avec identifiant et horodatage](docs/screenshots/web.png)

## Reproduire le labo

1. Configurer IoT Hub, le routage et Cosmos DB. Voir les [notes de configuration Azure](infra/azure_setup.md). Flask attend la base `iotdb` et le conteneur `telemetry`.
2. Installer les dépendances dans un environnement Python isolé : `python -m pip install azure-iot-device azure-cosmos flask`.
3. Fournir `IOTHUB_DEVICE_CONN` au simulateur et `COSMOS_CONNSTR` à Flask. `DEVICE_ID` est facultative. Ne pas mettre les chaînes de connexion dans Git ni dans les captures.
4. Lancer `python python/send_telemetry.py` et `python webapp/app.py` dans deux terminaux, depuis le dossier du labo.
5. Ouvrir `http://localhost:5000` et recharger la page pour vérifier l’arrivée des relevés. Utiliser le serveur Flask de développement uniquement en local.

[Simulateur Python](python/send_telemetry.py) · [Application Flask](webapp/app.py)
