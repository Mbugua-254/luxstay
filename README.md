# LuxStays — Champagne Edition

## Admin login
Username: `luxadmin`
Password: `12345678`

## XAMPP installation
1. Put the `luxstays` folder in `C:\xampp\htdocs\`.
2. Start Apache and MySQL.
3. Open phpMyAdmin.
4. For a fresh database, import `database/luxstays.sql`.
5. Open `http://localhost/luxstays/`.
6. Admin: `http://localhost/luxstays/admin/login.php`.

## Existing LuxStays database
If you already have data, DO NOT import the full `luxstays.sql` because it is intended for a fresh setup.

Instead:
1. Back up the existing `luxstays` database in phpMyAdmin.
2. Open the `luxstays` database.
3. Import `database/payment_checkin_migration.sql`.
4. Refresh the admin bookings page.

## Payment workflow
- Booking request starts as `pending`.
- Admin approves or rejects it.
- Approval does NOT mark the booking as paid.
- Guest pays the full amount at check-in.
- Admin marks the booking `checked_in`.
- Admin then clicks `Mark Paid`.
- Payment method is recorded as `pay_at_checkin`.
- Payment status is `unpaid` until the admin confirms receipt.

No online M-Pesa/STK Push is used by this workflow.
