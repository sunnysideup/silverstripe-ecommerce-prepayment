# Changelog

## [Unreleased] — from 3ab602f to 3fe0bab (2026-11-29)

### Changed
- Prepayment credit is now treated as a total for the customer, not a per-item amount. When an order has several items of a prepaid product, the credit is spread across the quantity, so it is deducted once. The discounted price never drops below zero.
- Only prepayments that have not yet been used are counted when working out a member's available credit.
- Closing a prepayment is now safer against double use. All open prepayments for a customer and product are claimed in a single database statement, so two orders submitted at the same time cannot both use the same credit. Running the order step twice for the same order does nothing extra.
- Sunnysideup dependencies were aligned with Silverstripe 5.

### Removed
- Prepayment lookup no longer falls back to the billing email entered at guest checkout. Only the logged-in customer is used.

### Fixed
- Used prepayments were previously still counted as available credit; they are now excluded.
- If an order was discounted for a prepayment that has since been used elsewhere, the order is flagged with an error note and the site admin is emailed, instead of silently reusing or mis-recording the credit.
- Removed an unused, incorrect import from the prepayment holder model.

### Security
- Guest checkout can no longer reveal or use another customer's prepaid credit by typing their email address, since that email is unverified.

### ⚠️ Review carefully
- Payments/pricing: the discount calculation changed (credit divided by quantity, floored at zero). Check prices on multi-quantity orders.
- Prepayment closing now uses a raw SQL UPDATE on the PrepaymentHolder table, marking all open holders for the customer and product as completed. Test on your database type.
- Guests with an existing account but not logged in no longer get their prepayment discount.
- New admin alert email is sent via the configured `Email.admin_email`; if that is unset, no alert is sent.
- Public method signatures changed: `getNextAmountForMember` and `getPostPresaleAmountForMember` take an optional quantity; `getMemberPrepaidAmount` no longer uses the cart order, and `getPrepaidAmount` is called without the order argument.


To save time and speed up development, we do not maintain a change log.

Please see commit log on github for changes or contact Sunny Side Up for more information.
