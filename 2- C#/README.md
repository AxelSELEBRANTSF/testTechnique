# Exercice : CRUD en C# avec Docker

# CrudApp

## Description

L'objectif de cet exercice est de développer une application web CRUD complète en utilisant C# et .NET. On a choisit d'ajouter un objet **Equipment**.  
Elle permet d’effectuer toutes les opérations CRUD (Créer, Lire, Mettre à jour, Supprimer) sur les équipements via une interface web simpl.
L'application est conçue pour être exécutée entièrement via **Docker**, avec un conteneur pour la base de données PostgreSQL et un conteneur pour l'application web.

## Fonctionnalités

- **Lister les équipements**
- **Créer un nouvel équipement**
- **Modifier un équipement existant**
- **Supprimer un équipement**

Toutes les actions sont accessibles via l’interface web.

## Installation et lancement avec Docker

1. Cloner le projet :  
   ```bash
   git clone https://github.com/AxelSELEBRANTSF/testTechnique.git
   cd "testTechnique/2- C#"
   ```

2. Lancer les conteneurs Docker
    ```bash
    docker-compose up --build
    ```

3. Attendre que la base de données soit prête et que l'application web démarre.

4. Ouvrir votre navigateur et accéder à "http://localhost:5000/Equipments/"

## Notes

L'application applique automatiquement les migrations Entity Framework Core au démarrage du conteneur web.  

Grâce au code suivant dans `Program.cs` :

```csharp
using (var scope = app.Services.CreateScope())
{
    var db = scope.ServiceProvider.GetRequiredService<AppDbContext>();
    db.Database.Migrate();
}
```


