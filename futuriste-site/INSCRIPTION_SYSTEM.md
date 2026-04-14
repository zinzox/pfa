# Système d'Inscription - SkillSwap

## 📋 Vue d'ensemble

Le système d'inscription est complètement fonctionnel avec:
- ✅ Base de données MySQL
- ✅ Validation sécurisée des données
- ✅ Hashage sécurisé des mots de passe
- ✅ Détection des emails en doublon
- ✅ Panel d'administration pour voir tous les inscrits

## 🚀 Fichiers créés/modifiés

### **inscription.html** (modifié)
- Formulaire qui poste les données vers `inscription.php`
- Champs avec attributs `name` pour la transmission POST
- Validation HTML5 côté client

### **inscription.php** (nouveau)
- Reçoit et valide les données du formulaire
- Vérifie les emails en doublon
- Hache les mots de passe avec `password_hash()`
- Enregistre l'utilisateur dans la base de données
- Gère les erreurs et confirme le succès

### **admin-users.php** (nouveau)
- Affiche tous les utilisateurs inscrits
- Vue d'ensemble avec statistiques
- Tableau complet avec tous les détails
- Design responsif et moderne

### **config.php** (modifié)
- Ajout de la table `utilisateurs` avec tous les champs

## 📊 Structure de la table `utilisateurs`

```sql
CREATE TABLE utilisateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    prenom VARCHAR(100) NOT NULL,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    telephone VARCHAR(20),
    niveau VARCHAR(100),           -- Licence 1, Master 2, etc.
    filiere VARCHAR(100),          -- Développement Web, etc.
    mot_de_passe VARCHAR(255) NOT NULL,  -- Hashé avec password_hash()
    bio LONGTEXT,                  -- Présentation rapide
    accepte_conditions TINYINT(1),
    date_inscription TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    statut VARCHAR(50) DEFAULT 'actif',
    INDEX idx_email (email),
    INDEX idx_date (date_inscription)
)
```

## 🛡️ Sécurité

### Protection contre les injections SQL
- Utilisation de **Prepared Statements** avec `bind_param()`
- Aucune concaténation de variables dans les requêtes

### Protection des mots de passe
- **Hashage fort** avec `password_hash(PASSWORD_DEFAULT)`
- Chaque mot de passe est unique (algorithme bcrypt)
- Jamais stockés en clair

### Protection XSS
- Utilisation de `htmlspecialchars()` dans le panel admin
- Échappement des caractères spéciaux

### Validation des données
```php
- Email: filter_var($email, FILTER_VALIDATE_EMAIL)
- Longueur mot de passe: minimum 8 caractères
- Vérification des champs obligatoires
- Détection des emails en doublon
```

## 🌐 URLs d'accès

### Formulaire d'inscription (formulaire)
```
http://localhost/futuriste-site/inscription.html
```

### Panel utilateurs (voir les inscrits)
```
http://localhost/futuriste-site/admin-users.php
```

### Panel messages de contact (voir les messages)
```
http://localhost/futuriste-site/admin.php
```

## 📝 Flux d'inscription

1. **Utilisateur** remplit le formulaire `inscription.html`
2. **Validation** côté client (HTML5)
3. **POST** vers `inscription.php`
4. **Validation** côté serveur:
   - Vérification des champs
   - Vérification de l'email unique
   - Vérification de la longueur du mot de passe
5. **Hashage** du mot de passe
6. **Insertion** dans la table `utilisateurs`
7. **Redirection** avec message de succès

## 🔄 Configuration initiale

La base de données et les tables se **créent automatiquement**:
- À la première visite de l'inscription (via `config.php`)
- À la première visite du contact (via `config.php`)

Vous n'avez rien à faire manuellement!

## 🎯 Pour aller plus loin

### Authentification
Créer un système de connexion pour vérifier le mot de passe avec:
```php
password_verify($mot_de_passe_saisi, $mot_de_passe_hash);
```

### Emails de confirmation
Envoyer un email de confirmation à la création du compte

### Rôles et permissions
Ajouter une colonne `role` pour gérer les permissions (admin, modérateur, etc.)

### Export de données
Exporter les utilisateurs en CSV/Excel

## 📞 Support

Tous les systèmes sont en place et fonctionnels avec XAMPP:
1. Démarrer Apache + MySQL
2. Aller sur le formulaire d'inscription
3. Consulter les utilisateurs sur admin-users.php

C'est prêt! 🚀
