# Configuration de la Base de Données - Système de Contact

## 📋 Étapes d'installation

### 1. **Démarrer XAMPP**
- Ouvrez **XAMPP Control Panel**
- Démarrez **Apache** et **MySQL**

### 2. **Placer votre projet**
Copiez votre dossier `futuriste-site` dans:
```
C:\xampp\htdocs\
```

### 3. **Accéder à phpMyAdmin**
Allez sur: `http://localhost/phpmyadmin`

### 4. **Créer un utilisateur MySQL (Optionnel)**
Par défaut, XAMPP utilise:
- **Utilisateur**: `root`
- **Mot de passe**: (vide)

Si vous voulez créer un utilisateur personnalisé, modifiez dans `config.php`:
```php
$utilisateur = 'votre_username';
$motdepasse = 'votre_password';
```

## 🚀 Utilisation

### Formulaire de Contact
```
http://localhost/futuriste-site/contact.html
```

Le formulaire va automatiquement:
- Créer la base de données `futuriste_site`
- Créer la table `messages`
- Enregistrer les messages dans la BD

### Consulter les Messages
```
http://localhost/futuriste-site/admin.php
```

Cette page affiche tous les messages reçus avec:
- Nom et email du contact
- Date du message
- Service demandé
- Contenu complet du message
- Bouton pour répondre par email

## 📂 Structure de la Base de Données

### Table `messages`
```sql
- id: ID unique (auto-incrémenté)
- nom: Nom du contact
- email: Email du contact
- sujet: Sujet du message
- service: Service demandé
- message: Contenu du message
- accepte: Acceptation des conditions (1/0)
- date_creation: Date et heure d'envoi
- statut: État du message (nouveau/traité/...)
```

## 🔍 Vérifier la Connexion

Allez sur `http://localhost/phpmyadmin`:
1. Vérifiez que la base `futuriste_site` existe
2. Vérifiez que la table `messages` contient vos messages

## 🛠️ Problèmes Courants

### ❌ "Erreur de connexion"
- Vérifiez que MySQL est démarré dans XAMPP
- Vérifiez les identifiants dans `config.php`

### ❌ "Accès refusé"
- Assurez-vous que l'utilisateur `root` n'a pas de mot de passe dans XAMPP
- Ou modifiez les identifiants dans `config.php`

### ❌ Le message ne s'enregistre pas
- Vérifiez les permissions du dossier (755 minimum)
- Vérifiez les logs Apache/MySQL dans XAMPP

## 📧 Activer les E-mails

Dans `contact.php`, décommentez la ligne:
```php
mail($destinataire, $sujet_email, $corps_email, $headers);
```

Mais cela nécessite une configuration SMTP configurée (courrier externe).

## 🔐 Sécurité

Le système utilise:
- **Prepared Statements** (Protection contre les injections SQL)
- **htmlspecialchars()** (Protection XSS)
- **Validation des emails** avec filter_var()
- **Requêtes paramétrées** avec bind_param()

## 📱 Fichiers créés

```
futuriste-site/
├── contact.php       ← Traitement du formulaire (BD MySQL)
├── config.php        ← Configuration de la BD (NOUVEAU)
├── admin.php         ← Panneau pour voir les messages (NOUVEAU)
├── contact.html      ← Formulaire modifié
└── messages/         ← (Plus utilisé, dossier obsolète)
```

## ✅ Test Rapide

1. Démarrez Apache + MySQL
2. Allez sur `http://localhost/futuriste-site/contact.html`
3. Remplissez et envoyez le formulaire
4. Consultez les messages sur `http://localhost/futuriste-site/admin.php`

Voilà! ✨
