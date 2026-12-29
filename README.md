# Atelier Textile Premium - Thème WordPress

Thème WordPress portable créé à partir d'un site statique HTML/CSS/JS.
Le contenu est géré via l'admin WordPress (pages), le design via le CSS du thème.

## Structure du Thème

```
site-flocage-wordpress/
├── style.css           # Header du thème WordPress
├── functions.php       # Configuration du thème, enqueue scripts
├── header.php          # En-tête (DOCTYPE, head, navigation)
├── footer.php          # Pied de page (footer, scripts)
├── index.php           # Template principal (fallback)
├── front-page.php      # Page d'accueil (affiche une page WordPress)
├── page.php            # Template des pages standards
├── sample-content.html # Contenu d'exemple pour la page d'accueil
├── css/
│   └── styles.css      # Design system complet
└── js/
    └── main.js         # Interactions JavaScript
```

## Installation

### Option 1 : Installation manuelle (recommandé en local)

1. ** Compressez le dossier** `site-flocage-wordpress` en ZIP
2. Dans WordPress admin : **Apparence > Thèmes > Ajouter > Téléverser un thème**
3. Sélectionnez le fichier ZIP et installez
4. Activez le thème **Atelier Textile Premium**

### Option 2 : Installation via FTP

1. Copiez le dossier `site-flocage-wordpress` dans `wp-content/themes/`
2. Dans WordPress admin : **Apparence > Thèmes**
3. Activez **Atelier Textile Premium**

## Configuration de la Page d'Accueil

1. Allez dans **Pages > Ajouter une page**
2. Titre : "Accueil"
3. Dans l'éditeur, passez en mode **Texte** (ou Code)
4. Copiez-collez le contenu de `sample-content.html`
5. Publiez la page
6. Allez dans **Réglages > Lecture**
7. Sélectionnez **Une page statique** → Choisissez "Accueil"
8. Sauvegardez

## Personnalisation

### Modifier les Textes

Tous les textes sont modifiables dans :
- **Pages** : pour le contenu principal
- **Apparence > Personnaliser** : pour les informations de contact (téléphone, email, adresse)

### Modifier les Couleurs

Éditez `css/styles.css`, section `:root` :

```css
:root {
  --color-terracotta: #votre-couleur;
  --color-gold: #votre-couleur;
  /* ... */
}
```

### Modifier le Menu

Allez dans **Apparence > Menus** pour créer et assigner le menu principal.

## Portabilité

✅ **Contenu 100% portable** :
- Vos pages WordPress restent en base de données
- Si vous changez de thème, votre contenu est préservé
- Seule l'apparence visuelle change

❌ **Non portable** :
- Le design CSS de ce thème
- Les fichiers PHP du thème

## Support

Pour toute question, consultez la documentation WordPress ou contactez le développeur.
