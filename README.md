# RentConnect
A PHP/MySQL starter website for connecting landlords and tenants.

## Requirements
- PHP 8+
- MySQL/MariaDB
- XAMPP (recommended for local development)

## Setup
1. Copy the `RentConnect` folder into XAMPP's `htdocs` directory.
2. Start Apache and MySQL in XAMPP.
3. Open phpMyAdmin and import `database.sql`.
4. Check `includes/db.php` and update database credentials if needed.
5. Visit http://localhost/RentConnect/

## Demo workflow
- Register as a tenant or landlord.
- Log in.
- Landlords can add listings.
- Everyone can browse and filter available listings.
- Tenants can send rental requests.
- Landlords can review requests in their dashboard.

## Security notes
This is a learning-project starter, not a production-ready rental marketplace.
Before public deployment, add CSRF protection, email verification, stronger upload scanning,
rate limiting, audit logging, secure deployment configuration, and privacy/legal review.
