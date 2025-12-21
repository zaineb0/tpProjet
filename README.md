## 🎯 Objectifs pédagogiques

Ce mini-projet a pour objectif de permettre à l’étudiant de :
- Comprendre l’architecture MVC de Laravel
- Mettre en œuvre les opérations CRUD
- Créer et documenter une API REST
- Manipuler une base de données MySQL
- Structurer un projet Laravel de manière professionnelle

## 🗂️ Structure du projet

Le projet est organisé comme suit :

- app/Models : contient le modèle Contact  
- app/Http/Controllers : contient le contrôleur ContactController  
- resources/views/contacts : contient les vues Blade  
- routes/web.php : routes web de l’application  
- routes/api.php : routes API  
- database/migrations : structure de la base de données

## 🧾 Description de la base de données

La base de données contient une table principale :

### Table : contacts

| Champ      | Type      | Description                       |
|------------|-----------|-----------------------------------|
| id         | bigint    | Identifiant du contact            |
| name       | string    | Nom du contact                    |
| email      | string    | Adresse email                     |
| phone      | string    | Numéro de téléphone               |
| category   | string    | Catégorie (ami, famille, travail) |
| created_at | timestamp | Date de création                  |
| updated_at | timestamp | Date de mise à jour               |

## 🖥️ Interface utilisateur

L’interface utilisateur est développée avec Blade et Bootstrap.
Elle permet une navigation simple entre :
- La liste des contacts
- L’ajout d’un contact
- La modification d’un contact
- La suppression d’un contact

## 🧪 Tests et vérifications

Les fonctionnalités suivantes ont été testées :
- Ajout d’un contact
- Modification d’un contact
- Suppression d’un contact
- Affichage de la liste des contacts


## 🏁 Conclusion

Ce projet de gestion des contacts constitue une première approche pratique du framework Laravel.
Il permet de consolider les notions de développement web backend, de bases de données et de conception
d’API REST dans un cadre académique.

