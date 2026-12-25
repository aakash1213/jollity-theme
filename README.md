# Jollity Education — WordPress theme

Custom WordPress theme for **Jollity Education Center** (Authorised C-DAC Training Centre, Veraval, Gujarat).

- `jollity/` — the theme. Every page, section, menu, course, FAQ and testimonial is managed from WordPress admin (custom blocks, custom post types, Customizer). Includes three.js 3D scenes, SEO/GEO (meta, Open Graph, JSON-LD schema with FAQPage/Course/LocalBusiness, `llms.txt`), and an enquiry manager. See `jollity/readme.txt` for setup and editing instructions.
- `logo/` — logo files (PNG with transparent background, SVG master, site icon, social share image).

## Install

```bash
zip -r jollity.zip jollity
```

Upload `jollity.zip` in **Appearance → Themes → Add New → Upload Theme**, activate it, then run **Appearance → Jollity Setup → Import starter content** and save **Settings → Permalinks** once.

## Rebuilding the 3D bundle

`jollity/assets/src/scene3d.js` is bundled to `jollity/assets/js/scene3d.min.js`:

```bash
npm install three esbuild
npx esbuild jollity/assets/src/scene3d.js --bundle --minify --format=esm --target=es2019 --legal-comments=eof --outfile=jollity/assets/js/scene3d.min.js
```
