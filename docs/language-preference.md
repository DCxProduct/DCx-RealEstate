# Language preference

The language selector posts a validated `en` or `km` value to `/switch-language`. `LocalizationMiddleware` normalizes missing/invalid session values to English, saves the canonical value and applies it to Laravel. Public, member, admin and error layouts declare that locale in their HTML and render their selectors from the same value.

The old Google Translate widget, delayed `setLanguage()` callback and translator initialization are removed from all four layouts. Previously, `session('locale') !== 'en'` also loaded the widget when no language had been saved, so an empty first visit could invoke automatic translation. This was a second translation system after Laravel had already rendered the page. The layouts now opt out of browser automatic translation through `translate="no"` and the Google notranslate meta tag. No auth cookies or other browser preferences are cleared.

Member and administrator logout still log out, invalidate the session and regenerate the CSRF token. Only the validated language preference is restored in the new session; account/session data is not restored. Ordinary navigation and JSON requests use the saved session choice. Expiry of the entire browser session still returns to the default English choice.

Existing English/Khmer language files and localized database fields remain the translation sources. Older hardcoded English labels are not machine-translated; this change does not claim complete translation coverage or change saved listing/valuation content. The original HTTP 404 routing remains unchanged.

Regression coverage checks default/invalid locales, explicit switching across public and authenticated dashboards, selector/HTML consistency, no automatic translator scripts, locale preservation with session invalidation on logout, and error views reached through web routes. Tests use temporary accounts and database transactions.
