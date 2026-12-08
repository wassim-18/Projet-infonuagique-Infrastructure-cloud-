# Laboratoires d’infrastructure infonuagique sur Azure

Deux projets pratiques de Wassim Ben Younes, réalisés dans le cadre de l’AEC en infrastructure informatique et cybersécurité au Collège de Bois-de-Boulogne.

## Projet vedette : de la télémétrie IoT à une application web

Un simulateur Python produit des relevés de température et d’humidité. **Azure IoT Hub** reçoit les messages et les achemine vers **Azure Cosmos DB**. Une application **Flask** exécutée localement interroge la base et affiche les relevés.

![Capture du laboratoire : tableau Flask montrant les mesures simulées avec leur horodatage](lab02%20azure-iot-apaaS-lab/docs/screenshots/web.png)

*Capture du laboratoire : données simulées affichées dans l’application Flask locale.*

[Voir le schéma, le code et la configuration du labo IoT](lab02%20azure-iot-apaaS-lab/README.md)

## Deuxième laboratoire : application PHP et MySQL sur Azure

Une page **Apache/PHP** déployée avec **Azure Container Instances** lit les données d’un conteneur **MySQL** distinct et construit un tableau HTML. **phpMyAdmin** sert à administrer la base séparément.

[Voir le labo Azure Container Instances](lab01-azure-aci-php-mysql/README.md)

## Essai distinct : Active Directory entre Azure et AWS

J’ai créé des machines virtuelles et un réseau sur Azure, puis tenté une jonction de machines clientes à un domaine Active Directory entre Azure et AWS. **La jonction n’a pas été validée.** Pour reprendre le diagnostic : confirmer le chemin réseau privé, vérifier la résolution DNS du domaine depuis le client, puis tester la découverte du contrôleur de domaine.

## Compétences mises en pratique

Déploiement de conteneurs sur Azure, intégration de services cloud, administration Linux, configuration MySQL, télémétrie Python, visualisation Flask et documentation technique.

[Notes de cours sur l’infonuagique et la virtualisation](note/r%C3%A9sum%C3%A9e.md) · Projet pédagogique.
