# HQ Studios — Custom WordPress Theme

A premium, high-performance dark-mode WordPress theme developed for **HQ Studios** (AI Automation & Digital Solutions Agency). The visual language and interactive layouts are inspired by the pixel-perfect styling of `arounda.agency`.

## Key Features
*   **Aesthetics:** Harmonious dark color system (`#0A0A0A` page background), custom violet/cyan/green radial gradient animated background blobs, and a clean contrast services section utilizing a light (`#F5F5F7`) layout.
*   **Customizer API:** Edit hero headings, interactive color-linked tags, social media URLs, contact coordinates, and footer copyright lines in real time under **Appearance > Customize**.
*   **Secure AJAX Forms:** Fully featured contact form handler executing nonce validation, IP-based transients rate limiting, honeypot spam protection, and sanitization before sending emails.
*   **Dynamic Queries:** Automated `WP_Query` loops for blog insights, utilizing cover backgrounds for featured images or fallback brand gradients if no image is present.
*   **Elementor Ready:** Integrated with native action hooks (`wp_head`, `wp_footer`, `the_content`) and theme support parameters for Elementor drag-and-drop page builder compatibility.

## Theme Directory Structure
```
arounda-theme/
├── style.css                    # Theme metadata & imports
├── functions.php                # Script enqueuing & hooks config
├── front-page.php               # Frontpage assembler
├── index.php                    # Default fallback loop
├── single.php                   # Single article display template
├── page.php                     # Default static page template
├── archive.php                  # Categories & tags loops
├── search.php                   # Search results template
├── 404.php                      # Custom styled 404 error page
├── comments.php                 # Discussion & comments form styling
├── assets/
│   ├── css/style.css            # Base stylesheet (animations, typography, alignments)
│   └── js/
│       ├── main.js              # Theme animations & navigation menu controls
│       └── contact-form.js      # AJAX form fetch handler
├── inc/
│   ├── customizer.php           # Customizer controls config
│   ├── template-tags.php        # Date, pagination, and reading time helpers
│   └── contact-handler.php      # Form validation & mailer processing script
├── page-templates/
│   └── template-contact.php     # Selectable contact page template
└── template-parts/              # Modular template block fragments
```

## Installation & Setup
1.  **Compress & Upload:** Zip this folder and upload it via **WordPress > Appearance > Themes > Add New > Upload Theme**.
2.  **Activate:** Click **Activate** on the theme card.
3.  **Homepage Configuration:** Create a new page named "Home", go to **Settings > Reading**, set "Your homepage displays" to "A static page", and select your new page for the Front page option.
4.  **Menus Setup:** Define standard menus in **Appearance > Menus** and check "Primary Menu" to bind the custom links.
5.  **Customizer Setup:** Set your recipient email, update address locations, and bind your social links under **Appearance > Customize > HQ Studios Options**.

## Credits
*   **Development:** [Abu Hurerah](mailto:developerhurerah@gmail.com)
*   **Design Inspiration:** arounda.agency
*   **License:** GPLv2 or later
