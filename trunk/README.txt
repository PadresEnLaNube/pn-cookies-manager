=== PN Cookies Manager – GDPR Cookie Consent ===
Contributors: felixmartinez, hamlet237
Donate link: https://padresenlanube.com/
Tags: cookie consent, gdpr, ccpa, privacy, cookie banner
Requires at least: 6.3
Tested up to: 7.2
Stable tag: 1.0.90
Requires PHP: 7.2
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html
GDPR and CCPA cookie consent for WordPress: automatic cookie scan, preventive script blocking, Google Consent Mode v2, customizable banner and consent logs that prove compliance.

== Description ==

PN Cookies Manager is a lightweight, privacy-focused WordPress plugin that helps your website comply with GDPR, CCPA, LGPD and ePrivacy Directive regulations.

Display a fully customizable cookie consent banner, register the cookies your site uses, and let visitors manage their preferences with granular category-based controls.

= Cookie Consent Banner =

* Fully customizable banner with three layout options: full-width bar, compact box, and floating card.
* Position the banner at the top, bottom, or center of the screen.
* Horizontal alignment control (left, center, right) for box and floating layouts.
* Three action buttons always visible: Accept All, Reject All, and Cookie Settings.
* Background overlay option to focus user attention on the banner.
* Configurable border radius for buttons and banner corners.
* Responsive design that adapts to mobile and tablet screens.
* Smooth open/close animations.
* Re-open floating button so visitors can change their preferences at any time.

= Cookie Preferences Panel =

* Slide-in settings panel with cookie categories: Necessary, Functional, Analytics, Performance, and Advertising.
* Toggle switches per category (Necessary is always on and cannot be disabled).
* Expandable sections showing the registered cookies for each category with name, duration, and description.
* Accept All and Save Preferences buttons within the panel.

= Cookie Registry =

* Register the cookies your site uses organized by category.
* Define cookie name, duration, and description for each entry.
* Quick-add preset buttons for common cookies: WordPress defaults, Google Analytics (GA4), Google Ads, Google Merchant, Facebook Pixel, and more.
* "Add all" button to insert all presets for a category at once.
* Case-insensitive duplicate detection prevents accidental cookie duplication.

= Cookie Scanner =

* Automated cookie discovery tool that scans your website pages.
* Select multiple pages to scan simultaneously (pages, posts, custom post types).
* Batch processing with progress indicator showing current page being scanned.
* Automatic categorization of discovered cookies (Necessary, Functional, Analytics, Performance, Advertising).
* One-click import of scanned cookies directly into the Cookie Registry.
* Scan history with ability to view, export (CSV), and delete previous scans.
* Smart import prevents duplicate entries when adding scanned cookies to registry.

= Scheduled Weekly Scan & Change Alerts =

* Once a week, the scanner automatically re-checks your home page plus a sample of key pages (blog page, latest posts, recently modified pages; sample size configurable, 1-20 pages) as an anonymous visitor who has not given consent yet.
* Each run is compared with the previous one: new cookies, cookies that disappeared, cookies set before consent that are not registered as Necessary, and third-party scripts/iframes loading before consent instead of being blocked (uncategorised hosts are flagged separately).
* Change report in Settings > Cookie Scanner, with a highlighted warning and an admin notice when something new needs attention; the latest 12 reports are kept and older ones are deleted automatically.
* Email alert only when a weekly scan finds relevant changes - never when nothing changed, and never for the first baseline scan. Recipient is configurable (site admin email by default); both the scheduled scan and the alerts can be turned off.
* "Run scan now" button for an on-demand check with the same report, and the latest report is included in the admin-only pn/cookie-scan-report ability / REST endpoint.
* Privacy-safe by design: only cookie names and third-party hosts are stored and reported, never cookie values; sampled URLs are stored as paths without query strings.

= Interactive Tutorial =

* Step-by-step guided tutorial for first-time users.
* Contextual help highlighting key features and settings.
* Shows on first activation to help users get started quickly.
* Can be dismissed and won't show again once completed.

= Customizable Design =

* Full color control: background, text, accept button, reject button, and settings button colors.
* All colors applied via CSS custom properties for consistent theming.
* Admin preview button to see how the banner will look before publishing.

= Preventive Script & Iframe Blocking =

* Block third-party scripts and iframes from loading before the user gives consent.
* Configurable URL patterns per category (analytics, advertising, performance, functional) with sensible defaults.
* Re-enable scripts and restore iframes automatically after consent is granted.
* MutationObserver intercepts dynamically injected scripts that match blocking patterns.
* Automatic deletion of known tracking cookies (GA, Facebook, HotJar, Clarity, etc.) when a user revokes consent.

= Google Consent Mode v2 =

* Built-in Google Consent Mode v2 integration with Basic and Advanced mode selector.
* Advanced mode: tags load with denied state and update on consent (default). Basic mode: tags are completely blocked until consent.
* Regional consent defaults based on user geolocation with EU/EEA country list. Geolocation headers are only trusted from the proxy explicitly configured in Privacy & Compliance (Cloudflare, Vercel, or other/server), so visitors cannot spoof their region.
* Three regional modes: Strict (all denied), Mixed (EU denied, rest granted), Lenient (all granted).
* Outputs default consent state in the page head before any Google tag scripts load.
* Automatically updates consent signals (ad_storage, ad_user_data, ad_personalization, analytics_storage, functionality_storage, personalization_storage) when visitors change their preferences.
* Works with Google Analytics 4, Google Ads, and Google Tag Manager.

= Global Privacy Control (GPC) =

* Detect the browser GPC signal (navigator.globalPrivacyControl) and automatically apply opt-out consent.
* When GPC is active on a new visitor, analytics and advertising are denied without showing the banner.
* Respects explicit user choices: if a consent cookie already exists, GPC does not override it.
* Configurable toggle in Privacy & Compliance settings.

= WP Consent API Integration =

* Automatically syncs consent state with the WP Consent API plugin when active.
* Maps plugin categories to WP Consent API types (functional→preferences, analytics→statistics, performance→statistics-anonymous, advertising→marketing).

= Individual Consent Proof Logging =

* Privacy-safe individual consent records for compliance proof with hashed IP and user agent.
* Each record includes consent hash, policy version, exact accepted/rejected categories, consent type (method), region, GPC signal, hash of the banner texts shown, and plugin version.
* Policy version hash based on banner message and total registered cookie count.
* Export consent log to CSV from the Analytics admin page, with a SHA-256 signature line so later edits to the export are detectable.
* Configurable retention period with purge function (default 730 days).

= Privacy & Compliance =

* Configurable consent cookie duration (1-395 days) following GDPR/CNIL/EDPB guidelines (max 13 months recommended).
* Secure flag on consent cookie when site is served over HTTPS.
* Privacy Policy link option in the banner.
* Consent stored in a browser cookie (no server-side tracking).
* SSRF protection in the cookie scanner: URL validation, private IP rejection, SSL verification, and manually followed redirects (max 3) revalidated on every hop with a total timeout.
* All banner texts are translatable by default; custom text overrides are also supported.

= Accessibility =

* Full ARIA support: aria-labelledby, aria-describedby, aria-expanded, aria-controls, and role attributes on all interactive elements.
* Focus management: saves and restores focus when opening/closing banner and settings panel.
* Focus trap in the settings panel to prevent tabbing outside the dialog.
* Keyboard navigation: Enter/Space to toggle category sections.
* :focus-visible outline styles on all interactive elements.
* Respects prefers-reduced-motion to disable animations.
* Respects prefers-contrast for enhanced high contrast mode.

= Translations =

* Fully translation-ready with complete .pot file.
* All default texts (button labels, category names, descriptions) are translatable via standard WordPress i18n.
* Spanish (es_ES) translation included.
* Compatible with translation plugins like Loco Translate and Polylang.

= Quick Setup & Configuration Overview =

* One-click auto-configure button applies recommended defaults: cookie presets, script blocking patterns, GCM advanced mode, GPC, strict regional defaults, and consent analytics.
* Configuration summary blocks at the top of the settings page show live status of Cookie Registry, Script Blocking, and Privacy & Compliance with expandable details and green/red status indicators.

= Cookie Policy Generator =

* Generate a cookie policy page automatically from the cookies registered in the plugin.
* Outputs both Gutenberg block markup and raw HTML ready to paste into any WordPress page.
* Available as a submenu page under Cookies Manager.

= Lazy Settings Sections =

* Settings sections load via AJAX on first open, keeping the page fast even with many options.
* Each section fetches its content only when expanded, reducing initial page weight.

= Lightweight & Developer Friendly =

* No external dependencies for the front-end banner (jQuery only).
* Deferred script loading for minimal performance impact.
* Clean CSS class naming convention (pn-cookies-manager-*) for easy custom styling.
* Hooks and filters for developer extensibility.

= Key Developer Files =

* class-pn-cookies-manager-ai.php – AI integrations layer (Abilities API, REST endpoints, llms.txt).
* class-pn-cookies-manager-scheduled-scan.php – Scheduled weekly cookie scan and change reports.
* class-pn-cookies-manager-privacy-extras.php – CCPA/CPRA opt-out, experimental TCF v2.2 and cross-subdomain consent.
* class-pn-cookies-manager-script-blocker.php – Preventive script and iframe blocking before consent.
* class-pn-cookies-manager-notifications.php – Suite notification events (consent_recorded, scan_alert).


= AI & automation =

PN Cookies Manager is ready for AI search engines and user agents, as part of the PN suite AI layer. Everything is read-only and can be turned off in Settings > AI integrations.

* WordPress Abilities API (WordPress 6.9+): `pn/consent-status` returns the calling visitor's own consent choices per category (or, for administrators, anonymised accept/reject/custom counts and per-category acceptance rates), and `pn/cookie-scan-report` (admin only) summarises the latest cookie scan, the cookie registry, detected-but-unregistered cookies and the current privacy configuration.
* REST API under `pn/v1`: the same operations at `/wp-json/pn/v1/consent-status` and `/wp-json/pn/v1/cookie-scan-report`, plus suite-wide discovery at `/wp-json/pn/v1/abilities` (index of every PN plugin's abilities with JSON Schemas) and `/wp-json/pn/v1/openapi.json` (OpenAPI 3.0). Authenticated operations use WordPress Application Passwords; no personal data is ever returned to anonymous callers.
* `/llms.txt`: a virtual endpoint (shared idempotently across PN plugins) with a site summary, privacy policy link and a privacy/consent summary including registered cookies by category.
* AI crawlers (GPTBot, ClaudeBot, Google-Extended and similar) are not blocked by default. To opt out, add Disallow rules for those user agents to your robots.txt, or return true from the `pn_cookies_manager_ai_block_ai_crawlers` filter and the plugin appends the rules to the virtual robots.txt. Nothing is written to robots.txt automatically.

= Regional Privacy: CCPA/CPRA, Experimental TCF and Cross-Subdomain Consent =

Everything in this section is off by default (Settings > Regional Privacy & Cross-Subdomain) and nothing changes the banner, Google Consent Mode v2 or the consent log until you turn it on.

* CCPA/CPRA opt-out: enable it, then place the "Do Not Sell or Share My Personal Information" link with the [pn-cookies-manager-do-not-sell] shortcode (footer or menu) and the opt-out control with [pn-cookies-manager-ccpa-opt-out] on your Do Not Sell page; or switch on the automatic footer link. If you set a Do Not Sell page URL the link points there, otherwise clicking the link opts the visitor out directly. The link can be shown to everyone (default) or only to US visitors when a trusted proxy geolocation is configured (country-level only, no state detection). Opting out stores a persistent pncm_ccpa_optout cookie, forces the Advertising category off in the consent cookie, Google Consent Mode and script blocking until the visitor opts back in on that page (Accept All does not override it), and is recorded in the consent proof log as ccpa_optout/ccpa_optin. The GPC browser signal is honored as an opt-out too when GPC is enabled, including over a previous advertising consent. No personal data is collected.
* Experimental IAB TCF v2.2 - NOT CERTIFIED: this plugin is not a registered IAB CMP and this feature must not be presented as certified TCF consent or used where a registered CMP is contractually required. When enabled it loads a small script in the page head that provides a basic window.__tcfapi stub (ping, getTCData, getInAppTCData, addEventListener, removeEventListener, getVendorList), generates a simplified TC core string from the banner categories and a minimal vendor list you configure in settings (one line: id:name:purposes, entries separated by semicolons, e.g. 755:Google Advertising Products:1,2,3,4,7), stores it in the euconsent-v2 cookie and pushes a pncm_tcf_consent event with the TC string to the dataLayer next to the existing Google Consent Mode signals. Purpose mapping: 1 = any non-necessary category, 2/3/4/7 = Advertising, 5/9 = Analytics, 6 = Functional, 8 = Analytics or Performance, 10 = Performance or Analytics; legitimate-interest purposes are always off and a vendor receives consent only when every purpose it declares is granted. Simplifications: no Global Vendor List is fetched or verified, the vendor list version is a local placeholder, there are no disclosed-vendors or publisher TC segments, and the CMP ID defaults to 0 (unregistered placeholder) unless you enter an ID registered to you.
* Cross-subdomain consent: set your registrable parent domain (e.g. example.com) and the consent cookie, the CCPA opt-out cookie and the euconsent-v2 cookie are written for that domain, so www, shop and blog subdomains share one choice. Requirements: the same plugin and the same value configured on every subdomain, all subdomains under the same registrable domain, HTTPS strongly recommended. The value is validated against the site host on save and on every request; anything that is not a parent domain of the site, is a public suffix (such as co.uk) or is an IP/localhost is rejected and cookies stay host-only. Leave it empty for the default host-only cookies. Changing it later does not migrate existing host-only cookies, so visitors choose once more.

= PN Suite Pro (optional add-on) =

PN Suite Pro is a separate, optional add-on for the PN suite, available from https://padresenlanube.com/ (pricing placeholder). For PN Cookies Manager it adds a white-label cookie banner (agency logo and colours) and cookie-consent aggregates in branded agency reports (printable HTML, Print to PDF), plus the rest of the suite modules and priority support. This free plugin is complete on its own: no feature is locked, time-limited or quota-limited, and Pro is installed by you, never by this plugin.

== Installation ==

1. Upload the `pn-cookies-manager` folder to the `/wp-content/plugins/` directory, or install the plugin through the WordPress plugins screen directly.
2. Activate the plugin through the 'Plugins' menu in WordPress.
3. Go to PN Cookies Manager > Settings and click "Auto-configure" in the Quick Setup card to apply the recommended GDPR defaults (cookie presets, script blocking, Google Consent Mode v2, GPC and consent analytics), or configure the banner, cookie registry and design manually.

== Frequently Asked Questions ==

= How do I configure the cookie banner? =

After activating the plugin, go to Cookies Manager > Settings. You will find sections for Banner Design (layout, position, alignment), Texts (title, message, button labels), and Colors. Use the "Preview Banner" button to see a live preview of your configuration.

= How do I register the cookies my site uses? =

In the Settings page, scroll down to the Cookie Registry section. Each category (Necessary, Functional, Analytics, Performance, Advertising) has its own expandable subsection where you can add cookie entries with name, duration, and description. Use the preset buttons to quickly add common cookies from services like Google Analytics or Facebook. Alternatively, use the Cookie Scanner to automatically detect cookies on your site and import them with one click.

= How does the Cookie Scanner work? =

The Cookie Scanner automatically detects cookies used on your website. Go to Cookies Manager > Settings > Cookie Scanner, select the pages you want to scan, and click "Start Scan". The scanner will analyze each page and categorize any cookies it finds. Once the scan is complete, you can review the results and click "Import to Registry" to add them to your cookie registry. The smart merge system ensures previously registered cookies won't be deleted or duplicated.

= What is Google Consent Mode v2? =

Google Consent Mode v2 is a framework that allows your Google tags to adjust their behavior based on the consent status of your visitors. When enabled in the plugin settings, the banner will automatically communicate consent choices to Google services, ensuring compliant data collection.

= Can I customize the banner texts? =

Yes. In the Texts subsection of the Cookie Banner settings, you can override any default text. If you leave a field empty, the plugin will use the default translatable text. If you enter a custom value, it will be displayed as-is and will not be translated.

= How long is the consent cookie stored? =

By default, the consent cookie is stored for 182 days (6 months). You can configure this in the Design subsection (1-395 days). The GDPR via CNIL/EDPB guidelines recommends a maximum of 13 months (~395 days).

= Is the plugin compatible with any WordPress theme? =

Yes, the plugin is designed to work with any WordPress theme. The banner uses fixed positioning and its own isolated styles, so it will not conflict with your theme's design.

= Is the plugin translation-ready? =

Yes. All default texts are fully translatable using standard WordPress i18n functions. You can use translation plugins like Loco Translate to translate the plugin into your language. Spanish (es_ES) translation is included.

= How do I uninstall the plugin? =

Go to the Plugins screen, deactivate the plugin, then click Delete. If you enabled the "Remove data on deactivation" option in Settings > System, all plugin options will be cleaned up automatically on deactivation.

= What does the one-click Auto-configure (Quick Setup) do? =

It applies and saves the recommended defaults in one click: common cookie presets are added to the registry, preventive script blocking is enabled with the default patterns, Google Consent Mode v2 is set to advanced with strict regional defaults, Global Privacy Control is enabled and consent analytics is turned on. A confirmation summary shows exactly what was applied, and you can review or change every setting afterwards in PN Cookies Manager > Settings.

= How does the scheduled weekly scan work? =

It is on by default (Settings > Cookie Scanner > Scheduled weekly scan). About an hour after activation or update, and then once a week via WP-Cron, the plugin scans the home page and a small sample of key pages without a consent cookie, and compares the result with the previous scan. The first run only creates a baseline report. After that, you get an email (site admin address unless you configure another one) only if new cookies appear, a cookie is set before consent without being registered as Necessary, or a third-party script/iframe loads before consent instead of being blocked. No changes means no email. You can change the sample size (1-20 pages), turn the alerts or the whole scheduled scan off, or press "Run scan now" for an immediate check. Note that the scanner only fetches same-host URLs and rejects private/reserved IPs, so on local or staging sites that resolve to a private address the scheduled scan will report fetch errors instead of results.

= Does the plugin block scripts before consent? =

Yes. With script blocking enabled (the Quick Setup default), third-party scripts and iframes matching the configured patterns (analytics, advertising, performance, functional) do not load until the visitor grants consent for that category. Rejected categories stay blocked, including scripts injected dynamically after page load.

= How can I prove a visitor gave consent? =

Every consent decision is recorded in the consent proof log (Analytics page) with the exact accepted/rejected categories, consent type, region, GPC signal, a hash of the banner texts shown and the plugin version; IP and user agent are stored hashed. The log can be exported to CSV with a SHA-256 signature line so later edits to the export are detectable.

= How do I add the CCPA "Do Not Sell or Share" link? =

Go to Settings > Regional Privacy & Cross-Subdomain and enable the CCPA/CPRA opt-out. Then either enable the automatic footer link, or place the [pn-cookies-manager-do-not-sell] shortcode in your footer/menu. For a dedicated page, create one containing [pn-cookies-manager-ccpa-opt-out] and paste its URL in the Do Not Sell page URL field; without a URL, clicking the link opts the visitor out immediately. Opting out disables advertising cookies persistently (including in Google Consent Mode) until the visitor opts back in on that page, and the GPC signal is honored as an opt-out when GPC is enabled.

= Is the TCF support IAB-certified? =

No. The TCF v2.2 support is experimental: this plugin is not a registered IAB CMP, no Global Vendor List is fetched or verified, and the generated TC string is a simplified core string. It is useful for testing and for integrations that read window.__tcfapi or the euconsent-v2 cookie, but it is not certified TCF consent. It is off by default.

= Can one consent cover all my subdomains? =

Yes, optionally. In Settings > Regional Privacy & Cross-Subdomain, set the cross-subdomain cookie domain to your registrable parent domain (e.g. example.com) on every subdomain, with the same plugin version everywhere and HTTPS. The consent, CCPA opt-out and euconsent-v2 cookies are then shared across subdomains. Invalid values (another domain, a public suffix such as co.uk, an IP) are rejected and cookies stay host-only.

= How do I get support? =

For support, visit the plugin's support forum on WordPress.org or contact us at info@padresenlanube.com.


== Screenshots ==

1. A GDPR cookie consent banner on a real website, with Accept All, Reject All and Cookie Settings always visible.
2. Scan your site and import the detected cookies into the registry, already categorized.
3. Consent analytics and proof logs that show acceptance rates and document compliance.
4. Customize the banner layout, position, texts and colors with a live preview.
5. Generate a cookie policy page automatically from your registered cookies.

== Changelog ==

= 1.0.90 =
* Fix: the Cookie Registry (html_multi) blank template row rendered each subfield without its row index, so the whole stored array reached esc_attr()/esc_textarea() and raised "Array to string conversion" warnings inside the field values; a later save could persist that warning text as the only registered cookie in every category. Field values are now forced scalar in the Forms builder and value getter, the blank row asks for a non-existent row index, the field sanitizer refuses arrays for scalar fields, and the cookies-list shortcode applies the same type guards as the banner template.

= 1.0.89 =
* Enhancement: the Cookies abilities now declare MCP metadata (meta.mcp.public, type tool), so the official WordPress MCP Adapter exposes them on its default server when AI integrations are enabled. Execution still requires the same capabilities as before.

= 1.0.85 =
* Fix: memory pattern in the Forms user role selector: it no longer loads every user as a full object (with all their usermeta) when rendering Settings; it now requests only ID, display name and email, and resolves role membership with a separate ids-only query. On sites with tens of thousands of users the old query could exhaust the PHP memory limit (same pattern fixed in PN Learning Manager 1.0.76 and MailPN 1.0.157). No behaviour changes.

= 1.0.84 =
* Fix: Plugin Check fixes: the four "not set" values in the configuration summary are now printed through wp_kses_post(), as the checker requires for unescaped output. The rendered HTML is identical.

= 1.0.83 =
* Improvement: the suite button classes (.pn-cookies-manager-btn, .pn-cookies-manager-btn-mini, .pn-cookies-manager-btn-transparent) now pin their essential properties (background, color, font, padding, border, radius, height) with !important in the plugin stylesheet, so themes can no longer restyle them, and they never render a text shadow (text-shadow: none !important).

= 1.0.82 =
* Fix: the plugin text domain is now actually loaded, so the plugin interface is translated again.


= 1.0.81 =
* Improvement: Tutorial navigation buttons (Get Started, Next, Finish Tutorial) are now text-only, with no icons. Icon-only buttons with tooltips are unchanged.
* Note: This build is based on the local 1.0.78 copy; the version is numbered 1.0.81 to stay ahead of the 1.0.80 build already installed on the servers. Merge the server 1.0.80 changes before uploading.
= 1.0.78 =
* Unified all popups on the plugin popup system (PN_COOKIES_MANAGER_Popups): the admin banner preview no longer uses its own fixed overlay/close markup, CSS and fadeIn/fadeOut handling and now opens as a full-size plugin popup, and the Recommended Plugins popup in Settings lost its inline z-index, padding and colour styles. The consent banner itself is unchanged (it is not a popup).

= 1.0.75 =
* Buttons carry text only (no decorative icons); the booking configuration popup is titled Configuration with a plain Save button.


= 1.0.74 =
* Fix: buttons can no longer stretch to giant heights in flex column layouts (landscape phones).

= 1.0.73 =
* Mobile/tablet usability (360/768/1024px): banner buttons are at least 48px tall, the banner is capped to the viewport height and scrolls internally with safe-area padding, banner text is 15px, the settings panel uses the full viewport height (dvh) with a 44px close button, category headers are 56px with a larger toggle hit area, the cookie table scrolls sideways instead of squeezing, settings footer actions stack full-width on phones, and the keyboard focus ring uses a higher-contrast blue. Desktop layout is unchanged.

= 1.0.72 =
* Suite notifications: this plugin now registers its events in the shared PN notification catalog (pn_notification_catalog filter) and fires pn_notification_event when a consent decision is recorded (consent_recorded, in-app by default, addressed to the visitor when logged in) and when a scheduled scan finds relevant changes (scan_alert, addressed to the site admin, independent of the alert-email setting). Nothing is sent by this plugin (the scheduled-scan alert email is unchanged); MailPN applies the recipient's preferences and decides the channel. Without MailPN nothing changes.

= 1.0.71 =
* Fix: the AI layer is now registered when the plugin loads instead of from the init constructor, so the wp_abilities_api_init hook is never missed; abilities also declare show_in_rest so they appear in the core Abilities API REST endpoints.

= 1.0.69 =
* Fix: WordPress Abilities API registration now happens only on the dedicated wp_abilities_api_categories_init / wp_abilities_api_init hooks. The previous 'init' fallback ran before wp_abilities_api_init and triggered "registered too early" notices that could dirty REST JSON responses and, in some setups, prevent the abilities from registering at all. The shared pn-suite category is registered only on wp_abilities_api_categories_init (deduplicated across PN plugins), and registration flags are only set after successful registration. The pn/v1 REST discovery, OpenAPI and llms.txt endpoints are unchanged and keep working without the Abilities API.

= 1.0.68 =
* Performance: PN Cookies Manager assets (common bundle, admin styles/scripts and the selector) now load in wp-admin only on plugin screens (settings, analytics, cookie policy generator and the widgets screen) instead of every wp-admin screen; the consent banner assets are unchanged. Sites that need them elsewhere can force loading with the pn_cookies_manager_force_admin_assets filter. The pn/cookie-scan-report ability/REST response is cached in a transient for 5 minutes by default (filter pn_cookies_manager_cookie_scan_report_cache_ttl, 0 disables) and is invalidated immediately when a scan is saved or deleted; registry/compliance option changes can be up to that TTL behind.
* Accessibility/UX: visible keyboard focus on plugin admin screens, aria-labels on icon-only controls (analytics sort, popup/banner-preview close), and call-to-action links on the empty scan history and scheduled-scan states.

= 1.0.67 =
* Translations: complete Italian (it_IT), Portuguese (pt_PT), Catalan (ca), Galician (gl_ES), Asturian (ast) and Basque (eu) translations added, in friendly informal address throughout. Machine-assisted from the Spanish translation; human review recommended, especially for Asturian and Basque.

= 1.0.66 =
* Performance: the common admin/form assets (popups, selector, tooltip, Trumbowyg, Owl Carousel, forms/ajax scripts and the main stylesheet) and the public carousel script no longer load for every front-end visitor. The consent banner (styles, script and icon font) still loads on every page; the common bundle now loads only on pages containing a PN Cookies Manager shortcode or block (including widgets and page-builder content), on plugin action URLs, and in the Customizer preview, and a shortcode/block rendered from a theme or FSE template enqueues it late at render time. wp-admin is unchanged. Sites that hardcode plugin markup in the theme and need the assets in the head can force them with add_filter( 'pn_cookies_manager_force_front_assets', '__return_true' )

= 1.0.65 =
* Admin menu title harmonised with the PN suite (no PN prefix in the sidebar).
* Spanish (es_ES) translation revised to informal "tú" address throughout.


= 1.0.64 =
* New: "Suite Pro" section at the bottom of the Settings screen (administrators only) describing the optional PN Suite Pro add-on and linking to padresenlanube.com (pricing placeholder); it shows "Pro active" instead when PN Suite Pro is detected. No locked features, no tracking, and this plugin never installs or updates Pro

= 1.0.63 =
* New (off by default): CCPA/CPRA "Do Not Sell or Share My Personal Information" opt-out in Settings > Regional Privacy & Cross-Subdomain - [pn-cookies-manager-do-not-sell] link shortcode, [pn-cookies-manager-ccpa-opt-out] page control, optional automatic footer link and Do Not Sell page URL, show-to-everyone or US-only (trusted-proxy country) modes. A persistent pncm_ccpa_optout cookie forces Advertising off in the consent cookie, Google Consent Mode v2 defaults/updates and script blocking until the visitor opts back in; Accept All and banner resets do not override it, the GPC signal is honored as an opt-out (including over a previous advertising consent) when GPC is enabled, and opt-out/opt-in are recorded in the consent proof log (ccpa_optout/ccpa_optin, opt-in not double-counted in aggregates)
* New (off by default, experimental): IAB TCF v2.2 basics, clearly marked not IAB-certified in settings and readme - basic window.__tcfapi stub (ping, getTCData, getInAppTCData, addEventListener, removeEventListener, getVendorList) with the __tcfapiLocator frame, simplified TC core-string generation from banner categories plus a minimal locally configured vendor list (id:name:purposes, validated and capped on save), euconsent-v2 cookie, and a pncm_tcf_consent dataLayer event next to the existing Consent Mode signals; no Global Vendor List is fetched, legitimate-interest purposes stay off, CMP ID defaults to the unregistered placeholder 0
* New (off by default): cross-subdomain consent - optional validated parent cookie domain (same registrable domain as the site, public suffixes/IP/localhost rejected on save and on every read, extendable via the pn_cookies_manager_public_suffixes filter) shared by the consent, CCPA opt-out and euconsent-v2 cookies, with host-only duplicates expired on write and a browser-side re-check before use
* Hardening: every new option is validated/normalised through pre_update_option/pre_add_option filters, so the settings form (nonce + administrator), settings import and any other write path fail closed to the safe value; admin notice when a stored cookie domain no longer matches the site or TCF is on with an empty vendor list; a pncm:consent DOM event now fires on every consent change for integrations
* Fix: after a GPC auto-consent the banner event handlers (including the re-open button) are now registered instead of being skipped by an early return

= 1.0.62 =
* Packaging: the development test suite is excluded from the distribution package for real - .distignore now lists includes/tests (and a top-level tests/) in every pattern form the packaging tools understand (anchored, plain and recursive), the shipped copy contains no includes/tests directory, and there is no Tests submenu/page or test shortcode in production
* Plugin Check: ABSPATH direct-access guards added to the AJAX, attachment and post helper classes; attribute/class output escaped for its context (esc_attr()/esc_textarea(), checked()/selected() helpers, companion-plugin SVG icons through wp_kses() with an SVG allowlist instead of an unescaped echo); translator comments moved next to their strings; wp_json_encode()/wp_parse_url()/wp_date() replace json_encode()/parse_url()/date_i18n(); the admin post ID from the request is unslashed before absint()
* UX: the scheduled-scan alert email field is pre-filled with the site admin email address while no address is stored (or an empty one was saved), instead of showing an empty field with only a placeholder; the send-time fallback to the admin email is unchanged

= 1.0.61 =
* PN suite menu block: the plugin menu now sits at position 80.5 so all PN plugins stay consecutive in wp-admin (80.1 Customers Manager, 80.2 MailPN, 80.3 UsersPN, 80.4 Tasks Manager, 80.5 Cookies Manager, 80.6 Learning Manager)
* No external font request: the Material Symbols Outlined icon font is bundled locally (assets/fonts/, Apache License 2.0) instead of loaded from Google Fonts

= 1.0.60 =

* Compatibility: Requires at least WordPress 6.3 (block apiVersion 3, deferred script loading strategy and sanitize_url()); the Abilities API integration stays optional and feature-detected on WordPress 6.9+
* Plugin Check: ordered, translator-documented placeholders, escaped output, sanitized and unslashed AJAX inputs (settings import and saved scans included), wp_date() for the scan CSV filename, and error logging only under WP_DEBUG
* Packaging: the built-in test suite and its admin page/card no longer ship with the plugin (.distignore already excluded them); block.json now declares apiVersion 3 and the same category the editor script registers
* Fix: settings import now preserves array options (such as the cookie registry) instead of flattening them, and malformed AJAX payloads are rejected instead of raising warnings

= 1.0.59 =

* New: scheduled weekly cookie scan (WP-Cron, on by default, first run about an hour after activation/update, then weekly; unscheduled on deactivation and uninstall) reusing the existing scanner and its anti-SSRF validation over the home page plus a configurable sample of key pages (1-20, default 6)
* New: change report in Settings > Cookie Scanner comparing each run with the previous successful one - new/removed cookies, cookies set before consent that are not registered as Necessary (Set-Cookie names only, values are never stored), and third-party scripts/iframes loading live before consent, with uncategorised hosts flagged; latest 12 reports kept, highlighted warning plus dismissible admin notice when changes need attention, and a "Run scan now" button (capability, nonce and cooldown protected)
* New: email alert only when a weekly scan finds relevant changes (never on no-change runs or the first baseline), configurable on/off and recipient (site admin email by default)
* AI & automation: pn/cookie-scan-report (admin only) now also returns the scheduled-scan status, next run and latest change report
* Hardening: failed runs never become the comparison baseline, cron runs are lock- and rate-guarded, sampled URLs are same-host only with query strings stripped, and reports store cookie names/hosts only

= 1.0.58 =

* AI & automation: WordPress Abilities API support (pn/consent-status for the visitor's own consent or anonymised admin aggregates, pn/cookie-scan-report for the latest scan and compliance summary) with JSON Schemas, registered under the pn-suite category when available
* AI & automation: REST namespace pn/v1 reusing the ability callbacks, plus suite-wide discovery at /wp-json/pn/v1/abilities and an OpenAPI 3.0 document at /wp-json/pn/v1/openapi.json (idempotent across PN plugins, Application Passwords for admin operations)
* AI & automation: virtual /llms.txt with a privacy and consent summary (shared idempotently across PN plugins), new AI integrations setting (on by default), and an AI crawlers note: crawlers are not blocked by default, opt out via robots.txt or the pn_cookies_manager_ai_block_ai_crawlers filter

= 1.0.57 =

* Quick Setup: Auto-configure now shows a visible success summary (or a clear error) in the card, verifies the applied settings were really saved before confirming, and leaves a one-time notice after the page reloads so you can see exactly what changed
* Quick Setup card and settings page now link to the documentation and support forum
* Analytics: category bars use a neutral track, so 0% acceptance reads as empty instead of a full bar; days with no data are 0 wide; empty state explains when data will appear and links to the banner settings
* Recommended plugins modal now lists the full PN suite (including PN Learning Manager and PN Cookies Manager itself), and the footer button is labelled "Recommended plugins" instead of an icon-only "+"
* Consistent English naming: plugin renamed to "PN Cookies Manager – GDPR Cookie Consent", admin menu and page titles unified, Cookie Policy Generator submenu matches its page title
* Fix Spanish translation of the "Clear analytics data" button (it read as a statement instead of a delete action)
* Fix unreadable hover on transparent buttons (main-colour text on a near-black background)
* Readme: SEO title, tags and short description, tested up to WordPress 7.2, screenshots section and new FAQ entries

= 1.0.56 =

* Security: rate-limit (10/hour per visitor) and 24 h deduplication of identical decisions on the public consent-logging endpoint, with generic responses
* Security: consent log purge now uses the configured retention (clamped to 30-3650 days) in the daily cron, the cron and log table schema are ensured on update, and Analytics warns when the log grows past a threshold
* Privacy: regional consent defaults only trust geolocation headers from an explicitly configured trusted proxy (new Privacy & Compliance setting, none by default); admin notice when a Cloudflare/Vercel header is detected but no trusted proxy is configured
* Privacy: stronger consent proof records (exact accepted/rejected categories, banner text hash, plugin version) and signed CSV export with SHA-256 signature
* Security: cookie scanner follows redirects manually (max 3), revalidating every hop with wp_http_validate_url(), same-host, scheme and port checks, under a total timeout and response-size limit
* Security: capability checks on the calendar view and tutorial completion AJAX actions; the form-save dispatcher now rejects unknown form types and non-admin callers by default
* Privacy: dynamically injected scripts are blocked per rejected category even after a partial consent; youtube-nocookie.com embeds get the iframe placeholder too
* Accessibility: initial focus goes to the banner instead of the Accept button, and ESC closes the banner without consenting
* Hygiene: .distignore keeps tests and development files out of the distribution zip

= 1.0.55 =

* Add configuration summary blocks (Cookie Registry, Script Blocking, Privacy & Compliance) at the top of the settings page with expandable details, status dots, and live option values
* Add one-click auto-configure button that applies recommended defaults: populates all cookie presets, enables script blocking with default patterns, sets GCM to advanced mode, enables GPC, strict regional defaults, and consent analytics
* Add auto-configure AJAX handler with capability check, preset population, privacy policy auto-detection, and auto-configured flag
* Add Cookie Policy Generator submenu page that builds cookie policy content from registered cookies with Gutenberg block markup and raw HTML output
* Add Run Tests card with icon, description, and transparent button matching the auto-configure card style
* Replace cookie registry merge-on-save with direct replacement so that deleted cookies are actually removed instead of being re-added from the database
* Add cleanup for categories where all cookies were removed to explicitly clear the stored arrays
* Add is_string() guards in the cookie registry save handler to prevent non-string values from being stored in cookie arrays
* Add is_string() guards in the frontend banner template to skip non-string cookie values instead of rendering "Array" text
* Fix cookie scanner progress message showing literal "%actual%" instead of the current page number in Spanish, Catalan, and Galician translations
* Reduce spacing between the form sections and the Run Tests card

= 1.0.50 =

* Add Secure flag to the consent cookie when site is served over HTTPS
* Add SSRF protection to the cookie scanner: validate URLs against site host, reject private/reserved IP ranges, disable redirect following, and enable SSL verification
* Propagate scanner errors to the admin UI with differentiated error messages per URL
* Add preventive script and iframe blocking before user consent via new Script Blocker class
* Add admin settings section to configure blocking patterns per category with sensible defaults
* Add toggle to enable/disable script blocking globally
* Re-enable blocked scripts and restore iframe sources client-side when the user grants consent
* Add MutationObserver to intercept and block dynamically injected scripts that match blocking patterns
* Delete known tracking cookies client-side when a user revokes consent for a category
* Add Google Consent Mode v2 Basic/Advanced mode selector
* Add regional consent defaults based on user geolocation with EU/EEA country list
* Add regional defaults mode selector: Strict, Mixed, and Lenient
* Add geolocation fallback setting for when user region cannot be detected
* Add Global Privacy Control (GPC) support with automatic opt-out consent
* Add GPC toggle in Privacy & Compliance settings section
* Add WP Consent API integration with category mapping and consent sync
* Add individual consent proof logging table with hashed IP, user agent, consent hash, policy version, categories, consent type, region, and GPC signal
* Add policy version hash based on banner message content and registered cookie count
* Add consent log CSV export from the Analytics admin page
* Add consent log purge with configurable retention period from the Analytics admin page
* Add ARIA attributes to the cookie banner for screen reader support
* Add focus management and focus trap in the settings panel
* Add keyboard accessibility for category headers
* Add :focus-visible, prefers-reduced-motion, and prefers-contrast CSS support
* Add hideable settings banner image with close button and AJAX persistence
* Add Script Blocking and Privacy & Compliance settings sections
* Add Tests submenu page under Cookies Manager for administrators
* Add standalone test runner with tests for scanner security, consent cookies, GCM signals, and consent logging
* Add file upload input type, section labels, and colored section headers in the forms builder
* Fix default value logic for options to only apply defaults when get_option returns false
* Fix unsaved changes warning appearing on page load due to browser normalizing color input values
* Fix tutorial completion handler to pass boolean directly

= 1.0.46 =

* New: Added Cookie Scanner section to detect cookies used on your website
* New: Scan multiple pages to identify cookies from videos, forms, and external tools
* New: Detailed cookie information with name, provider/domain, duration, category, and purpose
* New: Export scan results to CSV format
* New: Scan history with date, time, and cookies found per scan
* Improved: Reorganized settings structure - Design and User Roles are now subsections within System
* Enhanced: Cookie detection for YouTube, Vimeo, Google Maps, HubSpot, Mailchimp, and more
* Enhanced: Automatic categorization of detected cookies based on known patterns
* Enhanced: Database table for storing scan history and results

= 1.0.0 =

Hello world!
