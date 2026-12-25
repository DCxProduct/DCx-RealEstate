# User valuation submissions

Regular signed-in users can create valuation records from **My Valuations → Add Valuation**, or the **Add Valuation** link on the Land Price Map. Rental and other-rental posting retain their existing membership rules. No subscription rule or membership price is added for manual valuation submissions.

The user enters a case/reference number, property type, land rate in USD/m², optional year/market valuation/land area, province/district/commune/Phum, and address. The shared Cambodia location picker centers on the selected area and requires the user to confirm an actual map point. Rate and other values use the existing valuation validator; the application does not invent or recalculate a market valuation.

New records use the existing `valuation_records` table with `pending_review` status and no public snapshot. The existing admin **Review** and **Publication** queues handle them. After review and publication, they join `/land-price-map/data` and can be found by case number or address using the top map search. They contribute valuation evidence using the existing calculation engine. They are separate from rental asking-price pins.

Ownership is stored in the existing JSON `data._submission` object (`type=user`, authenticated `user_id`, selected location codes). No new database, table, field, or migration is introduced. Public map tuples expose the existing geographic/value fields and neutral source `User submission`, not internal ownership metadata. Numeric admin actor columns stay null for user actions; audit-event JSON distinguishes user actors from admin IDs.

Users can list and amend only their own submissions. An amendment is resubmitted for review with optimistic version checks; an existing published snapshot stays unchanged until the amendment is reviewed and published. Admin edits retain submission ownership. Admin permissions and publication transitions remain in place.

## Test as a user

1. Sign in and open `/user/valuations`.
2. Click **Add Valuation**. Use a unique test case reference and the actual valuation values you intend to submit.
3. Select **Phnom Penh → Chamkar Mon → Tuol Tumpung Ti Muoy → Phum Buon**.
4. Click or drag the pin to confirm the valuation location and submit for admin review.
5. Confirm the record shows **Pending admin review** in My Valuations and is absent from the public valuation feed.
6. As an authorized admin, review the user-submitted record and then publish it through the existing publication queue.
7. Reload the Land Price Map and search its case reference or address in the top search. The published valuation appears with its submitted USD/m² rate.
8. Amend the rate from My Valuations. Confirm the previous published version remains public until the new version completes review and publication.

Functional tests cover authenticated form access, ownership, invalid hierarchy/values, controlled submission metadata, pending visibility, actual admin review/publication routes, public coordinates/rates, stale edits, and preservation of published snapshots. Browser verification covers the rendered user form, dynamic four-level location selection, visible local pin, and confirmation guard. Test records are rolled back; browser preview files are temporary.
