# GS Assurance - Plateforme de Déclaration de Sinistre

## 🎨 Charte Graphique

Cette plateforme respecte la charte graphique officielle de GS Assurance :

- **Vert Principal (#5ca556)** - CONFIANCE ET STABILITÉ
- **Blanc (#FFFFFF)** - SIMPLICITÉ ET CLARTÉ  
- **Brun/Tan (#a67c52)** - FIABILITÉ ET SOLIDITÉ

## 📋 Description

Plateforme web professionnelle pour la déclaration et le suivi de sinistres automobiles, 100% digitale et sans papier.

## 🚀 Installation

### Prérequis

- PHP 7.4 ou supérieur
- Serveur web (Apache, Nginx, ou PHP built-in server)
- Extensions PHP requises:
  - `fileinfo` (validation des types MIME)
  - `json` (généralement activé par défaut)

### Installation rapide

1. **Cloner les fichiers** dans votre répertoire web:
   ```bash
   cd /path/to/your/webroot/front
   ```

2. **Configurer les permissions**:
   ```bash
   chmod 755 .
   # Le dossier 'data' sera créé automatiquement
   ```

3. **Démarrer le serveur** (développement):
   ```bash
   php -S localhost:8000
   ```

4. **Accéder à l'application**:
   ```
   http://localhost:8000/index.php
   ```

## 📁 Structure des fichiers

```
front/
├── index.php           # Page principale avec interface utilisateur
├── styles.css          # Styles CSS avec couleurs de la charte
├── script.js           # JavaScript pour interactions et validation
├── process.php         # Backend PHP pour traitement des données
├── README.md           # Documentation
└── data/               # Créé automatiquement
    ├── uploads/        # Photos téléchargées
    └── *.json          # Fichiers de déclaration
```

## ⚡ Utilisation

### Déclarer un sinistre

1. Cliquez sur **"Déclarer un sinistre"**
2. Remplissez le formulaire:
   - Numéro d'immatriculation (format: AB-123-CD)
   - Modèle du véhicule
   - Email
   - Description détaillée (min. 20 caractères)
   - Photo optionnelle (JPG/PNG, max 5MB)
3. Soumettez le formulaire
4. Notez votre **numéro de dossier** (format: GS-2026-XXXXXX)

### Suivre un dossier

1. Cliquez sur **"Suivre un dossier"** (bouton vert dans la navigation)
2. Entrez:
   - Votre numéro de dossier
   - Votre email
3. Consultez le statut de votre dossier

## 🔌 API Endpoints

### POST /process.php

#### Action: `declare`

Créer une nouvelle déclaration de sinistre.

**Paramètres:**
```
action: "declare"
vehiclePlate: string (format: AB-123-CD)
vehicleModel: string
email: string (email valide)
description: string (min. 20 caractères)
photo: file (optionnel, JPG/PNG, max 5MB)
```

**Réponse succès:**
```json
{
  "success": true,
  "message": "Déclaration enregistrée avec succès",
  "dossierNumber": "GS-2026-123456"
}
```

#### Action: `followup`

Consulter le statut d'un dossier existant.

**Paramètres:**
```
action: "followup"
dossierNumber: string (format: GS-2026-XXXXXX)
email: string
```

**Réponse succès:**
```json
{
  "success": true,
  "message": "Dossier trouvé",
  "dossierNumber": "GS-2026-123456",
  "vehicleModel": "Renault Clio",
  "status": "En cours de traitement",
  "date": "2026-05-05 01:11:40"
}
```

## 🎨 Personnalisation

### Modifier les couleurs de la charte

Éditez les variables CSS dans `styles.css`:

```css
:root {
    --primary-green: #5ca556;    /* CONFIANCE ET STABILITÉ */
    --accent-brown: #a67c52;     /* FIABILITÉ ET SOLIDITÉ */
    --white: #FFFFFF;            /* SIMPLICITÉ ET CLARTÉ */
}
```

### Modifier le logo

Dans `index.php`, section navigation:
```html
<div class="logo-circle">GS</div>
<div class="logo-text">
    <h2>GS Assurance</h2>
    <p>CONFIANCE & STABILITÉ</p>
</div>
```

### Modifier les informations de contact

Dans `index.php`, section footer:
```html
<li>📞 +33 1 23 45 67 89</li>
<li>✉️ contact@gs-assurance.fr</li>
<li>📍 123 Avenue des Champs-Élysées, Paris</li>
```

## 🔒 Sécurité

### Mesures implémentées

1. **Validation des entrées:**
   - Sanitization avec `htmlspecialchars()`
   - Validation des formats (email, plaque)
   - Validation des types MIME pour fichiers

2. **Protection des fichiers:**
   - Vérification taille (max 5MB)
   - Validation extensions et MIME types
   - Noms de fichiers uniques avec `uniqid()`

3. **Protection des données:**
   - Stockage JSON dans dossier protégé
   - Vérification email lors de consultation
   - Headers CORS configurables

### Recommandations production

1. **Déplacer `data/` hors du webroot:**
   ```php
   define('DATA_DIR', '/var/www/secure-data/gs-assurance');
   ```

2. **Ajouter `.htaccess` dans `data/`:**
   ```apache
   Deny from all
   ```

3. **Utiliser HTTPS:**
   - Configurer certificat SSL
   - Forcer redirection HTTPS

4. **Rate limiting:**
   - Limiter soumissions par IP
   - Ajouter CAPTCHA

5. **Sauvegardes:**
   - Backups automatiques du dossier `data/`

## 🐛 Dépannage

### Le formulaire ne se soumet pas

**Solutions:**
1. Vérifiez la console JavaScript (F12)
2. Assurez-vous que `process.php` est accessible
3. Vérifiez les permissions du dossier `data/`

### Erreur upload de fichier

**Solutions:**
1. Vérifiez les permissions:
   ```bash
   chmod 755 data/uploads/
   ```
2. Vérifiez la configuration PHP:
   ```ini
   upload_max_filesize = 10M
   post_max_size = 10M
   ```

### Dossier non trouvé

**Solutions:**
1. Vérifiez le format du numéro (GS-2026-XXXXXX)
2. Vérifiez que l'email correspond exactement
3. Vérifiez que le fichier JSON existe dans `data/`

### Styles ne s'appliquent pas

**Solutions:**
1. Vérifiez que `styles.css` est dans le même dossier
2. Vérifiez la console pour erreurs 404
3. Videz le cache (Ctrl+F5)

## 🎨 Design Features

- **Logo circulaire** avec initiales GS sur fond vert
- **Navigation** avec bouton vert "Suivre un dossier"
- **Hero section** avec badge "100% digital & sans papier" en vert
- **Boutons primaires** en vert avec dégradé
- **Boutons secondaires** blancs avec bordure brune
- **Cartes de services** avec bordure supérieure brune
- **Footer** avec fond brun (#a67c52) et texte blanc
- **Animations** fluides et professionnelles
- **Responsive** sur tous les appareils

## 📞 Support

Pour toute question:
- Email: contact@gs-assurance.fr
- Téléphone: +33 1 23 45 67 89

## 📄 Licence

© 2026 GS Assurance. Tous droits réservés.

---

**Version:** 1.0.0  
**Dernière mise à jour:** Mai 2026  
**Charte graphique:** Respectée à 100%