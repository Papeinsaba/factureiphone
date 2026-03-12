# 📱 iPhone Facture Pro — Documentation d'installation

## Description
Application web complète de gestion de factures pour boutique iPhone.

---

## Stack technique
- **Frontend** : HTML5, CSS3, JavaScript (Vanilla)
- **Backend**  : PHP 7.4+
- **Base de données** : MySQL 5.7+

---

## 📦 Contenu du projet

```
iphone-boutique/
├── index.html          → Page de connexion
├── dashboard.html      → Application principale (tableau de bord, factures, profil)
├── database.sql        → Script SQL de création de la base de données
├── php/
│   ├── config.php      → Configuration BDD + fonctions utilitaires
│   ├── auth.php        → API authentification (login/logout/session)
│   ├── factures.php    → API CRUD factures (créer/lire/modifier/supprimer)
│   └── profil.php      → API gestion profil & mot de passe
└── README.md           → Ce fichier
```

---

## 🛠️ Installation

### Étape 1 — Prérequis
- XAMPP / WAMP / LAMP ou tout serveur PHP+MySQL
- PHP 7.4 minimum
- MySQL 5.7 minimum

### Étape 2 — Déployer les fichiers
Copiez tout le dossier `iphone-boutique/` dans votre répertoire web :
- XAMPP : `C:/xampp/htdocs/iphone-boutique/`
- WAMP  : `C:/wamp64/www/iphone-boutique/`
- Linux : `/var/www/html/iphone-boutique/`

### Étape 3 — Créer la base de données
1. Ouvrez **phpMyAdmin** → `http://localhost/phpmyadmin`
2. Créez une nouvelle base de données : `boutique_iphone`
3. Importez le fichier `database.sql`
   - Cliquez sur "Importer"
   - Sélectionnez `database.sql`
   - Cliquez "Exécuter"

### Étape 4 — Configurer la connexion BDD
Ouvrez `php/config.php` et modifiez :
```php
define('DB_HOST', 'localhost');     // Votre host MySQL
define('DB_USER', 'root');          // Votre utilisateur MySQL
define('DB_PASS', '');              // Votre mot de passe MySQL
define('DB_NAME', 'boutique_iphone');
```

### Étape 5 — Accéder à l'application
Ouvrez votre navigateur :
```
http://localhost/iphone-boutique/index.html
```

---

## 🔐 Compte de démonstration
- **Username** : `admin`
- **Password** : `Admin2026`

> ⚠️ Changez le mot de passe dès votre première connexion dans la section "Profil".

---

## ✅ Fonctionnalités

| Fonctionnalité | Statut |
|---|---|
| Page de connexion sécurisée | ✅ |
| Tableau de bord avec statistiques | ✅ |
| Création de facture (formulaire complet) | ✅ |
| IMEI, Marque, Modèle iPhone | ✅ |
| Prix en Francs CFA + calcul automatique | ✅ |
| Signature électronique client | ✅ |
| Date & heure automatiques | ✅ |
| Export PDF professionnel | ✅ |
| Impression directe | ✅ |
| Historique de toutes les factures | ✅ |
| Recherche par N° facture | ✅ |
| Recherche par numéro de téléphone | ✅ |
| Recherche par nom client | ✅ |
| Modification de facture | ✅ |
| Suppression de facture | ✅ |
| Gestion du profil boutique | ✅ |
| Changement de mot de passe | ✅ |
| Horloge temps réel | ✅ |
| Interface responsive (mobile) | ✅ |

---

## 💡 Conseils d'utilisation
1. **Première facture** : Allez dans "Nouvelle facture", remplissez tous les champs, demandez au client de signer dans le cadre, puis cliquez "Enregistrer".
2. **Export PDF** : Après enregistrement ou depuis "Mes factures", cliquez sur l'icône PDF.
3. **Recherche** : Dans "Mes factures", tapez le N° de facture, le téléphone ou le nom du client.
4. **Profil** : Mettez à jour le nom de votre boutique — il apparaîtra sur toutes les factures.

---

## 📞 Support
Application développée avec iPhone Facture Pro.
