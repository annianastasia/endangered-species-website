# Endangered Species theme

WordPress theme without a build step, based on the course starter theme by Tanja Kobler.
Changes to PHP, CSS and JavaScript are live after saving and reloading.

| Folder | Content |
| --- | --- |
| `assets/css/` | `constants.css` holds the design tokens from Figma, the other files follow the page structure |
| `assets/js/` | `main.js` loads the mobile menu and the species filter |
| `assets/fonts/` | Playfair, Playfair Display and Nova Round, hosted locally |
| `acf-json/` | ACF field groups: page modules, section options, species |
| `configure/` | WordPress setup, custom post type, forms, assets |
| `template-parts/flex/` | One file per page module |
| `template-parts/components/` | Logo, species card, contact form, newsletter form |

Added to the starter theme: the post type **Species**, the modules *Tierart im Fokus*, *Tierarten-Übersicht*,
*Karten mit Icon*, *Call-to-Action-Banner* and *Kontaktdaten + Formular*, and the hero and banner styles of *Intro*.

Required plugins: Advanced Custom Fields PRO, Advanced Custom Fields: Extended. Recommended: Yoast SEO.
