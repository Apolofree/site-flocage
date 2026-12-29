# Atelier Textile Premium

Site e-commerce premium pour une activité de flocage personnalisé et impression DTF.

## Structure du Projet

```
site-flocage/
├── index.html          # Page unique complète
├── css/
│   └── styles.css      # Design system + styles
├── js/
│   └── main.js         # Interactions vanilla JS
└── README.md           # Ce fichier
```

## Design Choices

### Palette de Couleurs
- **Charcoal (#1a1a1a)** : Élégance, professionnalisme, contraste fort
- **Cream (#f5f1e8)** : Chaleur, douceur, approche humaine
- **Terracotta (#c15f3c)** : Audace, énergie créative, CTA
- **Gold (#c9a86a)** : Premium, sophistication

### Typographies
- **Playfair Display** : Titres élégants, intemporels, artisanaux
- **Inter** : Corps de texte lisible, moderne, neutre

### Structure
1. **Hero** : Message percutant + CTA double + stats sociales
2. **Valeurs** : 3 piliers rassurants (qualité, rapidité, garantie)
3. **Services** : Flocage vs DTF, comparaison claire
4. **Processus** : 4 étapes simples et rassurantes
5. **Galerie** : Portfolio visuel avec hover effects
6. **Témoignages** : Preuve sociale authentique
7. **CTA Final** : Formulaire de conversion optimisé
8. **Footer** : Complet avec liens légaux et réseaux

## Technologies

- HTML5 sémantique
- CSS3 moderne (Grid, Flexbox, Custom Properties, clamp())
- JavaScript vanilla (ES6+, Intersection Observer API)
- Google Fonts (Playfair Display + Inter)
- Images Unsplash (lazy loading natif)

## Performance

- ✅ Lazy loading images natives
- ✅ Pas de dépendances JS externes
- ✅ CSS optimisé avec variables
- ✅ Fonts avec preconnect
- ✅ Intersection Observer pour animations au scroll
- ✅ Passif event listeners

## Accessibilité (WCAG AA)

- ✅ Skip to content link
- ✅ ARIA labels sur tous les éléments interactifs
- ✅ Navigation clavier complète
- ✅ Contraste couleurs conforme
- ✅ Focus visible styles
- ✅ Semantic HTML5
- ✅ Reduced motion support

## SEO

- ✅ Meta description et keywords
- ✅ Open Graph tags
- ✅ Twitter Card
- ✅ Canonical URL
- ✅ JSON-LD LocalBusiness structured data
- ✅ Semantic HTML5 (header, nav, main, section, footer)
- ✅ Alt text sur toutes les images

## Déploiement

### Vercel (Recommandé)

```bash
# Installer Vercel CLI
npm i -g vercel

# Depuis le dossier du projet
vercel

# Suivre les instructions interactives
```

Ou glissez-déposez le dossier sur [vercel.com](https://vercel.com)

### Netlify

```bash
# Installer Netlify CLI
npm i -g netlify-cli

# Depuis le dossier du projet
netlify deploy --prod
```

Ou glissez-déposez le dossier sur [netlify.com](https://www.netlify.com)

### GitHub Pages

1. Poussez le code sur un repository GitHub
2. Allez dans Settings > Pages
3. Sélectionnez la branche `main` et le dossier `/ (root)`
4. Cliquez Save

Votre site sera disponible sur `https://[username].github.io/[repo-name]`

## Personnalisation

### Remplacer les Images

Les images Unsplash sont des placeholders. Remplacez-les par :
1. Vos propres photos de produits
2. Des images de vos créations clients
3. Des photos de votre atelier

Mettez à jour les URLs dans `index.html` aux lignes des balises `<img>`.

### Modifier les Couleurs

Éditez les variables CSS dans `css/styles.css` section `:root` :

```css
:root {
  --color-terracotta: #votre-couleur;
  --color-gold: #votre-couleur;
  /* ... */
}
```

### Modifier les Textes

Tout le contenu est en français dans `index.html`. Modifiez directement :
- Les titres et sous-titres
- Les descriptions de services
- Les témoignages
- Les informations de contact

### Configurer le Formulaire

Le formulaire CTA est actuellement en mode démo. Pour le connecter :

1. **Formspree** (gratuit) :Créez un formulaire sur formspree.io et mettez à jour l'action :
   ```html
   <form action="https://formspree.io/votre-id" method="POST">
   ```

2. **Netlify Forms** : Ajoutez `netlify` dans le tag form
3. **Votre backend** : Pointez vers votre endpoint API

## Améliorations Futures

- [ ] Intégration panier e-commerce (Shopify, WooCommerce)
- [ ] Galerie clients avec upload de designs
- [ ] Calculateur de devis interactif
- [ ] Blog / Actualités textile
- [ ] Multi-langue (FR/EN)
- [ ] Chat en direct (Tawk.to, Crisp)
- [ ] Newsletter
- [ ] Intégration paiement en ligne
- [ ] Area développée PWA
- [ ] A/B testing des CTA

## Support

Pour toute question sur ce template, consultez la documentation ou contactez le développeur.
