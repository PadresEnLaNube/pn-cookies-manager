=== PN Cookies Manager – GDPR Cookie Consent ===
Contributors: felixmartinez, hamlet237
Donate link: https://padresenlanube.com/
Tags: cookie consent, gdpr, ccpa, privacy, cookie banner
Requires at least: 6.3
Tested up to: 7.2
Stable tag: 1.0.114
Requires PHP: 7.2
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html
GDPR cookie consent for WordPress with automatic cookie scanning, a customizable banner and consent records for compliance.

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

= Lightweight & Developer Friendly =

* No external dependencies for the front-end banner (jQuery only).
* Deferred script loading for minimal performance impact.
* Clean CSS class naming convention (pn-cookies-manager-*) for easy custom styling.
* Hooks and filters for developer extensibility.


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

= 1.0.114 =
* Seasonal decorations: at Christmas the plugin's popups now hang a Santa stocking on their left edge, half outside the frame so it never covers content, and smaller on small screens; the Halloween ornament is unchanged.

= 1.0.113 =
* Seasonal decorations: the top edge of the plugin's popups and of the cookie settings panel now wears the same thin, irregular strip of snow as the buttons and section headers (one of six silhouettes of plain white snow, dealt at random by the shared script, the bare third included) instead of the old scalloped band, and buttons hosted inside popups and in the settings panel are dealt their snow like any other button.

= 1.0.112 =
* Plugin Check fixes: added the missing translators comment for the file field remove label and a justified phpcs:ignore annotation for the upload item markup echoed by the Forms class (built internally from escaped values).


= 1.0.111 =
* Accessibility fix: the uploaded-file icon in Forms file fields now renders in a darkened variant of the main colour (55% main colour mixed with black), so it meets the WCAG 1.4.11 non-text contrast minimum of 3:1 against its light chip background in every colour scheme (the default cyan of PN Learning Manager goes from 1.27:1 to 4.02:1, and site-customised main colours are darkened the same way).


= 1.0.110 =
* Minimalist close buttons: the close control in popups and side panels is now just the close icon on a transparent background (no coloured disc behind it), with a subtle neutral hover/focus shade, hardened so theme and page-builder button styles cannot paint it.
* Seasonal decorations: the Christmas snow on buttons, floating tabs and section headers is now a thin strip of snow running the whole width of the top edge - six different irregular silhouettes of plain white snow with only a whisper of neutral grey shading at the bottom and a soft neutral shadow underneath, the blue tint gone - dealt at random by the seasonal script with a random mirror, while about a third of the elements stay bare, so neighbouring buttons no longer wear the same snow.

= 1.0.109 =
* Fix: the "Cookie settings" button added to blocked-embed placeholders in 1.0.108 could not be clicked inside responsive embed blocks. The neutralised iframe stayed in the page stretched over the whole embed by the responsive-embed CSS, covering the placeholder and swallowing its clicks. Blocked iframes are now kept fully hidden until consent restores them, so the placeholder button always receives the click, opens the settings panel, and accepting the category brings the embed back in place without reloading.

= 1.0.108 =
* Blocked embeds (Vimeo, YouTube, maps and other consent-blocked iframes) now carry a call to action: the placeholder shows a "Cookie settings" button - labelled with the same text configured for the banner settings button - that opens the cookie settings panel directly, and accepting the category there restores the embed in place without reloading the page.

= 1.0.107 =
* Seasonal decorations: the Christmas snow piles on buttons, floating tabs and section headers are now natural drifts of accumulated snow - an irregular, stroke-free silhouette, white with a very soft cool shading at the base and a soft shadow underneath - resting on the top edge from behind, with the bulk above the edge and only a thin tongue over the face. Each pile also lands at a random spot now: the seasonal script gives every decorated element its own side, mirror and offset along the edge, so no two buttons wear their snow in the same place.

= 1.0.106 =
* Seasonal decorations: the snow piles on buttons, floating tabs and section headers are now bigger comic-style mounds with a darker outline and a soft shadow, clearly visible on light backgrounds too, and the Christmas gifts picture now has a transparent background instead of the white box.


= 1.0.105 =
* Forms: the file, image, video and audio upload fields now use an intuitive drop zone (click to choose or drag and drop) with a per-file row showing a type icon, name and size, and minimalist Material icon actions to replace or remove each file. Dropped files upload right away with the shared Data loader while they are sent. Field names, stored values and field configuration are unchanged.
* Add AI integrations layer with WordPress Abilities API (WordPress 6.9+): pn/consent-status and pn/cookie-scan-report abilities
* Add MCP metadata for the official WordPress MCP Adapter
* Add REST API namespace pn/v1 with idempotent discovery routes, OpenAPI 3.0 document generation and Application Password authentication
* Add virtual /llms.txt endpoint for AI crawlers with privacy/consent summary
* Add suite-wide notification events: consent_recorded and scan_alert, integrating with MailPN for channel/preference routing
* Add scheduled weekly cookie scan (WP-Cron) comparing current site with previous baseline to detect new/removed cookies and unblocked scripts
* Add cookie scan change reports with highlighted warnings, dismissible admin notices and email alerts
* Add configurable scan sample size (1-20 key pages per scan, default 6)
* Add CCPA/CPRA "Do Not Sell or Share My Personal Information" opt-out with [pn-cookies-manager-do-not-sell] and [pn-cookies-manager-ccpa-opt-out] shortcodes
* Add persistent CCPA opt-out cookie that forces Advertising category off; GPC signal honoured as opt-out
* Add experimental (non-certified) IAB TCF v2.2 support with window.__tcfapi stub, simplified TC core-string generation, euconsent-v2 cookie
* Add cross-subdomain consent cookies with validated parent domain setting
* Add Secure flag to consent cookie when site is served over HTTPS
* Add configuration summary blocks at top of settings page with live status dots and collapsible details
* Add one-click Auto-configure button that applies recommended defaults
* Add Cookie Policy Generator submenu page with Gutenberg block markup and raw HTML output
* Add Tests submenu page (administrators only) for the standalone test runner
* Add full individual consent proof logging with pncm_consent_log table
* Add policy version hash based on banner message content and total registered cookie count
* Add consent log CSV export with SHA-256 signature line for edit detection
* Add configurable consent log retention period (clamped to 30-3650 days, default 730) with daily cron purge
* Add preventive script and iframe blocking before user consent via Script Blocker class
* Add admin settings section to configure blocking patterns per category with sensible defaults
* Add re-enabling of blocked scripts and restoring of iframe sources client-side when user grants consent
* Add MutationObserver to intercept and block dynamically injected scripts that match blocking patterns
* Add client-side deletion of known tracking cookies when a user revokes consent
* Add Google Consent Mode v2 Basic/Advanced mode selector
* Add regional consent defaults based on user geolocation with EU/EEA country list
* Add regional defaults mode selector: Strict, Mixed, Lenient
* Add trusted-proxy geolocation validation (Cloudflare, Vercel or none)
* Add admin notice when geolocation header detected but no trusted proxy configured
* Add Global Privacy Control (GPC) support
* Add WP Consent API integration
* Add Cookie Scanner section with batch processing and progress indicator
* Add automatic categorization of discovered cookies
* Add one-click import of scanned cookies into the Cookie Registry with smart duplicate detection
* Add scan history with ability to view, export (CSV), and delete previous scans
* Add SSRF protection in cookie scanner with IP range validation, redirect validation and size limits
* Add rate-limiting (10/hour per visitor) on public consent-logging endpoint with 24-hour deduplication
* Add option validation through pre_update_option/pre_add_option filters
* Add capability checks to form-save dispatcher rejecting unknown form types
* Add option validation for CCPA mode, TCF CMP ID, TCF publisher country code and cookie domain
* Add public suffix list validation for cross-subdomain cookie domain
* Add full ARIA support to cookie banner
* Add focus management: save and restore focus when opening/closing banner and settings panel
* Add focus trap in settings panel
* Add keyboard accessibility for category headers (Enter/Space to toggle) and ESC to close banner
* Add :focus-visible outline styles for all interactive elements
* Add @media (prefers-reduced-motion: reduce) and @media (prefers-contrast: high) support
* Add mobile/tablet usability: 48px minimum banner buttons, viewport-capped banner, 44px close button
* Add lazy-loaded settings sections via AJAX
* Remove PHP variable variables across AJAX handlers
* Wrap SHOW TABLES LIKE queries with $wpdb->prepare()
* Add is_string() guards in cookie registry save handler and frontend banner template
* Add missing wp_unslash() before sanitize_text_field()
* Replace regex-based getCookieValue() with safe split approach to avoid regex injection
* Fix Cookie Registry blank template row rendering causing "Array to string conversion" warnings
* Fix memory pattern in Forms user role selector: request only needed columns
* Fix plugin text domain loading
* Fix cookie scanner progress message in Spanish, Catalan and Galician
* Fix default value logic to only apply defaults when get_option returns false
* Fix unsaved changes warning appearing on page load
* Fix open redirect vulnerability after GPC auto-consent
* Remove duplicate body_class filter registration
* Pre-load all category options into cache map before cookie import loop
* Set autoload=false on update_option() calls for cookie registry fields
* Add static-cached get_banner_options() method loading options in single pass
* Add clearInterval() cleanup on beforeunload for countdown timer
* Add observer.disconnect() cleanup on beforeunload for MutationObserver
* Add 5-minute transient cache for pn/cookie-scan-report
* Add upgrade routine (pncm_maybe_upgrade) for cron and schema maintenance
* Implement full data cleanup in uninstall.php: drop tables, delete options and transients, unschedule cron, remove role
* Replace cookie registry merge-on-save with direct replacement so deleted cookies are actually removed
* Change loose comparisons to strict for get_option() checks
* Replace date() with gmdate(), unlink() with wp_delete_file()
* Replace string concatenation inside __() with sprintf() and positional placeholders
* Add translator comments before all translation function calls containing format placeholders
* Add ABSPATH direct-access guards
* Escape attribute/class output with esc_attr()/esc_textarea(), use checked()/selected() helpers
* Use wp_json_encode()/wp_parse_url()/wp_date() instead of json_encode()/parse_url()/date_i18n()
* Remove action/method from KSES form tag allowlist
* Eliminate duplicate get_post_meta(), get_user_meta(), get_option() calls
* Add pncm_csv_escape() helper in consent log CSV export to prevent CSV injection
* Conditional popup/footer template loading: only include modal markup on screens where the plugin CSS/JS load
* Add file_exists() guard for privacy-extras require_once
* Update plugin name to "PN Cookies Manager -- GDPR Cookie Consent"
* Harmonise admin menu title with PN suite
* PN suite menu position 80.5 for consistent sidebar ordering
* Add Suite Pro section at the bottom of Settings screen
* Add recommended plugins modal listing the full PN suite
* Add Italian, Portuguese, Catalan, Galician, Asturian and Basque translations
* Update Spanish translation to informal "tu" address throughout
* Conditional front-end and admin asset loading
* Bundle Material Icons Outlined icon font locally replacing Google Fonts CDN
* Add .distignore for distribution packaging
* Add visible keyboard focus and aria-labels on icon-only controls
