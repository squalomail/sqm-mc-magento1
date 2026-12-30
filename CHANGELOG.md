# Changelog
## [1.1.23](https://github.com/squalomail/sqm-mc-magento1/releases/tag/1.1.23) - 2026-12-30
- Match SqualoMail "already exist" API conflicts, retry affected products as PATCH, and allow orders to include them.
- Keep product PATCH updates and disabled-product deletions pending until SqualoMail accepts the batch, sharing the product API instance across catalog, carts, and orders per run.
- Keep the SqualoMail store id, final price, stock qty, and backorders during cron product sync.
- Resolve configurable cart item variants from options, children, or SKUs while rejecting parent IDs; filter modified carts to active quotes, skip empty carts, and avoid duplicate unsupported-product errors.
- Treat 204 batch responses as successful deletes, preserve disabled-product delete markers on 200 responses, guard missing/non-string fields in batch error responses, and allow clearing `squalomail_sync_error` with an empty string.
## [1.1.22](https://github.com/squalomail/sqm-mc-magento1/releases/tag/1.1.22) - 2026-11-13
- Support syncing bundle and grouped products as single-variant products and include them in orders and carts without requiring a prior sync delta.
- Catch `SqualoMail_Error` during `is_syncing` updates and add the Reset Ecommerce Resend admin button to clear stuck resend flags.
- Store cart error sync deltas in `Y-m-d H:i:s` format to match quote `updated_at`.
- Fix default `map_fields` serialization in `config.xml`.
- Improve PHP 8 and OpenMage compatibility (`implode` argument order, `Emailcatcher` sanitization, `getHelper($type = null)`, `PromoCodes` method signature, and admin controller `_isAllowed()` compatibility).
## [1.1.21](https://github.com/squalomail/sqm-mc-magento1/releases/tag/1.1.21) - 2021-01-08
- initial version
