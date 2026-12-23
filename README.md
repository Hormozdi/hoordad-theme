# Hoordad WordPress Theme

A lightweight Persian RTL child theme for **Hello Elementor**, built for https://hoordad.net.

## Requirements

- WordPress 6.0+
- PHP 7.4+
- Hello Elementor parent theme
- Elementor is optional; Elementor Pro Theme Builder locations are supported.

## Install

1. Install and activate **Hello Elementor**.
2. Download this repository as ZIP, or download a packaged ZIP whose top-level folder is named `hoordad-theme`.
3. In WordPress, open Appearance → Themes → Add New → Upload Theme.
4. Activate **Hoordad**.
5. Assign menus under Appearance → Menus (Primary and Footer).
6. Set a static homepage under Settings → Reading.

If the homepage is left empty, the theme renders its built-in landing page. If the homepage has Elementor content, that content is rendered instead. Elementor Theme Builder header and footer templates take precedence over the theme's fallback header/footer.

## Editable homepage content

- Appearance → Customize → محتوای صفحه اصلی هورداد: hero and introduction copy.
- Services, Courses, Projects and Instructors: custom post types in the WordPress dashboard.
- Posts: news and articles.
- Appearance → Customize → Site Identity: site logo and title.
- Appearance → Menus: primary and footer navigation.

The homepage automatically displays the latest three services, courses and posts. Featured images and excerpts are used when available.

## Tailwind CSS

Tailwind CSS 3 is configured in `tailwind.config.js`. The build has Preflight disabled to avoid resetting Elementor and WordPress styles.

```bash
npm install
npm run build
```

The source is `src/tailwind.css`; the generated production stylesheet is `assets/css/theme.css`. JavaScript is dependency-free and located in `assets/js/theme.js`.

## Automatic updates from GitHub

The theme contains its own updater; no updater plugin is required.

1. Update the `Version` field in `style.css`.
2. Commit and push the changes to the `main` branch.
3. Create and publish a GitHub Release with a matching tag, for example `v1.0.1`.
4. WordPress checks the public GitHub Releases API every six hours and displays the normal theme update button.

The updater downloads the release archive and renames GitHub's versioned archive directory to the currently installed theme directory. The repository must be public. Private repositories require a GitHub token and should not be used without adding authenticated downloads.

## Notes

- This repository is a child theme. Do not remove the `Template: hello-elementor` header from `style.css`.
- Existing content is not deleted or migrated by activating the theme.
- Before activating on a production site, take a database and files backup and test on staging.
- After activation, visit Settings → Permalinks and click Save once if the custom content archive URLs return 404.
