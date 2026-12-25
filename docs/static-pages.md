# Static public pages

Manage Pages and its visual editor are retired. All admin manage/add/edit/content/update/activate/deactivate/delete page routes return 404. The permission module, sidebar code, Page model and editor views are removed. Historical `pages` records and their schema remain untouched; the default seeder no longer creates content records. No account, subscription, rental or valuation data is migrated.

Terms and Privacy use escaped static English/Khmer copy in `resources/lang/en/site_pages.php` and `resources/lang/km/site_pages.php`, rendered by `resources/views/main/static/information-page.blade.php`. Their wrappers are `main/terms.blade.php` and `main/privacy-policy.blade.php`; styles are scoped in `public/main/css/site-pages.css`. The existing banner image, public layout, header and footer are retained. Edit these source files for future copy changes; update the displayed revision date intentionally.

About retains the previous English/Khmer content in `resources/views/main/static/about-en.blade.php` and `about-km.blade.php`. Its former nested body tags are removed, and the old site's asset URLs now use local assets. Contact retains its existing template, settings-backed support details and mail workflow without querying the retired content table.

Public routes remain `/about`, `/contact`, `/terms` and `/privacy-policy`. Known old `/pages/about-us`, `/pages/contact-us`, `/pages/terms-conditions` and `/pages/privacy-policy` links redirect to their public equivalents. Unknown `/pages/*` slugs return 404 and cannot publish database content.

The Terms and Privacy copy is a proposed starting point for business and Cambodian legal review. It avoids invented company registration details, automatic renewal rules, blanket refund exclusions or guaranteed deletion times. Confirm the legal operator identity, actual data handling/retention practices, payment cancellation/refund terms, dispute arrangements and Khmer wording before production release. No claim of legal compliance is made. Review reference: https://www.khmersme.gov.kh/wp-content/uploads/2022/06/Law-on-E-commerce-EN.pdf

Verification uses transaction fixtures: retired routes cannot mutate historical content, static pages ignore database content/status in both languages, known legacy public URLs redirect, and existing frontend/contact and rental/valuation tests continue to pass.
