# Exercice de dockerisation et scripting bash

Cet exercice consiste à conteneuriser une application web composée d'un backend PHP (Symfony) et d'un frontend TypeScript (Svelte), en utilisant Docker Compose et des scripts Bash pour l'automatisation.

## Structure du projet

```bash
1- Docker & bash/
├── Back-End/MovieApp              # Application backend PHP (Symfony)
├── Front-end/MovieApp             # Application frontend TypeScript (Svelte)
├── compose.yaml                   # Docker Compose principal (intègre MySQL, backend et frontend)
├── scripts/                       # Scripts Bash pour automatisation (facultatif)
├── db/                            # Commande SQL pour créer les tables et insérer des données factices
└── README.md                      # Ce fichier
```

## Consignes et spécifications

### Docker Compose

* Le fichier `compose.yaml` intègre :

  * Une base de données MySQL avec persistance des données via volumes Docker.
  * Le backend PHP (Symfony) et le frontend TypeScript (Svelte) comme nouveaux services.
* Les services communiquent entre eux grâce à Docker Compose.

### Initialisation des bases de données

* La base principale `MovieApp` est créée automatiquement à la première exécution avec ses tables et ses données initiales.

### Persistance des données

* Les données MySQL sont conservées même après l'arrêt des conteneurs grâce aux volumes Docker.


## Scripts et automatisations (Bash)

Les scripts Bash facilitent certaines tâches répétitives :

* `scripts/start.sh` : démarre l’ensemble du projet (backend + frontend + DB).

## Points respectés

* ✅ Conteneurisation complète du backend Symfony et du frontend Svelte
* ✅ Communication inter-service fonctionnelle
* ✅ Persistance des données après extinction des conteneurs
* ✅ Création automatique des bases de données avec données initiales
* ✅ Installation correcte des packages (`composer install` et `npm install`)

## Commandes utiles

Pour lancer les conteneurs, il suffit d'exécuter :
```bash
docker compose up --build
```

PS! Docker doit être installé

## Accès aux applications

* **Backend Symfony** : [http://localhost:8000](http://localhost:8000)
* **Frontend Svelte** : [http://localhost:5173](http://localhost:5173)
