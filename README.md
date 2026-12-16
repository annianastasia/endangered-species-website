# Endangered Species

Website for a fictional conservation organisation. Student project for *Web Design and Development* at FH JOANNEUM, winter semester 2026.

- **Live website:** https://fortyeight.fhj.design
- **Design and dev handoff:** [Figma](https://www.figma.com/design/DNkp3pWkUN2aoHVQhMTC3I/Endangered-Species--Copy-)

## Pages

Home, Gallery with a filter by conservation status, About, Contact with form and FAQ, and one detail page per species.

## Built with

- WordPress 7.1, PHP 8, the course starter theme by Tanja Kobler
- Advanced Custom Fields PRO: every page is put together from editable modules
- Custom post type *Species* for the animals
- Bootstrap 5, plain CSS with design tokens from Figma, small JavaScript modules, no build step
- Yoast SEO for titles, descriptions and the sitemap

## Structure

```text
wp-content/themes/projecttheme/
├── acf-json/        field groups (page modules, species)
├── assets/          styles, scripts, fonts
├── configure/       WordPress setup, post type, forms
├── template-parts/  page modules and components
└── templates/       renders the modules of a page
```

## Run it locally

1. Create a site in [WordPress Studio](https://developer.wordpress.com/studio/).
2. Copy `wp-content/themes/projecttheme` into the site and activate the theme.
3. Install and activate Advanced Custom Fields PRO and Advanced Custom Fields: Extended. ACF PRO is a paid plugin and not part of this repository.
4. Under **ACF > Field Groups**, sync the groups from `acf-json`.
5. Add species and pages, then choose a static front page under **Settings > Reading**.

## Accessibility and performance

Keyboard operation with a skip link and visible focus, labelled forms with clear error messages, reduced motion, WebP images in several sizes and locally hosted fonts.

## Credits

Starter theme: Tanja Kobler and Olivier Guilleux. Fonts: Playfair, Playfair Display and Nova Round (SIL Open Font License 1.1). Photo credits are listed in the imprint of the website.
