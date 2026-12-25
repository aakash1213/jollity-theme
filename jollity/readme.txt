=== Jollity Education ===
Requires at least: 6.4
Tested up to: 7.1
Requires PHP: 7.4
License: GPLv2 or later

Custom theme for Jollity Education Center (Authorised C-DAC Training Centre, Veraval).

== Installation ==
1. Appearance > Themes > Add New > Upload Theme > choose jollity.zip > Install > Activate.
2. Appearance > Jollity Setup > "Import starter content" (creates pages, 17 courses, FAQs,
   reviews, 3 articles, menus, logo, site icon and all business details). Safe to run again:
   it never overwrites pages you have edited unless you tick "overwrite".
   WP-CLI alternative: wp jollity import-demo [--overwrite]
3. Settings > Permalinks > Save (once), so /course/... and /llms.txt work.

== Where to edit things (nothing is hard-coded) ==
* Pages & sections: edit any page; every section is a "Jollity" block with its settings in the right sidebar.
* Courses: Courses menu (duration, level, fee, syllabus, highlights, careers, FAQ group, badge, featured).
* FAQs: FAQs menu, grouped by "FAQ group"; pick a group in any FAQ block. FAQ schema is automatic.
* Reviews / Faculty: Testimonials and Faculty menus.
* Enquiries: Enquiries menu (also emailed to the Customizer email, or the admin email).
* Business details, contact, hours, map, ratings, colours, SEO defaults, labels: Appearance > Customize > Jollity Theme Options.
* Menus: Appearance > Menus (Primary, Top bar, Footer 1, Footer 2, Legal).
* Per-page SEO: "SEO & page settings" box under every page/post/course (title, description, OG image, noindex, schema type).

== SEO / GEO ==
Title & meta description, canonical, robots, Open Graph, Twitter cards, geo meta, JSON-LD
(EducationalOrganization + LocalBusiness, WebSite, WebPage, BreadcrumbList, FAQPage, Course,
BlogPosting, ItemList), XML sitemap tweaks, robots.txt rules and /llms.txt for AI assistants.
If Yoast, Rank Math, AIOSEO, SEOPress or The SEO Framework is active, the theme's meta tags
switch off automatically; FAQ and Course schema stay on.

== Translation ==
Text domain "jollity"; template in /languages/jollity.pot. Compatible with Polylang and WPML.

== Development ==
assets/src/scene3d.js (three.js) is bundled to assets/js/scene3d.min.js with esbuild.
