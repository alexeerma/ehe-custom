EHE Kliinik Custom (WordPress theme)
Design: Figma "EHE kliinik" v6 (GRL Digital). Vanilla PHP/CSS/JS, no build step, no jQuery.

REQUIRES the "EHE Core" plugin (services, specialists, Teema seaded, booking iframe dialog,
contact form). Without it the theme shows a maintenance page. Optional: Contact Form 7
(shortcode in Teema seaded -> Kontakt ja asukohad; CF7 6.x needs PHP 8.3+).

Structure
  functions.php           Constants, requires, EHE Core check.
  inc/setup.php           Theme supports, menus, image sizes, assets, font preload.
  inc/performance.php     Removes emoji, head clutter, XML-RPC, jquery-migrate, unused block CSS.
  inc/template-tags.php   Template helpers (page hero, logo, byline, menu highlight).
  templates/              Page templates: Teenused, Spetsialistid, EHE kliinik, Oluline info, Kontakt.
  template-parts/         Cards, help topics + popups, booking bar, places, carousel.
  assets/css/main.css     All styles; tokens from the Figma style guide (Stiilijuhend).
  assets/js/main.js       Mobile nav, header fade + logo flight, help popups, carousel.
  assets/js/hero-gl.js    Hero dandelion fibres in the wind (WebGL, desktop only, front page only).
  assets/fonts/           Self-hosted Newsreader + DM Sans (SIL OFL, Google Fonts).
  assets/img/             Logos (SVG), prototype hero background, flower layers (seed + fibres).

Releasing: bump Version in style.css AND EHC_VERSION in functions.php (asset cache busting).
Requirements: WordPress 6.5+, PHP 7.4+ (8.3+ if Contact Form 7 6.x is used).
