## 1.0.1062 RC67.22 - Update sequence persistence hardening

- Reject update metadata when the accepted sequence and fingerprint cannot be persisted.
- Prevent caching or offering updates after a failed persistence operation.
- Add permanent runtime regression coverage for persistence failure, recovery and replay rejection.

## 1.0.1061 RC67.21 - Production readiness hardening

- Switch license and signed-update clients to production-safe first-party API endpoints while permitting explicit HTTPS-only getslotera.com test overrides.
- Use the shared PHP runtime resolver in the remaining runtime QA fixtures so PHP and PHP_BINARY configurations behave consistently.
- Optimize the legacy zero end-date migration to use the indexed end_date range and a LIMIT 1 completion check instead of CAST and COUNT scans.
- Validate privacy and end-date migration query plans and representative 100,000-row workloads against MariaDB 11.4.12 on an isolated test database.

## 1.0.1060 RC67.20 - PRO marker cleanup and attribution polish

- Remove the remaining visible PRO product wording from additional-features, Shared Database Network and White Label admin text.
- Preserve internal legacy class names, slugs and file names where they are not user-visible to avoid unnecessary compatibility risk.
- Increase the public Powered by Slotera attribution from 12px to 14px for better visibility.
- Update the existing public-attribution regression and add RC67.20 coverage preventing visible PRO wording from returning.

## 1.0.1059 RC67.19 - Revoked Marketing read-only access

- Keep Coupons, Coupon Campaigns, Marketing automation history and Promotions visible after authoritative license revocation.
- Block creation, editing, sending, running, resuming, retrying and licensed Marketing configuration while locked.
- Preserve safe Stop, Pause, Cancel and Delete actions for existing Marketing data.
- Make automation settings and Promotions configuration read-only while keeping saved values and previews visible.
- Replace stale expired/yearly-license warnings with the actual signed license-state message.
- Add RC67.19 regression coverage for read-only Marketing access and safe cleanup actions.
## 1.0.1058 RC67.18 - License gettext recursion fix

- Prevent infinite WordPress gettext recursion introduced by licensed White Label enforcement.
- Make central license feature checks read the raw stored signed license state instead of translated status labels.
- Preserve the existing active, trial and grace feature-access semantics.
- Add regression coverage that forbids LicenseFeaturePolicy::allows() from calling translated LicenseService::status().
## 1.0.1057 RC67.17 - Licensed feature enforcement

- Enforce licensed feature boundaries consistently across Marketing, Payments, Analytics, Shared Database Network and White Label.
- Keep core booking available while licensed features are locked by a verified revoked, expired or otherwise unusable license state.
- Preserve safe stop, pause and cleanup actions for existing marketing data after revocation.
- Disable payment gateways for locked license states and fall back new bookings to booking-only / pay-on-arrival behavior.
- Preserve payment history, invoices and refund/support operations when payment configuration is locked.
- Stop applying White Label branding while locked without deleting the saved White Label configuration.
- Block Promotion sends and settings writes at service level and stop unlicensed marketing cron processing.
- Add RC67.17 regression coverage for central policy, admin-action enforcement and customer-safe fallbacks.
## 1.0.1056 RC67.16 — Licensing and signed update trust hardening

- Keep customer functionality enabled during licensing-server outages and make expiry/revocation server-authoritative.
- Add signed trust-chain key rotation for license and update verification while preserving separate signing roles.
- Add explicitly signed bounded rollback tied to the exact installed source version.
- Enforce signed update freshness, monotonic sequencing and anti-replay protection.
## 1.0.1055 RC67.15 — Card alignment and Solo full-screen media

- Keep calendar month chevrons visible against every built-in light preset.
- Give package title, duration, promotion, price, More info and action controls stable card rows.
- Move the package information tooltip to the right of the booking button.
- Replace Solo image zoom with native full-screen presentation and a safe overlay fallback.
- Remove the custom `Turn on sound` control while retaining the browser's native video controls.
- Promote Contact to the seventh required system page with automatic creation and dedicated image, address, Google Maps, contact-detail and social-link settings.
- Make the Booking pages shortcode guidance prominent and recommend creating the custom page with its matching shortcode before binding it.
- Create the Contact page on `init`, after WordPress permalink globals are available, so same-version RC upgrades cannot trigger an early-bootstrap fatal error.
- Apply the shared Booking form width setting to the standalone Contact layout and prevent theme styles from collapsing its form and image columns.

## 1.0.1054 RC67.14 — Indexed activity-log privacy migration

- Replace substring JSON marker detection with strict top-level integer schema validation.
- Track verified activity-log rows in an indexed `redaction_schema_version` column that defaults fail-closed for legacy and imported rows.
- Process privacy repair in bounded batches with an existing lease, persistent diagnostics and WP-Cron continuation.
- Atomically mark a row verified only after raw IP/user-agent removal and structural payload redaction succeed.
- Cover version `20`, nested/string/duplicate markers, whitespace, malformed JSON, late rows, concurrent workers and database failures.
- Keep signed automatic updates, revocation and rollback documented as a stable-production milestone.

## 1.0.1053 RC67.13 — Release integrity and privacy completion

- Commit release provenance and checksums before tagging so clean exact-tag QA is read-only and self-contained.
- Add cross-platform pre-tag/exact-tag release gates that run PHP and Node QA and reject dirty trees.
- Revalidate activity-log `payload_json` against a versioned redaction schema with bounded batches, a concurrency lease and persistent diagnostics.
- Resolve Python through the shared portable launcher in every release-hardening fixture.
- Limit Fixed multi-day labels by Unicode characters without splitting UTF-8 sequences.
- Point public `Powered by Slotera` attribution to the first-party `https://getslotera.com/` domain.
- Document manual security-update delivery for release candidates; a signed automatic updater remains a production milestone.

## 1.0.1052 RC67.12 — Booking and Solo page UI polish

- Center the calendar month navigation chevrons with theme-resistant SVG geometry.
- Add optional singular and plural day labels for Fixed 24-hour / multi-day booking totals.
- Remove the obsolete Package page image control while preserving existing legacy image data.
- Show the Solo contact map link as `Google Maps` and replace social `Open` links with accessible platform icons.

## 1.0.1051 RC67.11 — Dotfile exclusion reproducibility fix

- Preserve leading dots while normalizing release exclusion paths.
- Exclude `.gitignore` and `.gitattributes` from the WordPress installation ZIP as declared.
- Classify repository dotfiles as canonical text defensively and verify their absence from the built archive.
- Supersede the unpublished RC67.10 artifacts without moving or reusing the existing RC67.10 tag.

## 1.0.1050 RC67.10 — Release pipeline and dark-theme hardening

- Canonicalize textual install payloads independently of checkout CRLF/LF and bind signed attestations to the canonical bytes stored in the ZIP.
- Exclude source QA, tests and build tooling from the WordPress installation archive while retaining them in the public source tag.
- Bind the plugin to the official first-party HTTPS Update URI namespace.
- Strengthen privacy-migration completion verification, re-run it for already-upgraded installations and keep the migration registry in semantic-version order.
- Make dynamic booking guidance and email price summaries follow the selected Slotera Appearance palette, including Dark.
- Remove duplicate terminal punctuation from localized availability messages.
- Make the Node/PHP runtime QA and CSS/attestation regression fixtures portable on Windows.
- Add cross-platform exact-commit ZIP reproducibility and release-payload boundary coverage.

## 1.0.1049 RC67.9 — Inner booking width and scanner cleanup

- Restore the outer booking form to the width configured in Appearance.
- Keep the 40px expansion limited to the calendar, customer-detail fields and time-slot grid.
- Accept the correct French `Message` translation without a false same-as-English scanner warning.
- Add regression coverage for the corrected width boundary and French scanner allowlist.

## 1.0.1048 RC67.8 — Frontend localization and booking width cleanup

- Make the public contact form follow the configured frontend locale and canonical translation registry.
- Add localized contact labels and delivery-status messages across supported frontend locales.
- Centralize locale-aware duration formatting across booking, catalog and solo package views.
- Widen the booking flow, calendar and detail fields by 40px on tablets and desktops while preserving mobile and catalog layouts.
- Refresh translation lock/freeze baselines and add regression coverage for localization and responsive booking geometry.

## 1.0.1047 RC67.7 — Acceptance cleanup

- Format zero due-now amounts with the canonical currency formatter.
- Store absent ordinary-booking end dates as `NULL` and migrate legacy zero dates safely.
- Clear both public action tokens whenever a booking is cancelled.
- Remove raw public action tokens and tokenized URLs from Booking Details in admin.
- Add regression coverage for all four acceptance cleanup items.

## 1.0.1046 RC67.6 — Repeatable secure customer rescheduling

- Allow customers to reschedule the same active booking more than once.
- Atomically invalidate the used reschedule token and issue a unique replacement token after every successful change.
- Include the replacement reschedule link in each customer confirmation email and reject concurrent reuse of an older token.
- Add regression coverage for timed and multi-day booking reschedules.

## 1.0.1045 RC67.5 — Signed release builder VCS binding

- Carry forward the complete RC67.4 release-blocker remediation.
- Make the official signed release builder pass the manifest tag into fail-closed VCS provenance capture.
- Add executable QA that prevents the required VCS tag assignment from being removed or moved after archive packaging.

## 1.0.1044 RC67.4 — Release blocker remediation

- Remove raw IP addresses and User-Agent values from contact-form processing and localized email templates.
- Repair mandatory PHP QA guards and refresh the intentional email-template translation freeze baselines.
- Enforce canonical cross-platform line endings so Windows checkouts do not alter release source bytes.
- Publish and pin the release signing-key fingerprint through the independent https://getslotera.com/.well-known/slotera-release-signing-key.txt HTTPS trust anchor.

## 1.0.1043 RC67.3 — Resumable historical privacy repair

- Make historical activity-log privacy repair bounded to at most 100 rows per invocation and persist a cursor across requests.
- Keep `sltr_db_version` below 1.0.1043 until the resumable repair fully completes.
- Replace malformed legacy activity payloads with a privacy-safe `malformed_legacy_payload` marker instead of silently skipping them.
- Supersede the synchronous RC67.1/RC67.2 activity-log repair path while preserving the RC67 VCS-bound release provenance chain.

## 1.0.1042 RC67.2 — Fail-closed activity-log privacy repair

- Make historical activity-log privacy cleanup fail closed so database version advancement cannot hide an incomplete repair.
- Re-run the privacy repair through migration 1.0.1042 before advancing the stored database version.
- Preserve the RC67.1 privacy and secret-storage hardening behavior while tightening migration completion guarantees.
## 1.0.1041 RC67.1 — Privacy and secret-storage hardening

- Stop retaining raw activity-log IP addresses and user agents; store only keyed hashes for new audit context.
- Add migration 1.0.1039 to clear historical raw activity identifiers and redact sensitive payload keys.
- Replace predictable SecretStore fallback encryption with site-bound v3 encryption based on the WordPress auth salt.
- Preserve backward-compatible v1/v2 decryption and rotate persistent encrypted settings to v3 on repository access.
- Keep the RC67 VCS-bound provenance chain and deterministic release tooling intact.
## 1.0.1038 RC67.0 — VCS-bound release provenance

- Establish the first trusted Git-bound release baseline for Slotera Booking releases.
- Bind release provenance to the exact clean Git commit and exact RC tag captured before generated release metadata changes the working tree.
- Preserve the historical RC18 source archive separately as prior lineage rather than presenting it as the direct source of RC67.0.
- Keep deterministic packaging, detached RSA-PSS signing, release checksums, and runtime booking behavior unchanged.

## 1.0.1038 RC66.12.9 — GPL licensing, notices & SBOM

- License Slotera Booking under **GPL-2.0-or-later** and publish the complete GPLv2 license text with the “or later” grant.
- Add WordPress plugin, Composer and QA package license metadata for GPL-2.0-or-later.
- Add `THIRD-PARTY-NOTICES.md` documenting the bundled Noto Sans font under OFL-1.1 and distinguish external service integrations from bundled code.
- Add `sbom.cdx.json` (CycloneDX 1.5) for the release package, including the bundled Noto Sans file hash and license.
- Keep runtime booking, payment, email, Promotions and translation behavior unchanged.

## 1.0.1038 RC66.12.8 — Update URI readiness

- Prepare future first-party WordPress `Update URI` support without publishing a temporary or placeholder endpoint.
- Add an optional `SLTR_UPDATE_URI` build-time binding that validates an absolute HTTPS URI, injects the WordPress plugin header, and synchronizes the runtime update namespace.
- Keep current release-candidate builds intentionally unbound until the official Slotera website/update service is available, and add fail-closed regression coverage for unsafe URI values.

## 1.0.1038 RC66.12.7 — Mollie metadata privacy cleanup

- Stop sending the customer email address in Mollie payment metadata; retain only the internal booking ID and payment mode required for payment linkage.
- Keep local Slotera booking/transaction email records unchanged and preserve webhook reconciliation through payment ID plus metadata booking ID.
- Add regression coverage proving customer PII is excluded from the outbound Mollie metadata payload.

## 1.0.1038 RC66.12.6 — Theme-aware marketing consent styling

- Make the booking-form marketing consent card inherit Slotera theme tokens instead of forcing a light surface.
- Dark theme now uses the dark Form background/text/border palette, and Custom theme uses the configured **Form background** value.
- Keep consent wording, checkbox behavior, translations, and explicit unchecked default unchanged.

## 1.0.1038 RC66.12.5 — Manual Promotions UX, deferred-license menu, ICS default & consent styling

- Let Manual Promotions `Send now` and test-send use the current unsaved form values, including a newly selected common Media Library image; scheduled sends continue to use saved settings.
- Remove deferred-license `PRO` badges and the `Slotera PRO Features` submenu while licensing enforcement remains intentionally postponed.
- Default Calendar invite attachments (ICS) to off for installations/settings where the option has never been saved, without changing an existing saved choice.
- Present the optional marketing-consent checkbox in a compact booking-form card similar to the notes field, slightly reduce the consent text size, and keep the checkbox explicitly unchecked by default.

## 1.0.1038 RC66.12.4 — Package save & Promotions link fallback fix

- Keep an already locked package slug canonical on later section/full-form saves so Booking blocks can be edited without a false `slug_locked` rejection.
- In Promotions, link to the solo package page when available; otherwise link to the configured Slotera Booking page with the package preselected.
- Omit the promotion CTA entirely when neither a solo package page nor a configured Booking page exists instead of falling back to the site home page.

## 1.0.1038 RC66.12.3 — Promotions Standard discount localization fix

- Replace the remaining hard-coded `Discount` promotion label with the customer-facing `Standard discount` label.
- Add `Standard discount` translations across all supported frontend locales and use the localized label for both percentage and fixed package discounts.
- Refresh the strict frontend translation baseline/freeze while leaving promotion pricing, images, scheduling, and email layout unchanged.

## 1.0.1038 RC66.12.2 — Promotions email image compatibility & offer line layout

- Percent-encode non-ASCII characters in promotion image URLs before rendering email HTML so clients with stricter URL handling can load WordPress media with Unicode filenames.
- Render simultaneous Weekend and Seasonal promotion conditions on separate lines instead of joining them into one compact metadata sentence.
- Keep existing customer-facing translations and CTA behavior unchanged; translation baselines remain frozen.

## 1.0.1038 RC66.12.1 — Promotions localization & CTA fix

- Reuse the existing localized `Weekend offer` and `Seasonal offer` customer-facing strings in Promotions instead of hard-coded English labels.
- Remove the redundant English `Weekends` suffix; seasonal promotion metadata keeps the actual end date without adding a new untranslated phrase.
- Prevent localized promotion CTA labels such as `Забронировать` from wrapping inside the email button.
- Keep customer-facing translation registries and their frozen baselines unchanged.

## 1.0.1038 RC66.12 — Promotions digest campaigns

- Add **Marketing Emails → Promotions** to automatically collect active package `Discount`, `Weekend offer discount %`, and active `Seasonal offer period` offers.
- Use `Slotera Booking page image` first and `Package page image` second; packages without either image are grouped below one common Media Library fallback image.
- Add Manual, weekly, every-two-weeks, and monthly promotion modes; automatic campaigns run on Friday and skip sending when there are no active offers.
- Show current package title, old/new price, offer type and validity; refresh offer data at preview/send time instead of persisting stale prices.
- Add full email Preview, test-email delivery, eligible-recipient count, and `Send now`; real campaigns reuse the existing marketing consent/suppression queue and the same renderer used by Preview/Test.

## 1.0.1038 RC66.11 — Release metadata consistency fix

- Restore the previously omitted RC66.4 entry in `CHANGELOG.md` so the user-facing release history matches the signed release transformation chain.
- Add regression coverage that requires every RC66.x candidate declared in `release-manifest.json` through the current candidate to appear exactly once in changelog order.
- Keep RC66.10 deterministic compressed packaging and all runtime behavior unchanged.

## 1.0.1038 RC66.10 — Deterministic compressed release packaging

- Replace uncompressed `ZIP_STORED` release packaging with the in-tree deterministic fixed-Huffman DEFLATE encoder; no host zlib compressor participates in canonical archive creation.
- Preserve canonical UTF-8 path ordering and fixed Unix ZIP metadata while restoring a compact release size intended to reduce WordPress upload/install overhead.
- Update signed-release verification to hash decompressed canonical ZIP entries for both stored and DEFLATE methods.
- Keep the strict `<8 MiB` release gate and add regression coverage for deterministic compressed packaging.

## 1.0.1038 RC66.9 — Admin translation payload cleanup

- Remove unused localized Admin UI values while retaining every English admin default and runtime translation key.
- Keep the editable/frozen translation contract limited to customer-facing Frontend UI and Email settings; Admin UI remains intentionally English-only.
- Remove Admin UI keys from the translation lock payload without changing frontend/email catalogs, `.mo` files, or their strict freeze baselines.
- Add regression coverage proving admin lookups remain English-only and customer-facing translation baselines remain unchanged.

## 1.0.1038 RC66.8 — Partial-payment balance notice localization

- Show a clear customer-facing notice for partial payments: `The remaining balance is paid on site.` in the client account and thank-you summary.
- Include the same localized balance notice in customer emails and PDF invoices when the booking payment status is `partial`.
- Add translations for the new notice across all supported locales and refresh the strict frontend/email translation freeze baselines.

## 1.0.1038 RC66.7 — Customer activity & date/time display cleanup

- Localize deposit-payment history through the existing `Payment partially paid` customer translation in every supported frontend locale, and hide the internal `payment_completed_notified` reservation event from the client timeline.
- Prevent Simple / Booking Request invoice output from exposing internal placeholder date/time values such as `00:00`; omit empty date/time rows rather than presenting non-customer-selected data.
- Keep full-day Fixed bookings date-only in PDF invoices and add regression coverage for customer activity visibility and sentinel-time suppression.
- Re-verify the strict frontend translation freeze across every frozen locale after the customer-activity mapping change.

## 1.0.1038 RC66.6 — Runtime security & privacy hardening

- Prevent public REST HMAC booking requests from consuming the same replay nonce twice between WordPress `permission_callback` authorization and the booking callback; each request object is authenticated once while callback-only invocations still authenticate fail-closed.
- Apply `privacy_visitor_analytics_require_consent` to basic visitor analytics collection; when consent is required, collection remains disabled until the site consent filter explicitly grants it.
- Keep booking-access session cookies `Secure` when WordPress is behind a TLS-terminating proxy by also honoring an HTTPS canonical `home_url`, while retaining `HttpOnly` and `SameSite=Lax`.
- Add direct-access `ABSPATH` guards to every PHP admin view/partial.
- Make licensing status explicit as `development_placeholder`: feature enforcement stays disabled, saved keys are placeholders only, and the admin UI no longer presents local key storage as a validated yearly license.
- Add runtime/source regression coverage for all RC66.6 hardening changes.

## 1.0.1038 RC66.5 — Attestation & release pipeline hardening

- Make detached attestation verification fail closed: required schema/subject/signature/material fields are mandatory and malformed or incomplete attestations are rejected.
- When an extracted plugin root is supplied, compare the complete extracted file set and every file SHA-256 directly against the signed ZIP rather than trusting regenerated local metadata.
- Run reproducibility builds only inside temporary sandbox copies and guard that mandatory Node QA leaves the source release tree byte-for-byte unchanged.
- Bind candidate identity across release manifest, provenance, changelog and attestation subject naming.
- Keep platform-neutral `ZIP_STORED` packaging, but remove duplicated per-file inventories and release-history payloads from provenance because `checksums.sha256` is the canonical immutable tree manifest.
- Enforce a release ZIP size gate below 8 MiB while preserving cross-host deterministic ordering and ZIP metadata.
- Add negative tamper coverage proving a modified extracted production file cannot receive a positive signed-release verdict even after local metadata regeneration.

## 1.0.1038 RC66.4 — QA & cross-platform reproducibility fix

- Make the SettingsRepository memoization runtime fixture complete and treat PHP warnings as explicit test failures instead of allowing environment-dependent stdout mismatches.
- Make the release build regression portable across Windows Python launchers and declare CPython 3.9+ as an explicit build dependency.
- Canonicalize ZIP entry ordering and platform metadata so identical inputs no longer depend on host path ordering or DOS/Unix ZIP defaults.
- Add cross-platform reproducibility guards while preserving the existing runtime plugin behavior.

## 1.0.1038 RC66.3 — Release integrity & exposure fix

- SEO redirect-loop trace cookies now store only the request path, never query strings, and are issued with explicit `Secure` (on HTTPS), `HttpOnly`, `SameSite=Lax`, and site-wide `/` scope.
- Added the previously omitted RC66.2 change and this RC66.3 change to `release-manifest.json`, so generated provenance transformation chains include both release steps.
- Removed host-specific Node/platform/architecture observations from in-archive provenance to keep identical source + `SOURCE_DATE_EPOCH` builds byte-for-byte reproducible across supported build hosts.
- Corrected the canonical release-candidate build command to place the ZIP outside the plugin root (`../...`) as required by the builder.
- Made build completion output UTF-8-safe on Windows so Unicode destination paths cannot raise `UnicodeEncodeError` after a successful ZIP build.
- Added regression coverage for redirect-cookie privacy/security, release lineage completeness, canonical build-command executability, host-independent provenance, Unicode-safe builder output, and deterministic repeated builds.

## 1.0.1038 RC66.2 — Windows Unicode lint fix

- Replaced child-process `php -l` execution with PHP's in-process parser via `token_get_all(..., TOKEN_PARSE)`.
- PHP QA no longer depends on spawning `PHP_BINARY`, so a Windows `php.exe` path containing spaces or Unicode characters cannot break the lint stage.
- Added regression guards preventing shell/process-based lint from returning.

## 1.0.1038 RC66.1 — Release tooling & assets

- PHP lint now launches `PHP_BINARY -l <file>` through a `proc_open()` argument array instead of a shell command, avoiding Windows `cmd.exe` quoting/codepage failures for Unicode and space-containing paths.
- Replaced the 1.82 MB default contact PNG with an approximately 80 KB WebP and updated admin/frontend production references.
- Hardened the Simple-extras runtime test fixture to use an isolated temporary directory with guaranteed cleanup in `finally`, preventing stale or partial fixtures from leaking into later test runs.
- Added RC66.1 regression guards for shell-free linting, default asset size/format, and fixture cleanup.

## 1.0.1038 RC66.0 — Security / data-exposure hardening

- Observability now records only the request path and never persists URL query strings, preventing booking/account bearer tokens, OAuth codes and WordPress nonces from entering activity logs through `REQUEST_URI`.
- Booking CSV export now uses an explicit allowlist of operational/customer/pricing columns; redirect URLs, external payment identifiers, policy snapshots, cancellation/reschedule tokens, active-slot hashes and other internal state are excluded.
- Facebook OAuth exchanges authorization codes and client secrets via POST body, and sends the profile access token in the `Authorization: Bearer` header instead of URL query parameters.
- Added RC66 regression guards for observability URL hygiene, CSV export boundaries and Facebook OAuth transport.

## RC65.3.1 — Cron self-healing

- Kept the 10-minute full cron audit throttle while adding a cheap persistent-cron self-healing pass on throttled requests.
- Missing required Slotera jobs are now rescheduled immediately, including secure attachment cleanup and PayPal reconciliation.
- Added a cron registry schema marker so upgrading this build invalidates stale audit throttles and forces one full schedule audit.
- Extended Performance diagnostics to report throttled self-heal checks and restored jobs.

## 1.0.1038 RC65.3

- Add rolling performance baselines for representative request contexts (frontend, booking, client account, REST, AJAX, admin, admin-post and cron) while profiling is explicitly enabled.
- Keep only the latest ten samples per request context and surface last/average SQL count, Plugin::init timing, service bootstrap counts and peak memory in Diagnostics.
- Allow explicitly enabled profiling to capture real WP-Cron requests without enabling profiling for anonymous public visitors.
- Display the last PayPal reconciliation timestamp in the configured WordPress timezone instead of mixing a raw UTC timestamp into otherwise local Diagnostics output.
- Keep profiling disabled by default on normal installations; booking, pricing, payment, privacy and lazy-bootstrap behavior are unchanged.
- Add RC65.3 regression coverage for baseline capture, request-context classification and PayPal timestamp localization.

## 1.0.1038 RC65.2

- Lazy-load the heavy MarketingEmailService object only when the marketing queue cron actually runs; normal requests register only lightweight cron callbacks/schedules.
- Centralize persistent Slotera cron schedule auditing behind a ten-minute throttle instead of calling `wp_next_scheduled()` independently from multiple services on every request.
- Preserve cron callbacks, custom schedules, PayPal reconciliation, privacy retention, email reminders, marketing automation, and all RC65.1.x request-context fixes.
- Add regression coverage for lazy marketing bootstrap and centralized cron scheduling.

## 1.0.1038 RC65.1.3

- Fixed magic-link confirmation redirects under RC65.1 lazy admin-post bootstrap by detecting configured account/login shortcode markers directly from published page content instead of relying on runtime shortcode registration.
- Added regression coverage ensuring successful magic-link confirmation redirects to the configured client account rather than the site home page.

## 1.0.1038 RC65.1.2

- Fixed the RC65.1/RC65.1.1 regression where frontend actions posted through `wp-admin/admin-post.php` could lose their Slotera handlers.
- Restored magic-link request/confirmation, client-account logout, cancel/reschedule, customer invoice PDF download, and booking contact-form submission through a strict frontend action whitelist.
- Ordinary wp-admin requests still skip the heavy frontend bundle; only the required AccountController or BookingShortcode component is registered for a matching frontend `admin-post.php` action.
- Added executable runtime coverage for every whitelisted frontend admin-post action and guards proving unrelated admin actions do not enable frontend handlers.
- No pricing, payment, PayPal, privacy, REST/AJAX, or page-detection behavior changed.

## 1.0.1038 RC65.1.1

- Fixed the RC65.1 System Status regression that reported all configured Slotera system pages as missing on ordinary wp-admin requests.
- Page validation now inspects shortcode markup directly instead of depending on WordPress runtime shortcode registration, preserving RC65.1 frontend lazy initialization.
- Added executable regression coverage proving configured system pages remain detectable in admin even when the frontend shortcode bundle is intentionally not registered.
- No booking, pricing, payment, PayPal, privacy, REST/AJAX, or performance behavior changed beyond the page-detection fix.

## 1.0.1038 RC65.1

- Added service-level bootstrap profiling so Diagnostics reports initialized/skipped components and the slowest service registrations with per-registration SQL counts.
- Skip the frontend shortcode/controller bundle on ordinary wp-admin and cron requests, while preserving it for public/REST and admin-ajax requests.
- Register the heavy AdminServiceProvider only for WordPress admin contexts instead of every public request.
- Preserved all booking, payment, PayPal reconciliation, privacy and pricing behavior; this release changes bootstrap registration only.
- Added source and executable runtime regression coverage for public, admin, admin-ajax and cron request gates.

## 1.0.1038 RC65.0.1

- Refreshed only the frozen Frontend UI translation baselines after the intentional `Add extras` localization increased the frozen frontend catalog from 373 to 374 keys.
- Preserved Email Settings and Email Template freeze baselines unchanged.
- No runtime, pricing, payment, privacy, or performance behavior changed.

## 1.0.1038 RC65.0

- Extended the existing admin/dev performance profiler to time the full Slotera `Plugin::init()` path and expose request-local settings-resolution counters in Diagnostics.
- Memoized the profiling enablement gate per request so instrumentation does not repeatedly query capabilities/options.
- Added request-local SettingsRepository memoization across repository instances while still detecting same-request `sltr_settings` mutations via a raw-option fingerprint.
- Avoid repeated legacy normalization, secret decryption, default merging, and email-template localization when settings are unchanged within the request.
- Added executable regression coverage proving repeated settings reads resolve once and re-resolve after an in-request settings change.

## 1.0.1038 RC63.3

- UI: constrain the weekend/dynamic-offer summary container to the same 520px field width as booking form fields and extras; pricing and payment logic are unchanged.

## 1.0.1038 RC63.2

- Localized the customer-facing `Add extras` heading across all bundled frontend locales.
- Matched Simple-mode extras and the discount summary row to the canonical customer-details field width.
- Kept each extra compact as name, price, then checkbox immediately to the right of the price.
- Prevented dynamic offers from being mislabeled as a package discount when package Discount is `None`.
- Added regression guards for extras localization, compact layout, and package-discount labeling.

## 1.0.1038 RC63.1

- Made Booking Request (Simple mode) extra services selectable on the customer details/payment step before checkout.
- Added a server-authoritative Simple booking quote so extras, dynamic offers, coupons, tax, deposits, and full-payment totals stay aligned with the amount sent to the payment gateway.
- Persist selected extras and their line amounts on the booking.
- Show selected extras on Thank You, Checkout, Client Account, admin booking pricing, and email price summaries.
- Added executable regression coverage for a 75 EUR package + 25 EUR delivery extra + 5% dynamic offer + 10% coupon = 85.50 EUR.

## 1.0.1038 RC63

- Unified public AJAX and REST booking payload normalization through one canonical request normalizer.
- REST booking creation now preserves `end_date`, `extra_ids`, `coupon_code`, and `payment_choice` with the same sanitization and defaults as the frontend AJAX path.
- Added aliases for frontend/headless field names while keeping the transport-specific booking `source` marker.
- Normalized extras from REST arrays or comma/whitespace-delimited values into unique positive IDs.
- Added executable PHP runtime regression coverage proving equivalent AJAX/REST payloads reach BookingService with identical booking semantics.

## 1.0.1038 RC62.3

- Added PayPal reconciliation diagnostics: scheduled/next run, last run, checked/completed/pending/failed/error counters, and recent capture results.
- Added a capability- and nonce-protected `Reconcile PayPal now` action to Diagnostics for immediate verification of processing captures against the PayPal API.
- Added `PAYMENT.CAPTURE.PENDING` to required PayPal webhook subscription diagnostics.
- Persist reconciliation run summaries so missed WP-Cron runs and PayPal-side `PENDING_REVIEW` states can be distinguished without guessing.
- Added focused regression coverage for RC62.3 diagnostics and manual reconciliation.

## 1.0.1038 RC62.2

- Fixed the magic-link confirmation hop by using `SameSite=Lax` for the short-lived HttpOnly confirmation cookie, preserving the direct email → confirmation → account flow.
- Added 15-minute PayPal reconciliation for processing captures older than five minutes so missed webhooks do not leave bookings stuck indefinitely.
- Added `PAYMENT.CAPTURE.REVERSED` handling and fail-closed reconciliation for terminal non-success capture states.
- Added focused regression coverage for RC62.2 behavior.

## 1.0.1038 RC62.1

- Fixed client-account magic-link session persistence by making Slotera-owned confirmation/session cookies host-only with site-wide `/` scope instead of inheriting WordPress `COOKIE_DOMAIN`/`COOKIEPATH`.
- Preserve the `Secure` flag when the canonical WordPress home URL is HTTPS, including common reverse-proxy setups.
- Added focused regression coverage for account cookie scope.

## 1.0.1038 RC62
- Privacy erasure now revokes marketing consent while retaining a minimal do-not-contact suppression marker, preventing erased contacts from becoming marketable again without fresh consent.
- WordPress personal-data export/erasure now covers payment invoices and transactions; retained financial records have customer PII fields anonymized while accounting values remain intact.
- Magic-link credentials are exchanged for a short-lived HttpOnly confirmation handle and redirected to a clean account URL before the WordPress frontend stack is rendered; confirmation forms no longer contain email or bearer token fields.
- Temporary PDF/ICS mail attachments are now stored only in writable temporary storage outside the web root and fail closed instead of falling back to public uploads.
- Added focused RC62 regression coverage for the security/privacy changes above.

## Earlier release-candidate history

Detailed pre-RC62 transformation history is retained in `release-manifest.json`, which is included in the signed release materials.
